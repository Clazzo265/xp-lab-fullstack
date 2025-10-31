<?php
require 'config.php';
$input = json_decode(file_get_contents('php://input'), true);
$username = trim($input['username'] ?? '');
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';
if (!$username || !$email || !$password) jresp(['ok'=>false,'error'=>'Missing fields']);
$hash = password_hash($password, PASSWORD_DEFAULT);
try {
    $stmt = $db->prepare('INSERT INTO users (username,email,password_hash) VALUES (?, ?, ?)');
    $stmt->execute([$username, $email, $hash]);
    $uid = (int)$db->lastInsertId();
    $_SESSION['user_id'] = $uid;
    jresp(['ok'=>true,'user_id'=>$uid]);
} catch (PDOException $e) {
    jresp(['ok'=>false,'error'=>'User exists or DB error']);
}
?>