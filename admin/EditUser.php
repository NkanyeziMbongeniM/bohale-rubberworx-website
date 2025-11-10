<?php
session_start();
include '../db_connect.php';

// Protect admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../Login.php");
    exit;
}

// If user ID is missing, redirect
if (!isset($_GET['id'])) {
    header("Location: ManageUsers.php");
    exit;
}

$id = intval($_GET['id']);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE customers SET full_name=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $full_name, $email, $id);

    if ($stmt->execute()) {
        header("Location: ManageUsers.php?msg=updated");
        exit;
    } else {
        $error = "Error updating user: " . $conn->error;
    }
}

// Fetch existing user data
$stmt = $conn->prepare("SELECT * FROM customers WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    header("Location: ManageUsers.php?error=notfound");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit User</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

  <div class="max-w-md mx-auto bg-white p-6 mt-10 rounded shadow">
    <h1 class="text-2xl font-bold mb-4 text-blue-700">Edit User</h1>

    <?php if (!empty($error)): ?>
      <div class="bg-red-100 text-red-700 p-2 mb-3 rounded"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-4">
        <label class="block font-semibold mb-1">Full Name</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" class="w-full border p-2 rounded" required>
      </div>

      <div class="mb-4">
        <label class="block font-semibold mb-1">Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="w-full border p-2 rounded" required>
      </div>

      <div class="flex justify-between">
        <a href="ManageUsers.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</a>
        <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800">Update</button>
      </div>
    </form>
  </div>

</body>
</html>
