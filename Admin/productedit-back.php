<?php
require_once __DIR__ . '/../model/connect.php';

function redirectToProductEdit($idProduct, $status)
{
    header('Location: product-edit.php?idProduct=' . $idProduct . '&' . $status);
    exit();
}

$idProduct = filter_input(INPUT_GET, 'idProduct', FILTER_VALIDATE_INT);
if (!$idProduct || $idProduct < 1 || !isset($_POST['editProduct'])) {
    header('Location: product-list.php?pf=fail');
    exit();
}

$name = trim((string) ($_POST['txtName'] ?? ''));
$category = filter_var($_POST['category'] ?? null, FILTER_VALIDATE_INT);
$priceInput = $_POST['txtPrice'] ?? null;
$saleInput = $_POST['txtSalePrice'] ?? '0';
$quantity = filter_var($_POST['txtNumber'] ?? null, FILTER_VALIDATE_INT);
$keyword = trim((string) ($_POST['txtKeyword'] ?? ''));
$description = trim((string) ($_POST['txtDescript'] ?? ''));
$status = filter_var($_POST['status'] ?? '0', FILTER_VALIDATE_INT);

if (
    $name === '' || $category === false || $category < 1 ||
    !is_numeric($priceInput) || (float) $priceInput < 20000 ||
    !is_numeric($saleInput) || (float) $saleInput < 0 || (float) $saleInput > 50 ||
    $quantity === false || $quantity < 0 ||
    $status === false || !in_array($status, [0, 1], true)
) {
    redirectToProductEdit($idProduct, 'ef=editfail');
}

try {
    $lookup = mysqli_prepare($conn, 'SELECT image FROM products WHERE id = ?');
    mysqli_stmt_bind_param($lookup, 'i', $idProduct);
    mysqli_stmt_execute($lookup);
    mysqli_stmt_bind_result($lookup, $image);
    if (!mysqli_stmt_fetch($lookup)) {
        mysqli_stmt_close($lookup);
        header('Location: product-list.php?pf=fail');
        exit();
    }
    mysqli_stmt_close($lookup);

    $newImagePath = null;
    $file = $_FILES['FileImage'] ?? null;
    if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) {
            redirectToProductEdit($idProduct, 'ef=editfail');
        }

        $imageInfo = getimagesize($file['tmp_name']);
        $extensions = [
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_GIF => 'gif',
            IMAGETYPE_WEBP => 'webp',
        ];
        if ($imageInfo === false || !isset($extensions[$imageInfo[2]])) {
            redirectToProductEdit($idProduct, 'ef=editfail');
        }

        $uploadDirectory = __DIR__ . '/../images/uploads/';
        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true)) {
            redirectToProductEdit($idProduct, 'ef=editfail');
        }

        $fileName = uniqid('sp_') . '.' . $extensions[$imageInfo[2]];
        $newImagePath = $uploadDirectory . $fileName;
        if (!move_uploaded_file($file['tmp_name'], $newImagePath)) {
            redirectToProductEdit($idProduct, 'ef=editfail');
        }

        $image = 'images/uploads/' . $fileName;
    }

    $price = (float) $priceInput;
    $salePrice = (float) $saleInput;
    $stmt = mysqli_prepare($conn, 'UPDATE products
        SET name = ?, category_id = ?, image = ?, description = ?, price = ?,
            saleprice = ?, quantity = ?, keyword = ?, status = ?
        WHERE id = ?');
    mysqli_stmt_bind_param(
        $stmt,
        'sissddisii',
        $name,
        $category,
        $image,
        $description,
        $price,
        $salePrice,
        $quantity,
        $keyword,
        $status,
        $idProduct
    );
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
} catch (mysqli_sql_exception $e) {
    if (isset($newImagePath) && $newImagePath !== null && file_exists($newImagePath)) {
        unlink($newImagePath);
    }
    error_log($e->getMessage());
    redirectToProductEdit($idProduct, 'ef=editfail');
}

redirectToProductEdit($idProduct, 'es=editsuccess');
