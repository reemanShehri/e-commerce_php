<?php
include 'includes/config.php';
include 'includes/header.php';

function productImage($url) {
    return !empty($url) ? htmlspecialchars($url) : 'assets/images/default-product.png';
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT c.*, p.name, p.price, p.image_url FROM cart_items c JOIN products p ON c.product_id = p.product_id WHERE c.user_id = $user_id");
?>

<h2><i class="fas fa-shopping-cart"></i> عربة التسوق</h2>

<?php if ($result->num_rows == 0): ?>
    <div style="text-align: center; padding: 3rem; background: white; border-radius: 28px;">
        <i class="fas fa-cart-shopping" style="font-size: 4rem; color: #cbd5e1;"></i>
        <p style="margin-top: 1rem;">سلتك فارغة.</p>
        <a href="products.php" class="btn">تسوق الآن</a>
    </div>
<?php else: ?>
    <table>
        <thead>
            <tr><th>المنتج</th><th>السعر</th><th>الكمية</th><th>المجموع</th><th></th></tr>
        </thead>
        <tbody>
        <?php $total = 0; while ($row = $result->fetch_assoc()):
            $sub = $row['price'] * $row['quantity'];
            $total += $sub;
            $imgSrc = productImage($row['image_url']);
        ?>
            <tr>
                <td>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <img src="<?= $imgSrc ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                        <?= htmlspecialchars($row['name']) ?>
                    </div>
                </td>
                <td><?= number_format($row['price'], 2) ?> ج.م</td>
                <td><input type="number" value="<?= $row['quantity'] ?>" min="1" onchange="updateCart(<?= $row['cart_id'] ?>, this.value)" style="width: 70px;"></td>
                <td><?= number_format($sub, 2) ?> ج.م</td>
                <td><button onclick="removeItem(<?= $row['cart_id'] ?>)" class="btn" style="background: #ef4444;"><i class="fas fa-trash-alt"></i></button></td>
            </tr>
        <?php endwhile; ?>
        <tr><td colspan="3"><strong>الإجمالي الكلي</strong></td><td colspan="2"><strong><?= number_format($total, 2) ?> ج.م</strong></td></tr>
        </tbody>
    </table>
    <div style="margin-top: 2rem; text-align: left;">
        <a href="checkout.php" class="btn"><i class="fas fa-credit-card"></i> إنهاء الطلب</a>
    </div>
<?php endif; ?>

<script>
function updateCart(id, qty) {
    fetch('update_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'cart_id=' + id + '&quantity=' + qty
    }).then(() => location.reload());
}
function removeItem(id) {
    fetch('remove_from_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'cart_id=' + id
    }).then(() => location.reload());
}
</script>

<?php include 'includes/footer.php'; ?>
