<?php
require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

function json_out($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function json_input() {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function require_login() {
    if (empty($_SESSION['user_id'])) json_out(['error' => 'Not authenticated'], 401);
    return $_SESSION['user_id'];
}

function current_user() {
    if (empty($_SESSION['user_id'])) return null;
    $stmt = db()->prepare('SELECT id, name, username, email, contact, city, verified FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}

function cleanup_old_matches() {
    $tz = new DateTimeZone('Asia/Kolkata');
    $today = (new DateTime('now', $tz))->format('Y-m-d');

    try {
        // Delete matches whose match_date is BEFORE today (i.e. yesterday and older)
        $stmt = db()->prepare('DELETE FROM matches WHERE match_date < ?');
        $stmt->execute([$today]);
        $m = $stmt->rowCount();

        // Also clean tournaments whose end/start date is before today
        $stmt = db()->prepare('DELETE FROM tournaments WHERE COALESCE(end_date, start_date) < ?');
        $stmt->execute([$today]);
        $t = $stmt->rowCount();

        if ($m > 0 || $t > 0) {
            error_log("[PlayPal] Cleanup: $m matches, $t tournaments deleted (today=$today)");
        }
        return $m;
    } catch (Exception $e) {
        error_log('[PlayPal] Cleanup failed: ' . $e->getMessage());
        return 0;
    }
}

// Runs automatically on every page load (helpers.php is required everywhere)
cleanup_old_matches();

/* =========================================================
   DISTANCE (Haversine — straight-line fallback)
   ========================================================= */
function distance_km($lat1, $lng1, $lat2, $lng2) {
    if ($lat1 === null || $lng1 === null || $lat2 === null || $lng2 === null) return null;
    $R = 6371;
    $dLat = deg2rad($lat2 - $lat1);
    $dLng = deg2rad($lng2 - $lng1);
    $a = sin($dLat/2)**2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng/2)**2;
    return round(2 * $R * asin(sqrt($a)), 2);
}

/* =========================================================
   GEOAPIFY — Geocoding + Routing
   ========================================================= */

/* Forward geocode: place name → lat/lng */
function geoapify_geocode($query) {
    if (!$query || !defined('GEOAPIFY_KEY') || GEOAPIFY_KEY === '') return null;

    $url = 'https://api.geoapify.com/v1/geocode/search?text='
         . urlencode($query)
         . '&limit=1&apiKey=' . GEOAPIFY_KEY;

    $ctx = stream_context_create(['http' => ['timeout' => 8, 'ignore_errors' => true]]);
    $resp = @file_get_contents($url, false, $ctx);
    if (!$resp) { error_log("Geoapify geocode failed for: $query"); return null; }

    $json = json_decode($resp, true);
    if (empty($json['features'][0]['geometry']['coordinates'])) return null;
    $coords = $json['features'][0]['geometry']['coordinates'];

    return [
        'lng' => (float)$coords[0],
        'lat' => (float)$coords[1],
        'formatted' => $json['features'][0]['properties']['formatted'] ?? $query,
    ];
}

/* Reverse geocode: lat/lng → place name (city) */
function geoapify_reverse($lat, $lng) {
    if ($lat === null || $lng === null) return null;
    if (!defined('GEOAPIFY_KEY') || GEOAPIFY_KEY === '') return null;

    $url = 'https://api.geoapify.com/v1/geocode/reverse?lat=' . $lat . '&lon=' . $lng
         . '&apiKey=' . GEOAPIFY_KEY;

    $ctx = stream_context_create(['http' => ['timeout' => 8, 'ignore_errors' => true]]);
    $resp = @file_get_contents($url, false, $ctx);
    if (!$resp) return null;

    $json = json_decode($resp, true);
    if (empty($json['features'][0]['properties'])) return null;
    $p = $json['features'][0]['properties'];

    return $p['city'] ?? $p['town'] ?? $p['village'] ?? $p['county'] ?? $p['state'] ?? $p['formatted'] ?? null;
}

/* Routing: driving distance + duration between two points */
function geoapify_route($fromLat, $fromLng, $toLat, $toLng, $mode = 'drive') {
    if ($fromLat === null || $fromLng === null || $toLat === null || $toLng === null) return null;
    if (!defined('GEOAPIFY_KEY') || GEOAPIFY_KEY === '') return null;

    $url = "https://api.geoapify.com/v1/routing?waypoints={$fromLat},{$fromLng}|{$toLat},{$toLng}"
         . "&mode={$mode}&apiKey=" . GEOAPIFY_KEY;

    $ctx = stream_context_create(['http' => ['timeout' => 8, 'ignore_errors' => true]]);
    $resp = @file_get_contents($url, false, $ctx);
    if (!$resp) { error_log("Geoapify route failed: $fromLat,$fromLng → $toLat,$toLng"); return null; }

    $json = json_decode($resp, true);
    if (empty($json['features'][0]['properties'])) return null;
    $p = $json['features'][0]['properties'];

    return [
        'distance_km' => round(($p['distance'] ?? 0) / 1000, 2),
        'duration_min' => round(($p['time'] ?? 0) / 60, 1),
        'mode' => $mode,
    ];
}

/* Cached driving distance — 12h cache in DB, falls back to Haversine */
function get_cached_distance($userId, $matchId, $fromLat, $fromLng, $toLat, $toLng, $mode = 'drive') {
    // No coords → return null
    if ($fromLat === null || $fromLng === null || $toLat === null || $toLng === null) {
        return ['distance_km' => null, 'duration_min' => null, 'source' => 'none'];
    }

    // 1. Cache lookup
    $stmt = db()->prepare('SELECT distance_km, duration_min, cached_at FROM distance_cache WHERE user_id = ? AND match_id = ?');
    $stmt->execute([$userId, $matchId]);
    $row = $stmt->fetch();

    if ($row) {
        $age = time() - strtotime($row['cached_at'] . ' UTC');
        if ($age < 43200) { // 12 hours
            return [
                'distance_km' => (float)$row['distance_km'],
                'duration_min' => $row['duration_min'] !== null ? (float)$row['duration_min'] : null,
                'source' => 'cache',
            ];
        }
    }

    // 2. Call Geoapify
    $route = geoapify_route($fromLat, $fromLng, $toLat, $toLng, $mode);

    if (!$route) {
        // Fallback to straight-line, don't cache (retry next time)
        return [
            'distance_km' => distance_km($fromLat, $fromLng, $toLat, $toLng),
            'duration_min' => null,
            'source' => 'haversine',
        ];
    }

    // 3. Store in cache
    $stmt = db()->prepare('
        INSERT INTO distance_cache (user_id, match_id, distance_km, duration_min)
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
          distance_km = VALUES(distance_km),
          duration_min = VALUES(duration_min),
          cached_at = NOW()
    ');
    $stmt->execute([$userId, $matchId, $route['distance_km'], $route['duration_min']]);

    return [
        'distance_km' => $route['distance_km'],
        'duration_min' => $route['duration_min'],
        'source' => 'geoapify',
    ];
}

/* =========================================================
   PARSE COORDS FROM GOOGLE MAPS LINK
   ========================================================= */
function extract_coords_from_map_link($url) {
    if (!$url) return null;

    // 1. Direct coord patterns
    if (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $url, $m)) return [(float)$m[1], (float)$m[2]];
    if (preg_match('/[?&](?:q|ll|query)=(-?\d+\.\d+),(-?\d+\.\d+)/', $url, $m)) return [(float)$m[1], (float)$m[2]];
    if (preg_match('/[?&]destination=(-?\d+\.\d+),(-?\d+\.\d+)/', $url, $m)) return [(float)$m[1], (float)$m[2]];

    // 2. Try extracting place name from URL and geocoding via Geoapify
    $candidates = [];

    if (preg_match('#/maps/place/([^/@?]+)#', $url, $m)) {
        $candidates[] = urldecode(str_replace('+', ' ', $m[1]));
    }
    if (preg_match('/[?&](?:q|query)=([^&]+)/', $url, $m)) {
        $candidates[] = urldecode(str_replace('+', ' ', $m[1]));
    }
    if (preg_match('#/maps/search/([^/@?]+)#', $url, $m)) {
        $candidates[] = urldecode(str_replace('+', ' ', $m[1]));
    }

    foreach ($candidates as $q) {
        $q = trim($q);
        if (!$q) continue;
        $geo = geoapify_geocode($q);
        if ($geo) return [$geo['lat'], $geo['lng']];
    }

    return null;
}

/* =========================================================
   EMAIL VIA GMAIL SMTP OVER SSL (port 465)
   ========================================================= */
function send_email($to, $toName, $subject, $htmlBody) {
    $host = SMTP_HOST;
    $port = 465;
    $user = SMTP_USER;
    $pass = SMTP_PASS;
    $from = SMTP_FROM;
    $fromName = SMTP_FROM_NAME;

    $ctx = stream_context_create([
        'ssl' => ['verify_peer' => false, 'verify_peer_name' => false, 'allow_self_signed' => true]
    ]);

    $socket = @stream_socket_client('ssl://' . $host . ':' . $port, $errno, $errstr, 20, STREAM_CLIENT_CONNECT, $ctx);
    if (!$socket) { error_log("SMTP connect failed: $errstr ($errno)"); return false; }
    stream_set_timeout($socket, 20);

    $read = function() use ($socket) {
        $data = '';
        while (($line = fgets($socket, 515)) !== false) {
            $data .= $line;
            if (isset($line[3]) && $line[3] === ' ') break;
        }
        return $data;
    };
    $write = function($cmd) use ($socket) { fwrite($socket, $cmd . "\r\n"); };

    $greeting = $read();
    if (strpos($greeting, '220') === false) { error_log("SMTP greeting failed: $greeting"); fclose($socket); return false; }

    $hostname = $_SERVER['SERVER_NAME'] ?? 'localhost';
    $write("EHLO $hostname"); $read();
    $write("AUTH LOGIN"); $read();
    $write(base64_encode($user)); $read();
    $write(base64_encode($pass));
    $authResp = $read();
    if (strpos($authResp, '235') === false) { error_log("SMTP auth failed: $authResp"); fclose($socket); return false; }

    $write("MAIL FROM:<$from>"); $read();
    $write("RCPT TO:<$to>"); $read();
    $write("DATA"); $read();

    $headers = "From: =?UTF-8?B?" . base64_encode($fromName) . "?= <$from>\r\n";
    $headers .= "To: =?UTF-8?B?" . base64_encode($toName) . "?= <$to>\r\n";
    $headers .= "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "Content-Transfer-Encoding: base64\r\n";
    $headers .= "Date: " . date('r') . "\r\n";
    $headers .= "Message-ID: <" . bin2hex(random_bytes(8)) . "@$hostname>\r\n";

    $body = chunk_split(base64_encode($htmlBody));
    $write($headers . "\r\n" . $body . ".");
    $sendResp = $read();
    $write("QUIT");
    fclose($socket);
    $ok = strpos($sendResp, '250') !== false;
    if (!$ok) error_log("SMTP send failed: $sendResp");
    return $ok;
}

/* =========================================================
   NOTIFICATIONS
   ========================================================= */
function create_notification($userId, $type, $message, $link = null) {
    $stmt = db()->prepare('INSERT INTO notifications (user_id, type, message, link) VALUES (?, ?, ?, ?)');
    $stmt->execute([$userId, $type, $message, $link]);
}

/* =========================================================
   EMAIL WRAPPER
   ========================================================= */
function email_wrapper($title, $bodyHtml, $ctaText = null, $ctaLink = null) {
    $cta = '';
    if ($ctaText && $ctaLink) {
        $cta = "<p style='text-align:center;margin:28px 0'><a href='$ctaLink' style='background:#2342f0;color:#fff;padding:14px 32px;border-radius:999px;text-decoration:none;font-weight:600;display:inline-block'>$ctaText</a></p>";
    }
    return "
<div style='font-family:Arial,sans-serif;max-width:520px;margin:auto;background:#fff;border-radius:12px;padding:32px;border:1px solid #e2e8f0'>
  <div style='text-align:center;font-size:48px'>⚽</div>
  <h2 style='color:#2342f0;margin:15px 0;text-align:center'>$title</h2>
  $bodyHtml
  $cta
  <hr style='border:none;border-top:1px solid #e2e8f0;margin:20px 0'>
  <p style='color:#a0aec0;font-size:12px;text-align:center'>PlayPal — Find sports opponents near you</p>
</div>";
}


/* ===== Tournament cleanup ===== */
function cleanup_old_tournaments() {
    $stmt = db()->prepare('DELETE FROM tournaments WHERE COALESCE(end_date, start_date) < ?');
    $stmt->execute([date('Y-m-d')]);
}
cleanup_old_tournaments();



/* ===== Admin guard ===== */
function require_admin() {
    if (empty($_SESSION['user_id'])) json_out(['error' => 'Not authenticated'], 401);
    $stmt = db()->prepare('SELECT is_admin FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $u = $stmt->fetch();
    if (!$u || (int)$u['is_admin'] !== 1) json_out(['error' => 'Admin access required'], 403);
    return $_SESSION['user_id'];
}

function is_admin() {
    if (empty($_SESSION['user_id'])) return false;
    $stmt = db()->prepare('SELECT is_admin FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $u = $stmt->fetch();
    return $u && (int)$u['is_admin'] === 1;
}