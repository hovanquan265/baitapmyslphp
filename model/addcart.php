<?php
session_start();
require_once __DIR__ . '/connect.php';

$productId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($productId <= 0) {
    header('Location: Index.php');
    exit;
}

$statement = mysqli_prepare(
    $conn,
    'SELECT id, name, image, price, saleprice FROM products WHERE id = ?'
);
mysqli_stmt_bind_param($statement, 'i', $productId);
mysqli_stmt_execute($statement);
$result = mysqli_stmt_get_result($statement);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    header('Location: Index.php');
    exit;
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$productId])) {
    $_SESSION['cart'][$productId]['quantity']++;
} else {
    $_SESSION['cart'][$productId] = [
        'id' => (int) $product['id'],
        'name' => $product['name'],
        'image' => $product['image'],
        'price' => (float) $product['price'],
        'saleprice' => (float) $product['saleprice'],
        'quantity' => 1,
    ];
}

header('Location: Index.php');
