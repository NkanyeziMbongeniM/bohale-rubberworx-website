<?php
session_start();
include '../db_connect.php'; // adjust path if needed

// Only allow admins
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../Login.html");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: ViewOrders.php");
    exit;
}

$order_id = (int)$_GET['id'];

// Update status to 'cancelled'
$stmt = $conn->prepare("UPDATE orders SET status='cancelled' WHERE id=?");
$stmt->bind_param('i', $order_id);
$stmt->execute();
$stmt->close();

header("Location: ViewOrders.php");
exit;
