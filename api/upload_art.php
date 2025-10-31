<?php
require 'config.php';
if (empty($_SESSION['user_id'])) { echo json_encode(['ok'=>false,'error'=>'Unauthenticated']); exit; }
$uid = (int)$_SESSION['user_id'];
if (empty($_FILES['image'])) { echo json_encode(['ok'=>false,'error'=>'No file uploaded']); exit; }
$title = trim($_POST['title'] ?? '');
$caption = trim($_POST['caption'] ?? '');
$category = $_POST['category'] ?? 'Other';
$file = $_FILES['image'];
$allowed = ['image/jpeg','image/png','image/webp','image/svg+xml'];
if (!in_array($file['type'], $allowed)) { echo json_encode(['ok'=>false,'error'=>'Invalid file type']); exit; }
if ($file['size'] > 5 * 1024 * 1024) { echo json_encode(['ok'=>false,'error'=>'File too large (max 5MB)']); exit; }
$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$rand = bin2hex(random_bytes(8));
$destName = $rand . '.' . $ext;
$uploadsDir = __DIR__ . '/../uploads';
if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);
$dest = $uploadsDir . '/' . $destName;
if (!move_uploaded_file($file['tmp_name'], $dest)) { echo json_encode(['ok'=>false,'error'=>'Failed to move uploaded file']); exit; }
try {
    $stmt = $db->prepare('INSERT INTO art (user_id,title,filename,caption,category) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$uid, $title, $destName, $caption, $category]);
    $artId = (int)$db->lastInsertId();
    $xp_amount = 30;
    $stmt2 = $db->prepare('SELECT COALESCE(SUM(amount),0) as today FROM xp_log WHERE user_id=? AND DATE(created_at)=CURDATE()');
    $stmt2->execute([$uid]); $today = (int)$stmt2->fetchColumn();
    $dailyCap = 400;
    if ($today + $xp_amount > $dailyCap) jresp(['ok'=>false,'error'=>'Daily XP cap would be exceeded']);
    $ins = $db->prepare('INSERT INTO xp_log (user_id,action_type,reason,amount,metadata) VALUES (?, ?, ?, ?, ?)');
    $ins->execute([$uid, 'art_upload', "Art #$artId", $xp_amount, json_encode(['art_id'=>$artId])]);
    echo json_encode(['ok'=>true,'art_id'=>$artId,'xp'=>$xp_amount,'filename'=>$destName]);
} catch (PDOException $e) {
    echo json_encode(['ok'=>false,'error'=>'DB error']);
}
?>