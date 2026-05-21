<?php
// session_start();
include '../includes/config.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    $stmt->bind_param("si", $_POST['status'], $_POST['order_id']);
    $stmt->execute();
    $success = "✅ تم تحديث حالة الطلب";
}

$orders = $conn->query("SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.user_id ORDER BY o.order_date DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الطلبات - Admin | ShopWave</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: #f1f5f9;
            direction: rtl;
        }
        /* شريط التنقل (متطابق مع باقي صفحات الأدمن) */
        .admin-nav {
            background: #0f172a;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        .admin-nav .logo {
            font-size: 1.6rem;
            font-weight: bold;
        }
        .admin-nav .logo i {
            color: #f59e0b;
        }
        .admin-nav a {
            color: white;
            text-decoration: none;
            margin: 0 8px;
            transition: 0.2s;
        }
        .admin-nav a:hover {
            color: #f59e0b;
        }
        .admin-nav .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        /* الحاوية الرئيسية */
        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }
        h2 {
            font-size: 1.8rem;
            margin-bottom: 20px;
            color: #0f172a;
        }
        /* التنبيه */
        .alert {
            padding: 12px 20px;
            border-radius: 16px;
            margin-bottom: 20px;
            font-weight: 500;
            background: #d1fae5;
            color: #065f46;
            border-right: 4px solid #10b981;
        }
        /* الجدول */
        .admin-table-container {
            overflow-x: auto;
            background: white;
            border-radius: 28px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        }
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }
        .admin-table th, .admin-table td {
            padding: 14px 12px;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
        }
        .admin-table th {
            background: #f1f5f9;
            font-weight: 600;
        }
        .admin-table tr:hover {
            background: #f8fafc;
        }
        /* الأزرار */
        .btn-sm {
            padding: 5px 12px;
            font-size: 13px;
            border-radius: 20px;
            background: #3b82f6;
            color: white;
            border: none;
            cursor: pointer;
            transition: 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-sm:hover {
            background: #f59e0b;
            transform: translateY(-2px);
        }
        select {
            padding: 5px 10px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background: white;
            margin-left: 5px;
        }
        footer {
            text-align: center;
            margin-top: 50px;
            padding: 20px;
            background: #0f172a;
            color: #94a3b8;
            font-size: 14px;
        }
        @media (max-width: 768px) {
            .admin-nav { flex-direction: column; text-align: center; }
            .admin-table th, .admin-table td { padding: 8px; font-size: 12px; }
            select { font-size: 11px; }
        }
    </style>
</head>
<body>

<!-- شريط التنقل (نفس باقي صفحات الأدمن) -->
<div class="admin-nav">
    <div class="logo"><i class="fas fa-store"></i> ShopWave – <span style="color:#f59e0b;">Admin</span></div>
    <div class="user-info">
        <a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> الرئيسية</a>
        <a href="../index.php"><i class="fas fa-home"></i> المتجر</a>
        <a href="../profile.php"><i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION['full_name']) ?></a>
        <a href="../logout.php" style="color:#f97316;"><i class="fas fa-sign-out-alt"></i> خروج</a>
    </div>
</div>

<div class="container">
    <h2><i class="fas fa-truck"></i> إدارة الطلبات</h2>
    <?php if (isset($success)): ?>
        <div class="alert"><?= $success ?></div>
    <?php endif; ?>

    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr><th>رقم الطلب</th><th>العميل</th><th>التاريخ</th><th>الإجمالي</th><th>الحالة</th><th>تغيير الحالة</th><th>التفاصيل</th></tr>
            </thead>
            <tbody>
                <?php while ($order = $orders->fetch_assoc()): ?>
                    <form method="post">
                        <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                        <tr>
                            <td><?= $order['order_id'] ?></td>
                            <td><?= htmlspecialchars($order['full_name']) ?></td>
                            <td><?= $order['order_date'] ?></td>
                            <td><?= number_format($order['total_amount'], 2) ?> ج.م</td>
                            <td><?= $order['status'] ?></td>
                            <td>
                                <select name="status">
                                    <?php foreach (['pending', 'paid', 'shipped', 'delivered', 'cancelled'] as $s): ?>
                                        <option value="<?= $s ?>" <?= $order['status'] == $s ? 'selected' : '' ?>><?= $s ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" name="update_status" class="btn-sm">تحديث</button>
                            </td>
                            <td><a href="../order_details.php?id=<?= $order['order_id'] ?>" target="_blank" class="btn-sm">عرض</a></td>
                        </tr>
                    </form>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ضع هذا الكود في بداية الصفحة، مثلاً داخل body -->
<div style="display: flex; flex-direction: column; min-height: 100vh;">
    <!-- كل محتوى الصفحة (الهيدر، المحتوى) يوضع هنا -->
    <div style="flex: 1;">
        <!-- محتوى الصفحة الرئيسي -->
    </div>
    <!-- الفوتر يبقى بالأسفل -->
    <footer style="background: #0f172a; color: #94a3b8; text-align: center; padding: 20px; font-size: 14px;">
        <i class="fas fa-copyright"></i> 2026 ShopWave – لوحة تحكم الأدمن | إدارة الرسائل
    </footer>
</div>

</body>
</html>
