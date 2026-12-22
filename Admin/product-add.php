<?php
require_once __DIR__ . '/../model/connect.php';

$errors = [
    'image'  => 'Vui lòng chọn hình ảnh hợp lệ (jpg, png, gif, webp, tối đa 5MB)!',
    'upload' => 'Không lưu được hình ảnh, hãy kiểm tra thư mục images/uploads.',
    'data'   => 'Dữ liệu chưa hợp lệ, vui lòng kiểm tra lại.',
    'db'     => 'Không thêm được sản phẩm vào database.',
];
$error = isset($_GET['error']) && is_string($_GET['error']) && isset($errors[$_GET['error']])
    ? $errors[$_GET['error']] : '';

$categories = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY id");

include __DIR__ . '/header.php';
?>
<h1>Thêm sản phẩm</h1>

<?php if ($error): ?>
    <div class="alert alert-danger product-form"><?php echo $error; ?></div>
<?php endif; ?>

<form class="product-form" action="productadd-back.php" method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label>Tên sản phẩm</label>
        <input type="text" class="form-control" name="txtName" placeholder="Nhập tên sản phẩm" maxlength="255" required>
    </div>

    <div class="form-group">
        <label>Danh mục sản phẩm</label>
        <select class="form-control" name="category" required>
            <?php while ($row = mysqli_fetch_assoc($categories)): ?>
                <option value="<?php echo (int) $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="row">
        <div class="col-xs-6">
            <div class="form-group">
                <label>Giá sản phẩm</label>
                <input type="number" class="form-control" name="txtPrice" placeholder="Nhập giá sản phẩm" min="20000" required>
            </div>
        </div>
        <div class="col-xs-6">
            <div class="form-group">
                <label>Phần trăm giảm (nếu có)</label>
                <input type="number" class="form-control" name="txtSalePrice" value="0" min="0" max="50">
            </div>
        </div>
    </div>

    <div class="form-group">
        <label>Số lượng sản phẩm</label>
        <input type="number" class="form-control" name="txtNumber" placeholder="Nhập số lượng sản phẩm" min="0" required>
    </div>

    <div class="form-group image-field">
        <label>Chọn hình ảnh sản phẩm</label>
        <input type="file" name="FileImage" accept="image/*" required style="max-width:100%">
    </div>

    <div class="form-group">
        <label>Nhập từ cho khách hàng tìm kiếm</label>
        <input type="text" class="form-control" name="txtKeyword" placeholder="Nhập từ khóa tìm kiếm" maxlength="45">
    </div>

    <div class="form-group">
        <label>Mô tả sản phẩm</label>
        <textarea class="form-control" rows="3" name="txtDescript"></textarea>
    </div>

    <div class="row form-actions">
        <div class="col-xs-6">
            <button type="submit" name="addProduct" class="btn btn-submit">Thêm</button>
        </div>
        <div class="col-xs-6">
            <button type="reset" class="btn btn-reset">Thiết lập lại</button>
        </div>
    </div>
</form>
<?php include __DIR__ . '/footer.php'; ?>
