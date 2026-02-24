<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit; // CORS preflight
}

require_once __DIR__ . '/db.php';

try{
    if(isset($_GET['id'])){
        $stmt = $pdo->prepare('SELECT id, name, price, stock, image, description FROM products WHERE id = ?');
        $stmt->execute([$_GET['id']]);
        $row = $stmt->fetch();
        if(!$row){ http_response_code(404); echo json_encode(['error'=>'Produto não encontrado']); exit; }
        echo json_encode($row);
    } else {
        $stmt = $pdo->query('SELECT id, name, price, stock, image, description FROM products');
        $rows = $stmt->fetchAll();
        echo json_encode($rows);
    }
}catch(Exception $e){
    http_response_code(500);
    echo json_encode(['error'=>'Erro no servidor','message'=>$e->getMessage()]);
}

?>
