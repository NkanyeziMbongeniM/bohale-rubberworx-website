<?php
session_start();

// Protect page: only allow admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../Login.php");
    exit;
}

// Optionally, grab username
$username = $_SESSION['username'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">

  <!-- Header -->
  <header class="bg-white shadow">
    <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
      <span class="font-bold text-blue-700 text-2xl tracking-wide">Admin Dashboard</span>
      <a href="../Logout.php" class="text-white bg-blue-700 hover:bg-blue-800 px-4 py-2 rounded-lg transition">Logout</a>
    </div>
  </header>

  <!-- Main Content -->
  <main class="max-w-6xl mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      
      <a href="ManageProducts.php" class="bg-white rounded-lg shadow p-6 text-center hover:bg-blue-50 transition">
        <h2 class="text-xl font-semibold mb-2">Manage Products</h2>
      </a>

      <a href="ManageUsers.php" class="bg-white rounded-lg shadow p-6 text-center hover:bg-blue-50 transition">
        <h2 class="text-xl font-semibold mb-2">Manage Users</h2>
      </a>

      <a href="ViewOrders.php" class="bg-white rounded-lg shadow p-6 text-center hover:bg-blue-50 transition">
        <h2 class="text-xl font-semibold mb-2">View Orders</h2>
      </a>

    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-white py-6 mt-8 shadow-inner text-center">
    <p class="text-gray-600">2025 Bohale Rubberworx Admin Panel</p>
  </footer>

</body>
</html>
