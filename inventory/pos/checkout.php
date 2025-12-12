<?php
session_start();
require_once "../db.php";

if (empty($_SESSION['cart'])) {
    die("Error: Cart is empty. <a href='pos.php'>Back</a>");
}

$payment = floatval($_POST['payment']);

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

if ($payment < $total) {
    die("Error: Payment is not enough. <a href='pos.php'>Back</a>");
}

$change = $payment - $total;

foreach ($_SESSION['cart'] as $pid => $item) {
    $stmt = $pdo->prepare("UPDATE items SET quantity = quantity - ? WHERE product_id = ?");
    $stmt->execute([$item['quantity'], $pid]);
}

$_SESSION['receipt'] = [
    "items" => $_SESSION['cart'],
    "total" => $total,
    "payment" => $payment,
    "change" => $change
];

$_SESSION['cart'] = [];

header("Location: receipt.php");
exit;
