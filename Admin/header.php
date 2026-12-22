<?php
// Phần đầu + menu trái dùng chung cho các trang admin
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản trị MyLiShop</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <div class="brand"><img src="images/logohong.png" alt="MyLiShop"></div>
        <a class="dashboard-link" href="product-list.php"><i class="fa fa-dashboard"></i> Trang quản trị</a>
        <nav class="admin-menu">
            <div class="menu-heading"><i class="fa fa-cube"></i> Sản phẩm</div>
            <div class="submenu">
                <a href="product-list.php" class="<?php echo strcasecmp($current, 'product-list.php') == 0 ? 'active' : ''; ?>">Danh sách sản phẩm</a>
                <a href="product-add.php" class="<?php echo strcasecmp($current, 'product-add.php') == 0 ? 'active' : ''; ?>">Thêm sản phẩm</a>
            </div>
        </nav>
    </aside>
    <main class="admin-content">
