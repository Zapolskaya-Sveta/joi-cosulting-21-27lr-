<?php
require_once 'db.php';

// Проверка авторизации
$user = getCurrentUser($pdo);
if (!$user) { header("Location: index.php"); exit; }

// Получаем ID заказа
$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 1. Получаем данные заказа (с проверкой, что это заказ ЭТОГО пользователя)
$sql = "SELECT o.*, u.surname, u.name, u.patronymic, u.email 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE o.id = ? AND (o.user_id = ? OR ? = 'admin')"; 

$stmt = $pdo->prepare($sql);
$stmt->execute([$orderId, $user['id'], $user['role']]);
$order = $stmt->fetch();

if (!$order) {
    die("Заказ не найден или у вас нет прав на его просмотр.");
}

// 2. Получаем товары заказа
$stmtItems = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmtItems->execute([$orderId]);
$items = $stmtItems->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Чек №<?= $orderId ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; background: #f0f0f0; padding: 40px; }
        .receipt { 
            max-width: 400px; 
            margin: 0 auto; 
            background: #fff; 
            padding: 20px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.1); 
        }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 1px dashed #000; padding-bottom: 10px; }
        .info { margin-bottom: 20px; font-size: 14px; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px; }
        .items-table th { text-align: left; border-bottom: 1px solid #000; }
        .items-table td { padding: 5px 0; }
        .total { text-align: right; font-size: 18px; font-weight: bold; border-top: 1px solid #000; padding-top: 10px; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; }
        .btn-print { 
            display: block; width: 100%; padding: 10px; margin-top: 20px; 
            background: #E0C6AD; border: none; cursor: pointer; 
            text-align: center; text-decoration: none; color: black; font-weight: bold;
        }
        @media print {
            body { background: #fff; padding: 0; }
            .receipt { box-shadow: none; max-width: 100%; }
            .btn-print { display: none; }
        }
    </style>
</head>
<body>

<div class="receipt">
    <div class="header">
        <h2>J.O.Y.</h2>
        <p>Электронный чек</p>
    </div>

    <div class="info">
        <p><strong>Заказ №:</strong> <?= $order['id'] ?></p>
        <p><strong>Дата:</strong> <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></p>
        <p><strong>Покупатель:</strong> <?= htmlspecialchars($order['surname'] . ' ' . $order['name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th>Наименование</th>
                <th style="text-align: right;">Цена</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['product_title']) ?></td>
                <td style="text-align: right;"><?= number_format($item['price'], 0, '.', ' ') ?> ₽</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="total">
        ИТОГО: <?= number_format($order['total_price'], 0, '.', ' ') ?> ₽
    </div>

    <div class="footer">
        <p>Спасибо за покупку!</p>
        <p>J.O.Y. Consulting Group</p>
        <p>г. Москва, ул. Большая Полянка 42с1</p>
    </div>

    <a href="javascript:window.print()" class="btn-print">Скачать / Печать</a>
</div>

</body>
</html>