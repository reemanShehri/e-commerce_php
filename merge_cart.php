<?php
include 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit;
}

$input = file_get_contents('php://input');
$guestCart = json_decode($input, true);

if (is_array($guestCart)) {
    $user_id = $_SESSION['user_id'];
    foreach ($guestCart as $item) {
        $product_id = (int)$item['product_id'];
        $quantity = (int)$item['quantity'];
        $stmt = $conn->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?,?,?) ON DUPLICATE KEY UPDATE quantity = quantity + ?");
        $stmt->bind_param("iiii", $user_id, $product_id, $quantity, $quantity);
        $stmt->execute();
    }
}

echo "merged";
