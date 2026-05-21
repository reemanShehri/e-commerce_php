<?php
include 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $error = "البريد الإلكتروني مسجل بالفعل.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, phone, address, role) VALUES (?,?,?,?,?,'customer')");
        $stmt->bind_param("sssss", $name, $email, $pass, $phone, $address);
        $stmt->execute();
        header("Location: login.php");
        exit;
    }
}
include 'includes/header.php';
?>

<div style="max-width: 600px; margin: auto; background: white; padding: 2rem; border-radius: 28px; box-shadow: 0 8px 20px rgba(0,0,0,0.05);">
    <h2><i class="fas fa-user-plus"></i> إنشاء حساب جديد</h2>
    <form method="post">
        <div class="form-group">
            <input type="text" name="full_name" placeholder="الاسم الكامل" required>
        </div>
        <div class="form-group">
            <input type="email" name="email" placeholder="البريد الإلكتروني" required>
        </div>
        <div class="form-group">
            <input type="password" name="password" placeholder="كلمة المرور" required>
        </div>
        <div class="form-group">
            <input type="text" name="phone" placeholder="رقم الهاتف">
        </div>
        <div class="form-group">
            <textarea name="address" placeholder="العنوان"></textarea>
        </div>
        <button type="submit" class="btn">تسجيل</button>
        <?php if (isset($error)): ?>
            <p style="color: red; margin-top: 1rem;"><?= $error ?></p>
        <?php endif; ?>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
