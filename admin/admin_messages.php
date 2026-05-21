<?php
// session_start();
include '../includes/config.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if (isset($_GET['read'])) {
    $id = (int)$_GET['read'];
    $conn->query("UPDATE contacts SET is_read = 1 WHERE message_id = $id");
    header("Location: admin_messages.php");
    exit;
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM contacts WHERE message_id = $id");
    header("Location: admin_messages.php");
    exit;
}

$messages = $conn->query("SELECT * FROM contacts ORDER BY is_read ASC, submitted_at DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رسائل الاتصال - Admin | ShopWave</title>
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
            max-width: 1300px;
            margin: 30px auto;
            padding: 0 20px;
        }
        h2 {
            font-size: 1.8rem;
            margin-bottom: 20px;
            color: #0f172a;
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
            vertical-align: middle;
        }
        .admin-table th {
            background: #f1f5f9;
            font-weight: 600;
        }
        .admin-table tr:hover {
            background: #f8fafc;
        }
        .unread-row {
            background: #fff0f0;
            font-weight: bold;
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
            margin: 2px;
        }
        .btn-sm:hover {
            background: #f59e0b;
            transform: translateY(-2px);
        }
        .btn-green {
            background: #10b981;
        }
        .btn-green:hover {
            background: #059669;
        }
        .btn-danger {
            background: #ef4444;
        }
        .btn-danger:hover {
            background: #dc2626;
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
    <h2><i class="fas fa-envelope-open-text"></i> رسائل الاتصال</h2>

    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr><th>الاسم</th><th>البريد</th><th>الموضوع</th><th>الرسالة</th><th>التاريخ</th><th>الحالة</th><th>إجراءات</th></tr>
            </thead>
            <tbody>
                <?php while ($msg = $messages->fetch_assoc()): ?>
                    <tr class="<?= $msg['is_read'] ? '' : 'unread-row' ?>">
                        <td><?= htmlspecialchars($msg['name']) ?></td>
                        <td><?= htmlspecialchars($msg['email']) ?></td>
                        <td><?= htmlspecialchars($msg['subject']) ?></td>
                        <td style="max-width: 250px; text-align: right;"><?= nl2br(htmlspecialchars(substr($msg['message'], 0, 80))) ?>...</td>
                        <td><?= $msg['submitted_at'] ?></td>
                        <td><?= $msg['is_read'] ? 'مقروءة' : 'غير مقروءة' ?></td>
                        <td>
                            <?php if (!$msg['is_read']): ?>
                                <a href="?read=<?= $msg['message_id'] ?>" class="btn-sm btn-green">قرأت</a>
                            <?php endif; ?>
                            <a href="?delete=<?= $msg['message_id'] ?>" class="btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذه الرسالة؟')">حذف</a>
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
        <i class="fas fa-copyright"></i> 2026 ShopWave – لوحة تحكم الأدمن | إدارة الرسائل
    </footer>
</div>

</body>
</html>
