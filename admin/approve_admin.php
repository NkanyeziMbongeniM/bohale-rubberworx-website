<?php
include '../db_connect.php';
$id = $_GET['id'];

$sql = "UPDATE admins SET approved = 1 WHERE id = $id";
$conn->query($sql);

header("Location: manageusers.php");
?>
