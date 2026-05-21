// دالة لإضافة منتج للسلة (لغير المسجلين)
function addToCartGuest(productId, quantity = 1) {
    let cart = JSON.parse(localStorage.getItem('guest_cart')) || [];
    const existing = cart.find(item => item.product_id == productId);
    if (existing) {
        existing.quantity += quantity;
    } else {
        cart.push({ product_id: productId, quantity });
    }
    localStorage.setItem('guest_cart', JSON.stringify(cart));
    alert('تمت الإضافة إلى السلة (سيتم دمجها بعد تسجيل الدخول)');
}

// عند تحميل الصفحة، إذا كان المستخدم مسجلاً ولديه سلة ضيف، ندمجها
document.addEventListener('DOMContentLoaded', () => {
    if (document.body.dataset.loggedin === 'true') {
        const guestCart = localStorage.getItem('guest_cart');
        if (guestCart) {
            fetch('merge_cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: guestCart
            }).then(() => {
                localStorage.removeItem('guest_cart');
                location.reload();
            });
        }
    }
});