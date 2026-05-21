<?php
include 'includes/config.php';
include 'includes/header.php';

// دالة مساعدة للحصول على رابط الصورة أو الافتراضي
function productImage($url) {
    return !empty($url) ? htmlspecialchars($url) : 'assets/images/default-product.png';
}
?>

<section style="text-align: center; margin-bottom: 3rem;">
    <?php if (isset($_SESSION['user_id'])): ?>
        <h1 style="font-size: 2.5rem;">
            مرحباً بك يا
            <span style="color:#3b82f6;"><?= htmlspecialchars($_SESSION['full_name']) ?></span>
            في <span style="color:#f59e0b;">ShopWave</span> 🎉
        </h1>
        <p style="color:#475569;">يسعدنا عودتك، استمتع بتسوقك مع أفضل العروض</p>
    <?php else: ?>
        <h1 style="font-size: 2.5rem;">
            مرحباً بك في
            <span style="color:#3b82f6;">ShopWave</span>
        </h1>
        <p style="color:#475569;">اكتشف أحدث المنتجات بأفضل الأسعار</p>
        <a href="register.php" class="btn" style="margin-top: 1rem; display: inline-block;">
            <i class="fas fa-user-plus"></i> انضم إلينا الآن
        </a>
    <?php endif; ?>
</section>

<div class="product-grid">
    <?php
    $result = $conn->query("SELECT * FROM products LIMIT 6");
    while ($row = $result->fetch_assoc()):
        $imgSrc = productImage($row['image_url']);
    ?>
    <div class="product-card">
        <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($row['name']) ?>">
        <h3><?= htmlspecialchars($row['name']) ?></h3>
        <p><?= number_format($row['price'], 2) ?> ج.م</p>
        <button onclick="addToCartGuest(<?= $row['product_id'] ?>)">
            <i class="fas fa-cart-plus"></i> أضف للسلة
        </button>
        <a href="product_detail.php?id=<?= $row['product_id'] ?>">
            <i class="fas fa-eye"></i> تفاصيل
        </a>
    </div>
    <?php endwhile; ?>
</div>

<script>
    document.body.dataset.loggedin = "<?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>";
</script>

<?php include 'includes/footer.php'; ?>
