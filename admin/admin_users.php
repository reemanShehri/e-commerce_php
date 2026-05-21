<?php
// session_start();
include '../includes/config.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_role'])) {
    $stmt = $conn->prepare("UPDATE users SET role = ? WHERE user_id = ?");
    $stmt->bind_param("si", $_POST['role'], $_POST['user_id']);
    $stmt->execute();
    $message = "✅ تم تحديث دور المستخدم";
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $check = $conn->query("SELECT COUNT(*) as c FROM orders WHERE user_id = $id")->fetch_assoc()['c'];
    if ($check == 0) {
        $conn->query("DELETE FROM users WHERE user_id = $id");
        $message = "🗑️ تم حذف المستخدم";
    } else {
        $message = "⚠️ لا يمكن حذف المستخدم لأنه لديه طلبات";
    }
}
$users = $conn->query("SELECT user_id, full_name, email, role FROM users ORDER BY user_id");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المستخدمين - Admin | ShopWave</title>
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
        /* شريط التنقل */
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
        h2 {
            font-size: 1.8rem;
            margin-bottom: 20px;
            color: #0f172a;
        }
        .alert {
            padding: 12px 20px;
            border-radius: 16px;
            margin-bottom: 20px;
            font-weight: 500;
            background: #dbeafe;
            color: #1e40af;
            border-right: 4px solid #3b82f6;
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
        /* الأزرار والنماذج */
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
        .btn-danger {
            background: #ef4444;
        }
        .btn-danger:hover {
            background: #dc2626;
        }
        select {
            padding: 5px 10px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background: white;
            margin-left: 5px;
        }
        form {
            display: flex;
            gap: 5px;
            justify-content: center;
            align-items: center;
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
            .btn-sm { font-size: 11px; padding: 3px 8px; }
        }
    </style>
</head>
<body>

<!-- شريط التنقل -->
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
    <h2><i class="fas fa-user-cog"></i> إدارة المستخدمين</h2>
    <?php if ($message): ?>
        <div class="alert"><?= $message ?></div>
    <?php endif; ?>

    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr><th>ID</th><th>الاسم</th><th>البريد</th><th>الدور</th><th>تغيير الدور</th><th>حذف</th></tr>
            </thead>
            <tbody>
                <?php while ($user = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?= $user['user_id'] ?></td>
                        <td><?= htmlspecialchars($user['full_name']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= $user['role'] ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
                                <select name="role">
                                    <option value="customer" <?= $user['role'] == 'customer' ? 'selected' : '' ?>>customer</option>
                                    <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>admin</option>
                                </select>
                                <button type="submit" name="change_role" class="btn-sm">تحديث</button>
                            </form>
                         </td>
                        <td>
                            <?php if ($user['user_id'] != $_SESSION['user_id']): ?>
                                <a href="?delete=<?= $user['user_id'] ?>" class="btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')">حذف</a>
                            <?php else: ?>
                                <span style="color:#94a3b8;">نفسك</span>
                            <?php endif; ?>
                         </td>
                    </tr>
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
        <i class="fas fa-copyright"></i> 2025 ShopWave – لوحة تحكم الأدمن | إدارة الرسائل
    </footer>
</div>
</body>
</html>
