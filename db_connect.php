<?php
$servername = "localhost";
$username = "root";
$password = ""; // leave blank for XAMPP
$dbname = "bohale_store";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
// echo "✅ Connected successfully";
?>
