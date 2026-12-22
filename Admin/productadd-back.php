<?php
require_once __DIR__ . '/../model/connect.php';

function back($error)
{
    header('Location: product-add.php?error=' . $error);
    exit();
}

if (!isset($_POST['addProduct'])) {
    header('Location: product-add.php');
    exit();
}

// 1. Lấy và kiểm tra dữ liệu
$name     = trim($_POST['txtName'] ?? '');
$category = (int) ($_POST['category'] ?? 0);
$price    = (float) ($_POST['txtPrice'] ?? 0);
$sale     = (float) ($_POST['txtSalePrice'] ?? 0);
$quantity = (int) ($_POST['txtNumber'] ?? -1);
$keyword  = trim($_POST['txtKeyword'] ?? '');
$descript = trim($_POST['txtDescript'] ?? '');
$status   = 0;

if ($name === '' || $category <= 0 || $price < 20000 || $sale < 0 || $sale > 50 || $quantity < 0) {
    back('data');
}

// 2. Kiểm tra hình ảnh
$file = $_FILES['FileImage'] ?? null;
if (!$file || $file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) {
    back('image');
}

$types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
$info = getimagesize($file['tmp_name']);
if ($info === false || !isset($types[$info[2]])) {
    back('image');
}

// 3. Lưu ảnh với tên mới để không bị trùng
$folder = __DIR__ . '/../images/uploads/';
if (!is_dir($folder) && !mkdir($folder, 0755, true)) {
    back('upload');
}
$fileName = uniqid('sp_') . '.' . $types[$info[2]];
if (!move_uploaded_file($file['tmp_name'], $folder . $fileName)) {
    back('upload');
}
$image = 'images/uploads/' . $fileName;

// 4. Thêm vào database (prepared statement, chống SQL injection)
try {
    $stmt = mysqli_prepare($conn, "INSERT INTO products
        (name, category_id, image, description, price, saleprice, created, quantity, keyword, status)
        VALUES (?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'sissddisi',
        $name, $category, $image, $descript, $price, $sale, $quantity, $keyword, $status);
    mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $e) {
    unlink($folder . $fileName);
    error_log($e->getMessage());
    back('db');
}

header('Location: product-list.php?addps=success');
exit();
