<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopWave – متجرك العصري</title>
    <!-- Font Awesome 6 (Free) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Custom CSS -->

    <!-- <link rel="stylesheet" href="assets/css/style.css?ver=<?= filemtime('assets/css/style.css') ?>"> -->

<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 576 512'%3E%3Cpath fill='%233b82f6' d='M547.6 103.8L490.8 35.7C483.9 27.3 473.7 22 462.7 22H113.3c-11 0-21.2 5.3-28.1 13.7L28.4 103.8C10.4 124.9 0 152.2 0 181v11c0 24.8 20.1 45 45 45h18c24.9 0 45-20.2 45-45v-11c0-24.8 20.1-45 45-45h18c24.9 0 45 20.2 45 45v11c0 24.8 20.1 45 45 45h18c24.9 0 45-20.2 45-45v-11c0-24.8 20.1-45 45-45h18c24.9 0 45 20.2 45 45v11c0 24.8 20.1 45 45 45h18c24.9 0 45-20.2 45-45v-11c0-28.8-10.4-56.1-28.4-77.2zM96 416V256h96v160h-96zm192 0V256h96v160h-96zm192 0V256h96v160h-96zM0 480c0 17.7 14.3 32 32 32h512c17.7 0 32-14.3 32-32v-32H0v32z'/%3E%3C/svg%3E">    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header>
    <nav>
        <div class="logo"><i class="fas fa-store"></i> ShopWave</div>
        <ul class="nav-links">
            <li><a href="index.php"><i class="fas fa-home"></i> الرئيسية</a></li>
            <li><a href="products.php"><i class="fas fa-box-open"></i> المنتجات</a></li>
            <li><a href="cart.php"><i class="fas fa-shopping-cart"></i> السلة</a></li>
            <li><a href="contact.php"><i class="fas fa-envelope"></i> اتصل بنا</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="profile.php"><i class="fas fa-user-circle"></i> <?= htmlspecialchars($_SESSION['full_name']) ?></a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> خروج</a></li>
                <?php if($_SESSION['role'] == 'admin'): ?>
                    <li><a href="admin/admin_dashboard.php" style="color:#f59e0b;"><i class="fas fa-tachometer-alt"></i> لوحة التحكم</a></li>
                <?php endif; ?>
            <?php else: ?>
                <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> دخول</a></li>
                <li><a href="register.php"><i class="fas fa-user-plus"></i> تسجيل</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
<main>

