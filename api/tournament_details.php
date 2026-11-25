<?php
require_once __DIR__ . '/../helpers.php';
$userId = require_login();

$id = (int)($_GET['id'] ?? 0);
if (!$id) json_out(['error' => 'Missing id'], 400);

$stmt = db()->prepare('SELECT t.*, u.name AS host_name FROM tournaments t JOIN users u ON u.id = t.created_by WHERE t.id = ?');
$stmt->execute([$id]);
$t = $stmt->fetch();
if (!$t) json_out(['error' => 'Not found'], 404);

$stmt = db()->prepare('SELECT tt.team_name, tt.team_size, u.name AS captain_name FROM tournament_teams tt JOIN users u ON u.id = tt.captain_user_id WHERE tt.tournament_id = ? AND tt.status = "accepted"');
$stmt->execute([$id]);
$t['accepted_teams'] = $stmt->fetchAll();

$stmt = db()->prepare('SELECT COUNT(*) FROM tournament_teams WHERE tournament_id = ? AND status = "accepted"');
$stmt->execute([$id]);
$t['teams_joined'] = (int)$stmt->fetchColumn();

$t['id'] = (int)$t['id'];
$t['max_teams'] = (int)$t['max_teams'];
$t['created_by'] = (int)$t['created_by'];
$t['entry_fee'] = (float)$t['entry_fee'];
$t['prize_winner'] = (float)$t['prize_winner'];
$t['prize_runner'] = (float)$t['prize_runner'];

json_out($t);