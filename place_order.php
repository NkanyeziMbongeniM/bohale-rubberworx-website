<?php
session_start();
include '../db_connect.php'; // adjust path if needed

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit;
}

// Get POSTed cart data
$data = json_decode(file_get_contents('php://input'), true);
if (!$data || !isset($data['cart']) || !is_array($data['cart'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid cart data']);
    exit;
}

$cart = $data['cart'];
$totalAmount = 0;

// Calculate total
foreach ($cart as $item) {
    $price = isset($item['totalPrice']) ? floatval($item['totalPrice']) : 0;
    $totalAmount += $price;
}

// Insert order into orders table
$customerId = $_SESSION['user_id'];
$status = 'pending';
$orderDate = date('Y-m-d H:i:s');

$stmt = $conn->prepare("INSERT INTO orders (customer_id, total_amount, status, order_date) VALUES (?, ?, ?, ?)");
$stmt->bind_param("idss", $customerId, $totalAmount, $status, $orderDate);

if ($stmt->execute()) {
    $orderId = $stmt->insert_id;

   

    echo json_encode(['status' => 'success', 'message' => 'Order placed successfully', 'order_id' => $orderId]);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Failed to place order']);
}

$stmt->close();
$conn->close();
?>
