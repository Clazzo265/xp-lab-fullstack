<?php
require 'config.php';
if (empty($_SESSION['user_id'])) jresp(['ok'=>false,'error'=>'Unauthenticated']);
$uid = (int)$_SESSION['user_id'];
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';
$amount = (int)($input['amount'] ?? 0);
$reason = $input['reason'] ?? '';
if (!$action || $amount <= 0) jresp(['ok'=>false,'error'=>'Bad input']);
$stmt = $db->prepare('SELECT COALESCE(SUM(amount),0) as today FROM xp_log WHERE user_id=? AND DATE(created_at)=CURDATE()');
$stmt->execute([$uid]); $today = (int)$stmt->fetchColumn();
$dailyCap = 400;
if ($today + $amount > $dailyCap) jresp(['ok'=>false,'error'=>'Daily cap reached']);
$stmt2 = $db->prepare('SELECT created_at FROM xp_log WHERE user_id=? AND action_type=? ORDER BY created_at DESC LIMIT 1');
$stmt2->execute([$uid, $action]);
$last = $stmt2->fetchColumn();
if ($last) { $prev = strtotime($last); if (time() - $prev < 600) jresp(['ok'=>false,'error'=>'Action cooldown (10min)']); }
$ins = $db->prepare('INSERT INTO xp_log (user_id,action_type,reason,amount,metadata) VALUES (?, ?, ?, ?, ?)');
$ins->execute([$uid, $action, $reason, $amount, json_encode(['source'=>'client'])]);
jresp(['ok'=>true,'awarded'=>$amount]);
?>