<?php
include 'includes/config.php';
include 'includes/header.php';

function productImage($url) {
    return !empty($url) ? htmlspecialchars($url) : 'assets/images/default-product.png';
}

$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';
$sql = "SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id WHERE 1";
if($category_filter > 0) $sql .= " AND p.category_id = $category_filter";
if($sort == 'price_asc') $sql .= " ORDER BY p.price ASC";
elseif($sort == 'price_desc') $sql .= " ORDER BY p.price DESC";
else $sql .= " ORDER BY p.product_id DESC";
$products = $conn->query($sql);
$categories = $conn->query("SELECT * FROM categories");
?>

<h2><i class="fas fa-store"></i> جميع المنتجات</h2>
<form method="get" style="display: flex; gap:1rem; margin-bottom:1rem; flex-wrap:wrap; align-items:center;">
    <select name="category">
        <option value="0">كل الفئات</option>
        <?php while($cat = $categories->fetch_assoc()): ?>
        <option value="<?= $cat['category_id'] ?>" <?= $category_filter==$cat['category_id']?'selected':'' ?>><?= htmlspecialchars($cat['name']) ?></option>
        <?php endwhile; ?>
    </select>
    <select name="sort">
        <option value="">ترتيب</option>
        <option value="price_asc" <?= $sort=='price_asc'?'selected':'' ?>>السعر: منخفض إلى مرتفع</option>
        <option value="price_desc" <?= $sort=='price_desc'?'selected':'' ?>>السعر: مرتفع إلى منخفض</option>
    </select>
    <button type="submit" class="btn"><i class="fas fa-filter"></i> تصفية</button>
</form>

<div class="product-grid">
    <?php while($row = $products->fetch_assoc()):
        $imgSrc = productImage($row['image_url']);
    ?>
    <div class="product-card">
        <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($row['name']) ?>">
        <h3><?= htmlspecialchars($row['name']) ?></h3>
        <p><?= number_format($row['price'],2) ?> ج.م</p>
        <button onclick="addToCartGuest(<?= $row['product_id'] ?>)"><i class="fas fa-cart-plus"></i> أضف للسلة</button>
        <a href="product_detail.php?id=<?= $row['product_id'] ?>"><i class="fas fa-info-circle"></i> تفاصيل</a>
    </div>
    <?php endwhile; ?>
</div>

<script>document.body.dataset.loggedin = "<?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>";</script>
<?php include 'includes/footer.php'; ?>
