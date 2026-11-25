<?php
require_once __DIR__ . '/../helpers.php';

$stmt = db()->query('
  SELECT t.id, t.title, t.sport, t.city, t.location, t.start_date, t.end_date,
         t.max_teams, t.entry_fee, t.prize_winner, t.prize_runner, u.name AS host_name,
         (SELECT COUNT(*) FROM tournament_teams WHERE tournament_id = t.id AND status = "accepted") AS teams_joined
  FROM tournaments t JOIN users u ON u.id = t.created_by
  ORDER BY t.created_at DESC LIMIT 12
');
$rows = $stmt->fetchAll();
foreach ($rows as &$t) {
    $t['id'] = (int)$t['id'];
    $t['max_teams'] = (int)$t['max_teams'];
    $t['teams_joined'] = (int)$t['teams_joined'];
    $t['entry_fee'] = (float)$t['entry_fee'];
    $t['prize_winner'] = (float)$t['prize_winner'];
    $t['prize_runner'] = (float)$t['prize_runner'];
}
json_out($rows);