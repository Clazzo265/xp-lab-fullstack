<?php
require 'config.php';
$input = json_decode(file_get_contents('php://input'), true);
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';
if (!$email || !$password) jresp(['ok'=>false,'error'=>'Missing']);
$stmt = $db->prepare('SELECT id,password_hash FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();
if (!$user || !password_verify($password, $user['password_hash'])) jresp(['ok'=>false,'error'=>'Invalid credentials']);
$_SESSION['user_id'] = (int)$user['id'];
jresp(['ok'=>true,'user_id'=>$_SESSION['user_id']]);
?>