<?php
session_start();
include '../db_connect.php';

// Protect admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../Login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Delete user
    $stmt = $conn->prepare("DELETE FROM customers WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ManageUsers.php?msg=deleted");
        exit;
    } else {
        echo "Error deleting user: " . $conn->error;
    }
} else {
    header("Location: ManageUsers.php");
    exit;
}
?>
