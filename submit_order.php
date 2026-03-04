<?php
require_once 'db.php';

$user = getCurrentUser($pdo);
if (!$user) { header("Location: index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['cart_data'])) {
    
    $cartItems = json_decode($_POST['cart_data'], true);
    
    if (empty($cartItems)) {
        header("Location: cabinet.php"); exit;
    }

    $totalPrice = 0;
    foreach ($cartItems as $item) $totalPrice += (int)$item['price'];

    try {
        $pdo->beginTransaction();

        // Создаем заказ
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price) VALUES (?, ?)");
        $stmt->execute([$user['id'], $totalPrice]);
        $orderId = $pdo->lastInsertId();

        // Добавляем товары
        $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_title, price) VALUES (?, ?, ?, ?)");
        foreach ($cartItems as $item) {
            $stmtItem->execute([$orderId, $item['id'], $item['title'], (int)$item['price']]);
        }

        $pdo->commit();
        header("Location: cabinet.php?order_success=1");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Ошибка: " . $e->getMessage());
    }
} else {
    header("Location: cabinet.php");
}
?>