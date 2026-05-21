<?php
include 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$order_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];
$isAdmin = ($_SESSION['role'] == 'admin');

$query = "SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.user_id WHERE o.order_id = $order_id";
if (!$isAdmin) {
    $query .= " AND o.user_id = $user_id";
}
$order = $conn->query($query)->fetch_assoc();

if (!$order) {
    echo "<p style='text-align:center;'>الطلب غير موجود أو لا تملك صلاحية الوصول.</p>";
    include 'includes/footer.php';
    exit;
}

$items = $conn->query("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.product_id WHERE oi.order_id = $order_id");

include 'includes/header.php';
?>

<h2>تفاصيل الطلب رقم #<?= $order_id ?></h2>
<div style="background: white; padding: 1.5rem; border-radius: 28px; margin-bottom: 2rem;">
    <p><strong>العميل:</strong> <?= htmlspecialchars($order['full_name']) ?></p>
    <p><strong>التاريخ:</strong> <?= $order['order_date'] ?></p>
    <p><strong>الحالة:</strong> <?= $order['status'] ?></p>
    <p><strong>عنوان الشحن:</strong> <?= nl2br(htmlspecialchars($order['shipping_address'])) ?></p>
</div>

<h3>المنتجات المطلوبة</h3>
<table>
    <thead>
        <tr><th>المنتج</th><th>الكمية</th><th>سعر الوحدة</th><th>الإجمالي</th></tr>
    </thead>
    <tbody>
    <?php $total = 0; while ($item = $items->fetch_assoc()):
        $sub = $item['quantity'] * $item['unit_price'];
        $total += $sub;
    ?>
        <tr>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= $item['quantity'] ?></td>
            <td><?= number_format($item['unit_price'], 2) ?> ج.م</td>
            <td><?= number_format($sub, 2) ?> ج.م</td>
        </tr>
    <?php endwhile; ?>
        <tr><td colspan="3"><strong>الإجمالي الكلي</strong></td><td><strong><?= number_format($total, 2) ?> ج.م</strong></td></tr>
    </tbody>
</table>

<a href="profile.php" class="btn" style="margin-top: 2rem; display: inline-block;"><i class="fas fa-arrow-right"></i> العودة إلى ملفي الشخصي</a>

<?php include 'includes/footer.php'; ?>
