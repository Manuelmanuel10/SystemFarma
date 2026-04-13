<?php
session_start();
require_once 'config/db.php';

$data = json_decode(file_get_contents("php://input"), true);

$cart = $data['cart'];
$payment = $data['payment'];

$total = 0;
foreach($cart as $item){
    $total += $item['price'] * $item['qty'];
}

// Inserir venda
$stmt = $conn->prepare("
    INSERT INTO sales (user_id, total_price, payment_method)
    VALUES (?, ?, ?)
");
$stmt->execute([$_SESSION['user_id'], $total, $payment]);

$sale_id = $conn->lastInsertId();

// Inserir itens + atualizar stock
foreach($cart as $item){

    $conn->prepare("
        INSERT INTO sale_items (sale_id, medicine_id, quantity, price)
        VALUES (?, ?, ?, ?)
    ")->execute([$sale_id, $item['id'], $item['qty'], $item['price']]);

    // Baixa no stock
    $conn->prepare("
        UPDATE medicines SET stock = stock - ?
        WHERE id = ?
    ")->execute([$item['qty'], $item['id']]);
}

echo json_encode(["sale_id"=>$sale_id]);