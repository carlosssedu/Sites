<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit; // CORS preflight
}

require_once __DIR__ . '/db.php';

$body = json_decode(file_get_contents('php://input'), true);
if(!$body || !isset($body['items']) || !is_array($body['items'])){
    http_response_code(400);
    echo json_encode(['error'=>'Requisição inválida: items são necessários']);
    exit;
}

$items = $body['items'];

try{
    $pdo->beginTransaction();

    $total = 0.0;

    foreach($items as $it){
        if(!isset($it['id']) || !isset($it['quantidade'])) throw new Exception('Item inválido');
        $id = $it['id'];
        $qty = (int)$it['quantidade'];
        if($qty <= 0) throw new Exception('Quantidade inválida para '.$id);

        $stmt = $pdo->prepare('SELECT price, stock FROM products WHERE id = ? FOR UPDATE');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if(!$row) throw new Exception('Produto não encontrado: '.$id);
        if($row['stock'] < $qty) throw new Exception('Sem estoque para: '.$id);

        $price = (float)$row['price'];
        $total += $price * $qty;

        $upd = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
        $upd->execute([$qty, $id]);
    }

    // Criar pedido (aqui sem pagamento) com status 'pending'
    $ins = $pdo->prepare('INSERT INTO orders (total, status, created_at) VALUES (?, ?, NOW())');
    $ins->execute([$total, 'pending']);
    $orderId = $pdo->lastInsertId();

    $insItem = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
    foreach($items as $it){
        $price = isset($it['price']) ? (float)$it['price'] : 0.0;
        $insItem->execute([$orderId, $it['id'], (int)$it['quantidade'], $price]);
    }

    $pdo->commit();

    echo json_encode(['success'=>true, 'order_id'=>$orderId, 'total'=>$total]);

}catch(Exception $e){
    if($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(400);
    echo json_encode(['error'=>$e->getMessage()]);
}

?>
