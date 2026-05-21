<?php
include 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = $_POST['shipping_address'];
    $cart = $conn->query("SELECT * FROM cart_items WHERE user_id = $user_id");
    if ($cart->num_rows == 0) {
        header("Location: cart.php");
        exit;
    }

    $total = 0;
    $items = [];
    while ($row = $cart->fetch_assoc()) {
        $prod = $conn->query("SELECT price FROM products WHERE product_id = " . $row['product_id'])->fetch_assoc();
        $price = $prod['price'];
        $total += $price * $row['quantity'];
        $items[] = [
            'product_id' => $row['product_id'],
            'quantity' => $row['quantity'],
            'unit_price' => $price
        ];
    }

    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, shipping_address) VALUES (?,?,?)");
    $stmt->bind_param("ids", $user_id, $total, $address);
    $stmt->execute();
    $order_id = $conn->insert_id;

    foreach ($items as $item) {
        $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?,?,?,?)");
        $stmt2->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['unit_price']);
        $stmt2->execute();
    }

    $conn->query("DELETE FROM cart_items WHERE user_id = $user_id");

    // عرض صفحة نجاح الطلب
    include 'includes/header.php';
    echo "<div style='text-align: center; background: white; padding: 2rem; border-radius: 28px;'>";
    echo "<i class='fas fa-check-circle' style='font-size: 4rem; color: #10b981;'></i>";
    echo "<h2>تم تقديم الطلب بنجاح!</h2>";
    echo "<p>رقم طلبك: #$order_id</p>";
    echo "<a href='profile.php' class='btn'>عرض طلباتي</a>";
    echo "</div>";
    include 'includes/footer.php';
    exit;
}

// عرض نموذج عنوان الشحن
include 'includes/header.php';
$user = $conn->query("SELECT address FROM users WHERE user_id = $user_id")->fetch_assoc();
?>

<div style="max-width: 600px; margin: auto; background: white; padding: 2rem; border-radius: 28px;">
    <h2><i class="fas fa-truck"></i> إتمام الطلب</h2>
    <form method="post">
        <div class="form-group">
            <label>عنوان الشحن</label>
            <textarea name="shipping_address" required><?= htmlspecialchars($user['address']) ?></textarea>
        </div>
        <button type="submit" class="btn">تأكيد الطلب</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
