<?php
require 'config.php';
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
$stmt = $db->prepare('SELECT p.id, p.title, p.content, p.category, p.created_at, u.username FROM posts p JOIN users u ON p.user_id=u.id ORDER BY p.created_at DESC LIMIT ?');
$stmt->bindParam(1, $limit, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
jresp(['ok'=>true,'posts'=>$rows]);
?>