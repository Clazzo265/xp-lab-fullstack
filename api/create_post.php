<?php
require 'config.php';
if (empty($_SESSION['user_id'])) jresp(['ok'=>false,'error'=>'Unauthenticated']);
$uid = (int)$_SESSION['user_id'];
$input = json_decode(file_get_contents('php://input'), true);
$title = trim($input['title'] ?? '');
$content = trim($input['content'] ?? '');
$category = $input['category'] ?? 'Other';
if (strlen($content) < 150) jresp(['ok'=>false,'error'=>'Post too short (min 150 chars)']);
try {
    $stmt = $db->prepare('INSERT INTO posts (user_id,title,content,category) VALUES (?, ?, ?, ?)');
    $stmt->execute([$uid, $title, $content, $category]);
    $postId = (int)$db->lastInsertId();
    $xp_amount = 25;
    $stmt2 = $db->prepare('SELECT COALESCE(SUM(amount),0) as today FROM xp_log WHERE user_id=? AND DATE(created_at)=CURDATE()');
    $stmt2->execute([$uid]); $today = (int)$stmt2->fetchColumn();
    $dailyCap = 400;
    if ($today + $xp_amount > $dailyCap) jresp(['ok'=>false,'error'=>'Daily XP cap would be exceeded']);
    $ins = $db->prepare('INSERT INTO xp_log (user_id,action_type,reason,amount,metadata) VALUES (?, ?, ?, ?, ?)');
    $ins->execute([$uid, 'post_create', "Post #$postId", $xp_amount, json_encode(['post_id'=>$postId])]);
    jresp(['ok'=>true,'post_id'=>$postId,'xp'=>$xp_amount]);
} catch (PDOException $e) {
    jresp(['ok'=>false,'error'=>'DB error']);
}
?>