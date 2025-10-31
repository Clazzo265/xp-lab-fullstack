<?php
require 'config.php';
if (empty($_SESSION['user_id'])) jresp(['ok'=>false,'error'=>'Unauthenticated']);
$uid = (int)$_SESSION['user_id'];
$stmt = $db->prepare('SELECT COALESCE(SUM(amount),0) as total FROM xp_log WHERE user_id = ?');
$stmt->execute([$uid]); $total = (int)$stmt->fetchColumn();
$stmt2 = $db->prepare('SELECT action_type, reason, amount, created_at FROM xp_log WHERE user_id=? ORDER BY created_at DESC LIMIT 50');
$stmt2->execute([$uid]); $rows = $stmt2->fetchAll();
jresp(['ok'=>true,'total'=>$total,'recent'=>$rows]);
?>