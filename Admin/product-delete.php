<?php
require_once __DIR__ . '/../model/connect.php';

$idProduct = filter_input(INPUT_GET, 'idProducts', FILTER_VALIDATE_INT);
if (!$idProduct || $idProduct < 1) {
    header('Location: product-list.php?pf=fail');
    exit();
}

try {
    $stmt = mysqli_prepare($conn, 'DELETE FROM products WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $idProduct);
    mysqli_stmt_execute($stmt);
    $deleted = mysqli_stmt_affected_rows($stmt) > 0;
    mysqli_stmt_close($stmt);
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    $deleted = false;
}

header('Location: product-list.php?' . ($deleted ? 'ps=success' : 'pf=fail'));
exit();