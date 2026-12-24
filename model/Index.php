<?php
require_once __DIR__ . '/connect.php';

$categories = [];
$categoryResult = mysqli_query($conn, 'SELECT id, name FROM categories ORDER BY id');
while ($category = mysqli_fetch_assoc($categoryResult)) {
    $categories[] = $category;
}

$searchTerm = trim((string) ($_GET['q'] ?? ''));
$products = [];

if ($searchTerm !== '') {
    $likeTerm = '%' . $searchTerm . '%';
    $statement = mysqli_prepare($conn, '
        SELECT p.id, p.name, p.image, p.price, p.saleprice, c.name AS category_name
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        WHERE p.name LIKE ? OR c.name LIKE ? OR p.keyword LIKE ?
        ORDER BY p.id
        LIMIT 12
    ');
    mysqli_stmt_bind_param($statement, 'sss', $likeTerm, $likeTerm, $likeTerm);
    mysqli_stmt_execute($statement);
    $productResult = mysqli_stmt_get_result($statement);
} else {
    $productResult = mysqli_query($conn, '
        SELECT p.id, p.name, p.image, p.price, p.saleprice, c.name AS category_name
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        ORDER BY p.id
        LIMIT 8
    ');
}
while ($product = mysqli_fetch_assoc($productResult)) {
    $products[] = $product;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function formatPrice($price)
{
    return number_format((float) $price, 0, ',', '.') . ' đ';
}

function productImageUrl($path)
{
    $path = trim((string) $path);
    $relativePath = ltrim($path, '/\\');
    $filePath = dirname(__DIR__) . DIRECTORY_SEPARATOR
        . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relativePath);
    if ($relativePath !== '' && file_exists($filePath)) {
        return '../' . $relativePath;
    }
    return '../images/background.jpg';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MyLiShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-row">
            <a class="brand" href="Index.php"><img src="../images/logohong.png" alt="MyLiShop"></a>
            <form class="search-form" action="Index.php" method="get">
                <input class="form-control" type="search" name="q" value="<?php echo e($searchTerm); ?>" placeholder="Tìm kiếm sản phẩm">
                <button class="btn search-btn" type="submit">Tìm kiếm</button>
            </form>
        </div>
        <nav class="category-nav">
            <div class="container">
                <a href="Index.php">Trang chủ</a>
                <?php foreach ($categories as $category): ?>
                    <a href="Index.php?q=<?php echo urlencode($category['name']); ?>"><?php echo e($category['name']); ?></a>
                <?php endforeach; ?>
            </div>
        </nav>
    </header>

    <main class="container page-content">
        <div id="shopCarousel" class="carousel slide shop-carousel" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#shopCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#shopCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#shopCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                <button type="button" data-bs-target="#shopCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active" data-bs-interval="5000">
                    <img src="../images/slide/slide-2.jpg" class="d-block w-100" alt="Giày nam phong cách">
                </div>
                <div class="carousel-item" data-bs-interval="5000">
                    <img src="../images/slide/slide-3.jpg" class="d-block w-100" alt="Áo khoác da nam">
                </div>
                <div class="carousel-item" data-bs-interval="5000">
                    <img src="../images/slide/slide-4.jpg" class="d-block w-100" alt="Quần jeans nam">
                </div>
                <div class="carousel-item" data-bs-interval="5000">
                    <img src="../images/slide/slide-5.jpg" class="d-block w-100" alt="Bộ sưu tập thời trang nữ">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#shopCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#shopCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

        <section class="product-section">
            <h1><?php echo $searchTerm !== '' ? 'Kết quả cho "' . e($searchTerm) . '"' : 'Sản phẩm nổi bật'; ?></h1>
            <?php if (count($products) === 0): ?>
                <p>Không tìm thấy sản phẩm phù hợp.</p>
            <?php endif; ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <article class="product-card">
                        <img src="<?php echo e(productImageUrl($product['image'])); ?>" alt="<?php echo e($product['name']); ?>">
                        <div class="product-card-body">
                            <span><?php echo e($product['category_name']); ?></span>
                            <h2><?php echo e($product['name']); ?></h2>
                            <strong><?php echo e(formatPrice($product['saleprice'] > 0 ? $product['saleprice'] : $product['price'])); ?></strong>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
