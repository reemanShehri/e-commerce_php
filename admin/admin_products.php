<?php
// session_start();
include '../includes/config.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

function productImage($url) {
    return !empty($url) ? htmlspecialchars($url) : 'https://placehold.co/600x400/e2e8f0/1e293b?text=No+Image';
}

// إضافة / تعديل منتج
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, image_url, category_id) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssdiss", $_POST['name'], $_POST['description'], $_POST['price'], $_POST['stock'], $_POST['image_url'], $_POST['category_id']);
        $stmt->execute();
        $success = "✅ تم إضافة المنتج";
    } elseif (isset($_POST['edit'])) {
        $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, stock=?, image_url=?, category_id=? WHERE product_id=?");
        $stmt->bind_param("ssdissi", $_POST['name'], $_POST['description'], $_POST['price'], $_POST['stock'], $_POST['image_url'], $_POST['category_id'], $_POST['product_id']);
        $stmt->execute();
        $success = "✅ تم تحديث المنتج";
    }
}

// حذف منتج
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM products WHERE product_id = $id");
    header("Location: admin_products.php?msg=deleted");
    exit;
}

$editProduct = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $editProduct = $conn->query("SELECT * FROM products WHERE product_id = $id")->fetch_assoc();
}

$products = $conn->query("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id ORDER BY p.product_id DESC");
$categories = $conn->query("SELECT * FROM categories");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المنتجات - Admin | ShopWave</title>
    <!-- Font Awesome -->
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
        /* شريط التنقل (نفس المستخدم في dashboard) */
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
        /* النماذج */
        .admin-form {
            background: white;
            border-radius: 28px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            font-size: 14px;
            transition: 0.2s;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.2);
        }
        .btn {
            background: #3b82f6;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            display: inline-block;
            text-decoration: none;
            font-size: 14px;
        }
        .btn:hover {
            background: #f59e0b;
            transform: translateY(-2px);
        }
        .btn-sm {
            padding: 5px 12px;
            font-size: 13px;
            margin: 2px;
            border-radius: 20px;
        }
        .btn-danger {
            background: #ef4444;
        }
        .btn-danger:hover {
            background: #dc2626;
        }
        /* الجداول */
        .admin-table-container {
            overflow-x: auto;
            background: white;
            border-radius: 28px;
            padding: 0;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        }
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }
        .admin-table th, .admin-table td {
            padding: 12px;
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
        /* التنبيهات */
        .alert {
            padding: 12px 20px;
            border-radius: 16px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-right: 4px solid #10b981;
        }
        .alert-delete {
            background: #fee2e2;
            color: #991b1b;
            border-right: 4px solid #ef4444;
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
    <h2><i class="fas fa-boxes"></i> إدارة المنتجات</h2>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="alert alert-delete">🗑️ تم حذف المنتج بنجاح</div>
    <?php endif; ?>

    <!-- نموذج إضافة / تعديل -->
    <div class="admin-form">
        <h3><?= $editProduct ? '✏️ تعديل منتج' : '➕ إضافة منتج جديد' ?></h3>
        <form method="post">
            <?php if ($editProduct): ?>
                <input type="hidden" name="edit" value="1">
                <input type="hidden" name="product_id" value="<?= $editProduct['product_id'] ?>">
            <?php else: ?>
                <input type="hidden" name="add" value="1">
            <?php endif; ?>
            <div class="form-group">
                <input type="text" name="name" placeholder="اسم المنتج" required value="<?= htmlspecialchars($editProduct['name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <textarea name="description" placeholder="وصف المنتج" rows="3"><?= htmlspecialchars($editProduct['description'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <input type="number" step="0.01" name="price" placeholder="السعر" required value="<?= $editProduct['price'] ?? '' ?>">
            </div>
            <div class="form-group">
                <input type="number" name="stock" placeholder="المخزون" required value="<?= $editProduct['stock'] ?? '' ?>">
            </div>
            <div class="form-group">
                <input type="text" name="image_url" placeholder="رابط الصورة" value="<?= htmlspecialchars($editProduct['image_url'] ?? '') ?>">
            </div>
            <div class="form-group">
                <select name="category_id">
                    <option value="">بدون فئة</option>
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                        <option value="<?= $cat['category_id'] ?>" <?= ($editProduct && $editProduct['category_id'] == $cat['category_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="btn"><?= $editProduct ? 'تحديث المنتج' : 'إضافة المنتج' ?></button>
            <?php if ($editProduct): ?>
                <a href="admin_products.php" class="btn" style="background:#94a3b8;">إلغاء</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- جدول المنتجات -->
    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr><th>ID</th><th>الصورة</th><th>الاسم</th><th>السعر</th><th>المخزون</th><th>الفئة</th><th>الإجراءات</th></tr>
            </thead>
            <tbody>
                <?php while ($row = $products->fetch_assoc()):
                    $img = productImage($row['image_url']);
                ?>
                <tr>
                    <td><?= $row['product_id'] ?></td>
                    <td><img src="<?= $img ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;"></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= number_format($row['price'], 2) ?> ج.م</td>
                    <td><?= $row['stock'] ?></td>
                    <td><?= htmlspecialchars($row['cat_name'] ?? '-') ?></td>
                    <td>
                        <a href="?edit=<?= $row['product_id'] ?>" class="btn btn-sm">تعديل</a>
                        <a href="?delete=<?= $row['product_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">حذف</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<footer>
    <i class="fas fa-copyright"></i> 2026 ShopWave – لوحة تحكم الأدمن | إدارة المنتجات
</footer>

</body>
</html>
