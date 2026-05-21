<?php
include 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        header("Location: index.php");
        exit;
    } else {
        $error = "البريد الإلكتروني أو كلمة المرور غير صحيحة.";
    }
}
include 'includes/header.php';
?>

<div style="max-width: 500px; margin: auto; background: white; padding: 2rem; border-radius: 28px; box-shadow: 0 8px 20px rgba(0,0,0,0.05);">
    <h2><i class="fas fa-sign-in-alt"></i> تسجيل الدخول</h2>
    <form method="post">
        <div class="form-group">
            <input type="email" name="email" placeholder="البريد الإلكتروني" required>
        </div>
        <div class="form-group">
            <input type="password" name="password" placeholder="كلمة المرور" required>
        </div>
        <button type="submit" class="btn">دخول</button>
        <?php if (isset($error)): ?>
            <p style="color: red; margin-top: 1rem;"><?= $error ?></p>
        <?php endif; ?>
        <p style="margin-top: 1rem;">ليس لديك حساب؟ <a href="register.php">سجل الآن</a></p>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
