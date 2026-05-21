<?php
include 'includes/config.php';
include 'includes/header.php';

function productImage($url) {
    return !empty($url) ? htmlspecialchars($url) : 'assets/images/default-product.png';
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo "<p style='text-align:center;'>المنتج غير موجود.</p>";
    include 'includes/footer.php';
    exit;
}

$imgSrc = productImage($product['image_url']);
?>

<div style="display: flex; gap: 2rem; flex-wrap: wrap; background: white; border-radius: 28px; padding: 2rem; box-shadow: 0 8px 20px rgba(0,0,0,0.05);">
    <div style="flex: 1; text-align: center;">
        <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 100%; max-width: 400px; border-radius: 24px;">
    </div>
    <div style="flex: 1;">
        <h2 style="font-size: 2rem;"><?= htmlspecialchars($product['name']) ?></h2>
        <p style="color: #475569; line-height: 1.6;"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
        <p style="font-size: 1.8rem; color: #3b82f6; font-weight: bold; margin: 1rem 0;">
            <?= number_format($product['price'], 2) ?> ج.م
        </p>
        <p><i class="fas fa-boxes"></i> المخزون: <strong><?= $product['stock'] ?></strong></p>
        <?php if ($product['stock'] > 0): ?>
        <form action="add_to_cart.php" method="post" style="margin-top: 1.5rem;">
            <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
            <label for="quantity">الكمية:</label>
            <input type="number" name="quantity" id="quantity" value="1" min="1" max="<?= $product['stock'] ?>" style="width: 80px; margin: 0 10px;">
            <button type="submit" class="btn"><i class="fas fa-cart-plus"></i> أضف إلى السلة</button>
        </form>
        <?php else: ?>
        <p style="color: red;">نفذ من المخزن</p>
        <?php endif; ?>
        <div style="margin-top: 2rem;">
            <a href="products.php" class="btn" style="background: #e2e8f0; color: #1e293b;"><i class="fas fa-arrow-right"></i> العودة للمنتجات</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
