<?php
include 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// تحديث بيانات المستخدم
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $stmt = $conn->prepare("UPDATE users SET full_name=?, phone=?, address=? WHERE user_id=?");
    $stmt->bind_param("sssi", $name, $phone, $address, $user_id);
    $stmt->execute();
    $_SESSION['full_name'] = $name;
    $msg = "تم تحديث الملف الشخصي بنجاح.";
}

$user = $conn->query("SELECT * FROM users WHERE user_id = $user_id")->fetch_assoc();
$orders = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_date DESC");

include 'includes/header.php';
?>

<h2><i class="fas fa-user-circle"></i> ملفي الشخصي</h2>

<?php if (isset($msg)): ?>
    <p style="color: green;"><?= $msg ?></p>
<?php endif; ?>

<div style="display: flex; gap: 2rem; flex-wrap: wrap;">
    <!-- نموذج التحديث -->
    <div style="flex: 1; background: white; padding: 1.5rem; border-radius: 28px;">
        <form method="post">
            <div class="form-group">
                <label>الاسم الكامل</label>
                <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required>
            </div>
            <div class="form-group">
                <label>البريد الإلكتروني</label>
                <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
            </div>
            <div class="form-group">
                <label>رقم الهاتف</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">
            </div>
            <div class="form-group">
                <label>العنوان</label>
                <textarea name="address"><?= htmlspecialchars($user['address']) ?></textarea>
            </div>
            <button type="submit" name="update_profile" class="btn">حفظ التغييرات</button>
        </form>
    </div>

    <!-- قائمة الطلبات -->
    <div style="flex: 2; background: white; padding: 1.5rem; border-radius: 28px;">
        <h3>طلباتي السابقة</h3>
        <?php if ($orders->num_rows == 0): ?>
            <p>لا توجد طلبات حتى الآن.</p>
        <?php else: ?>
            <table style="width: 100%;">
                <thead>
                    <tr><th>رقم الطلب</th><th>التاريخ</th><th>الإجمالي</th><th>الحالة</th><th></th></tr>
                </thead>
                <tbody>
                <?php while ($order = $orders->fetch_assoc()): ?>
                    <tr>
                        <td><?= $order['order_id'] ?></td>
                        <td><?= $order['order_date'] ?></td>
                        <td><?= number_format($order['total_amount'], 2) ?> ج.م</td>
                        <td><?= $order['status'] ?></td>
                        <td><a href="order_details.php?id=<?= $order['order_id'] ?>" class="btn">تفاصيل</a></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<div style="margin-top: 2rem;">
    <a href="logout.php" class="btn" style="background: #ef4444;"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
</div>

<?php include 'includes/footer.php'; ?>
