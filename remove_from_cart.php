<?php
include 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit;
}

$cart_id = (int)$_POST['cart_id'];

$stmt = $conn->prepare("DELETE FROM cart_items WHERE cart_id = ? AND user_id = ?");
$stmt->bind_param("ii", $cart_id, $_SESSION['user_id']);
$stmt->execute();

echo "removed";
