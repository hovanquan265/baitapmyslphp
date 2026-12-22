<?php
require_once __DIR__ . '/../model/connect.php';

$products = mysqli_query($conn, "SELECT p.id, p.name, p.image, p.price, p.saleprice, p.quantity, c.name AS category
    FROM products p LEFT JOIN categories c ON c.id = p.category_id
    ORDER BY p.id DESC");

include __DIR__ . '/header.php';
?>
<div class="db_product-list-page">
    <div class="page-heading">
        <h1>Danh sách sản phẩm</h1>
        <a href="product-add.php" class="btn btn-warning">Thêm sản phẩm</a>
    </div>

    <?php if (isset($_GET['addps'])): ?>
        <div class="alert alert-success">Thêm sản phẩm thành công!</div>
    <?php endif; ?>
    <?php if (isset($_GET['ps'])): ?>
        <div class="alert alert-success">Xóa sản phẩm thành công!</div>
    <?php endif; ?>
    <?php if (isset($_GET['pf'])): ?>
        <div class="alert alert-danger">Không thể hoàn tất thao tác sản phẩm!</div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-hover product-table">
            <tr>
                <th>ID</th><th>Hình ảnh</th><th>Tên sản phẩm</th><th>Danh mục</th>
                <th>Giá</th><th>Giảm</th><th>Số lượng</th><th>Thao tác</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($products)):
                // Mã hóa từng phần đường dẫn (tên ảnh mẫu có dấu cách)
                $src = '../' . implode('/', array_map('rawurlencode', explode('/', $row['image'])));
            ?>
                <tr>
                    <td><?php echo (int) $row['id']; ?></td>
                    <td><img class="product-thumbnail" src="<?php echo $src; ?>" alt="Chưa có ảnh"></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['category'] ?? ''); ?></td>
                    <td><?php echo number_format($row['price'], 0, ',', '.'); ?>đ</td>
                    <td><?php echo (float) $row['saleprice']; ?>%</td>
                    <td><?php echo (int) $row['quantity']; ?></td>
                    <td>
                        <a href="product-edit.php?idProduct=<?php echo (int) $row['id']; ?>">Sửa</a>
                        |
                        <a href="product-delete.php?idProducts=<?php echo (int) $row['id']; ?>"
                           onclick="return confirm('Bạn chắc chắn muốn xóa sản phẩm này?')">Xóa</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
