<?php
include 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit;
}

$cart_id = (int)$_POST['cart_id'];
$quantity = max(1, (int)$_POST['quantity']);

$stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE cart_id = ? AND user_id = ?");
$stmt->bind_param("iii", $quantity, $cart_id, $_SESSION['user_id']);
$stmt->execute();

echo "updated";
