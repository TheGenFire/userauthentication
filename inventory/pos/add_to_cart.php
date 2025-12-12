<?php
session_start();
require_once "../db.php";

$product_id = trim($_POST['product_id']);
$qty = (int) $_POST['quantity'];

if (!preg_match("/^[A-Z]{3}-\d{5}$/", $product_id)) {
    die("Error: Invalid Product ID Format. <a href='pos.php'>Back</a>");
}

$stmt = $pdo->prepare("SELECT * FROM items WHERE product_id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Error: Product not found. <a href='pos.php'>Back</a>");
}

$available = (int) $product['quantity'];

$existing_qty = $_SESSION['cart'][$product_id]['quantity'] ?? 0;

if ($qty + $existing_qty > $available) {
    die("Error: Insufficient stock. <a href='pos.php'>Back</a>");
}

$_SESSION['cart'][$product_id] = [
    "name" => $product['name'],
    "price" => $product['price'],
    "quantity" => $existing_qty + $qty
];

header("Location: pos.php");
exit;
