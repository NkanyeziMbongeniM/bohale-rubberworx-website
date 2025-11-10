<?php
session_start();
include '../db_connect.php';

// Only allow admins
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../Login.html");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['product_name']);
    $price = trim($_POST['price']);
    $image_url = trim($_POST['image_url']);

    if ($name && $price) {
        $stmt = $conn->prepare("INSERT INTO products (product_name, price, image_url) VALUES (?, ?, ?)");
        $stmt->bind_param("sds", $name, $price, $image_url);
        $stmt->execute();
        $stmt->close();
        header("Location: ManageProducts.php");
        exit;
    } else {
        $error = "Name and Price are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">
    <div class="max-w-lg mx-auto p-6 bg-white mt-10 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Add New Product</h1>
        <?php if(isset($error)) echo "<p class='text-red-500 mb-2'>$error</p>"; ?>
        <form method="POST">
            <label class="block mb-2">Product Name</label>
            <input type="text" name="product_name" class="w-full border p-2 mb-4 rounded" required>

            <label class="block mb-2">Price</label>
            <input type="number" step="0.01" name="price" class="w-full border p-2 mb-4 rounded" required>

            <label class="block mb-2">Image URL</label>
            <input type="text" name="image_url" class="w-full border p-2 mb-4 rounded">

            <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800">Add Product</button>
        </form>
        <a href="ManageProducts.php" class="inline-block mt-4 text-blue-500">Back to Products</a>
    </div>
</body>
</html>
