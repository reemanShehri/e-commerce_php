<?php include 'includes/config.php'; include 'includes/header.php'; ?>

<h2><i class="fas fa-headset"></i> اتصل بنا</h2>

<div style="display: flex; gap: 2rem; flex-wrap: wrap;">
    <form method="post" action="contact_process.php" style="flex: 1; background: white; padding: 2rem; border-radius: 28px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
        <div class="form-group">
            <input type="text" name="name" placeholder="الاسم الكامل" required>
        </div>
        <div class="form-group">
            <input type="email" name="email" placeholder="البريد الإلكتروني" required>
        </div>
        <div class="form-group">
            <select name="subject">
                <option>استفسار</option>
                <option>شكوى</option>
                <option>اقتراح</option>
            </select>
        </div>
        <div class="form-group">
            <textarea name="message" placeholder="رسالتك" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn"><i class="fas fa-paper-plane"></i> إرسال</button>
        <?php if (isset($_GET['success'])): ?>
            <p style="color: green; margin-top: 1rem;">تم إرسال رسالتك بنجاح</p>
        <?php endif; ?>
    </form>

    <div style="flex: 1; background: white; padding: 2rem; border-radius: 28px;">
        <h3>معلومات التواصل</h3>
        <p><i class="fas fa-map-marker-alt"></i> فلسطين_غزة</p>
        <p><i class="fas fa-phone-alt"></i> +966 5 1234 5678</p>
        <p><i class="fas fa-envelope"></i> support@shopwave.com</p>
        <p><i class="fas fa-clock"></i> الأحد – الخميس 9ص – 6م</p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
