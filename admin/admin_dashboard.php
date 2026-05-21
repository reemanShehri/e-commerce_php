<?php
// session_start();
include '../includes/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// جلب الإحصائيات
$totalProducts = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$totalOrders   = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$totalUsers    = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$unread        = $conn->query("SELECT COUNT(*) as c FROM contacts WHERE is_read=0")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - Admin | ShopWave</title>
    <!-- Font Awesome (رابط مطلق) -->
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
        /* شريط التنقل الخاص بالأدمن */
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
            max-width: 1300px;
            margin: 30px auto;
            padding: 0 20px;
        }
        h1 {
            font-size: 1.8rem;
            margin-bottom: 5px;
            color: #0f172a;
        }
        .subtitle {
            color: #475569;
            margin-bottom: 30px;
            border-right: 4px solid #3b82f6;
            padding-right: 12px;
        }
        /* بطاقات الإحصائيات */
        .dashboard-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: white;
            border-radius: 28px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
            flex: 1;
            min-width: 180px;
            transition: transform 0.2s, box-shadow 0.2s;
            border-bottom: 4px solid #3b82f6;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        .stat-card i {
            font-size: 45px;
            color: #3b82f6;
        }
        .stat-card h3 {
            font-size: 32px;
            margin: 12px 0;
            color: #0f172a;
        }
        .stat-card p {
            color: #475569;
            font-weight: 500;
        }
        /* أزرار الإدارة */
        .admin-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
        }
        .admin-buttons a {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            padding: 12px 24px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.2s;
        }
        .admin-buttons a:hover {
            background: #f59e0b;
            transform: translateY(-2px);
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
            .stat-card { min-width: 140px; }
        }
    </style>
</head>
<body>

<!-- شريط التنقل الخاص بالأدمن -->
<div class="admin-nav">
    <div class="logo"><i class="fas fa-store"></i> ShopWave – <span style="color:#f59e0b;">Admin</span></div>
    <div class="user-info">
        <a href="../index.php"><i class="fas fa-home"></i> الرئيسية</a>
        <a href="../cart.php"><i class="fas fa-shopping-cart"></i> السلة</a>
        <a href="../profile.php"><i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION['full_name']) ?></a>
        <a href="../logout.php" style="color:#f97316;"><i class="fas fa-sign-out-alt"></i> خروج</a>
    </div>
</div>

<div class="container">
    <h1><i class="fas fa-tachometer-alt"></i> لوحة التحكم</h1>
    <div class="subtitle">مرحباً <?= htmlspecialchars($_SESSION['full_name']) ?>، إليك ملخص النشاط</div>

    <div class="dashboard-stats">
        <div class="stat-card"><i class="fas fa-box-open"></i><h3><?= $totalProducts ?></h3><p>المنتجات</p></div>
        <div class="stat-card"><i class="fas fa-shopping-cart"></i><h3><?= $totalOrders ?></h3><p>الطلبات</p></div>
        <div class="stat-card"><i class="fas fa-users"></i><h3><?= $totalUsers ?></h3><p>المستخدمين</p></div>
        <div class="stat-card"><i class="fas fa-envelope"></i><h3><?= $unread ?></h3><p>رسائل غير مقروءة</p></div>
    </div>

    <div class="admin-buttons">
        <a href="admin_products.php"><i class="fas fa-boxes"></i> إدارة المنتجات</a>
        <a href="admin_orders.php"><i class="fas fa-truck"></i> إدارة الطلبات</a>
        <a href="admin_users.php"><i class="fas fa-user-cog"></i> إدارة المستخدمين</a>
        <a href="admin_messages.php"><i class="fas fa-envelope-open-text"></i> الرسائل</a>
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
