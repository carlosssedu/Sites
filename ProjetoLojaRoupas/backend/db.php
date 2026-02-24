<?php
require_once __DIR__ . '/config.php';

try{
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
}catch(Exception $e){
    if(defined('DEBUG') && DEBUG){
        header('Content-Type: application/json', true, 500);
        echo json_encode(['error' => 'DB connection failed', 'message' => $e->getMessage()]);
    } else {
        header('Content-Type: application/json', true, 500);
        echo json_encode(['error' => 'DB connection failed']);
    }
    exit;
}

?>
