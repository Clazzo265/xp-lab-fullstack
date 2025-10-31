<?php
// api/config.php - update DB creds for your environment
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

$DB_HOST = '127.0.0.1';
$DB_NAME = 'xp_lab';
$DB_USER = 'root';
$DB_PASS = ''; // change in production

try {
    $db = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok'=>false,'error'=>'DB connection failed']);
    exit;
}
session_start();
function jresp($data){ echo json_encode($data); exit; }
?>