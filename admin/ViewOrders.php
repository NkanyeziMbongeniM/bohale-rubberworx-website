<?php
session_start();
include '../db_connect.php'; // adjust path if needed

// Only allow admins
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../Login.php");
    exit;
}

// Fetch orders along with customer info and total
$sql = "SELECT o.id, o.customer_id, o.service_name, o.total_amount, o.status, o.order_date, c.full_name AS customer_name
        FROM orders o
        JOIN customers c ON o.customer_id = c.id
        ORDER BY o.order_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>View Orders</title>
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
        <h1 class="text-3xl font-bold mb-6">View Orders</h1>

        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if($result->num_rows > 0): ?>
                        <?php while($order = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap"><?= $order['id'] ?></td>
                                <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($order['customer_name']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($order['service_name']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">R<?= number_format($order['total_amount'], 2) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap"><?= ucfirst($order['status']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap"><?= $order['order_date'] ?></td>
                                <td class="px-6 py-4 whitespace-nowrap space-x-2">
                                    <?php if($order['status'] === 'pending'): ?>
                                        <a href="ApproveOrder.php?id=<?= $order['id'] ?>" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 transition">Approve</a>
                                        <a href="CancelOrder.php?id=<?= $order['id'] ?>" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition" onclick="return confirm('Are you sure you want to cancel this order?');">Cancel</a>
                                    <?php else: ?>
                                        <span class="text-gray-500">N/A</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">No orders found.</td>
                        </tr>
                    <?php endif; ?>
                    <?php $conn->close(); ?>
                </tbody>
            </table>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white py-6 mt-8 shadow-inner text-center">
        <p class="text-gray-600">2025 Bohale Rubberworx Admin Panel</p>
    </footer>

</body>
</html>
