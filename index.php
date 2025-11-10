<?php
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['username'] : '';
$userEmail = $isLoggedIn ? $_SESSION['email'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bohale Rubberworx</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css">
</head>
<body class="bg-gray-100 font-sans">

<!-- Header -->
<header class="bg-white shadow">
    <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
        <a href="index.php" class="flex items-center">
            <span class="font-bold text-blue-700 text-2xl tracking-wide">Bohale Rubberworx</span>
        </a>
        <nav class="hidden md:flex items-center space-x-6">
            <a class="text-gray-700 hover:text-blue-600" href="index.php">Home</a>
            <a class="text-gray-700 hover:text-blue-600 transition" href="Service.php">Service</a>
            <a class="text-gray-600 hover:text-blue-600 transition" href="About Us.php">About Us</a>
            <a class="text-gray-600 hover:text-blue-600 transition" href="Contact.php">Contact</a>
            <a class="text-gray-700 hover:text-blue-600" href="Blogs.php">Blogs</a>
            <a href="Cart.php" class="relative text-gray-600 hover:text-blue-600 transition">
                🛒 Cart <span id="cart-count" class="ml-1 bg-red-500 text-white px-2 rounded-full text-xs hidden">0</span>
            </a>

            <!-- settings panel -->
            <!-- settings panel -->
<div class="relative">
    <button id="settings-btn" class="ml-4 text-gray-600 hover:text-blue-600 transition text-2xl">⋮</button>
    <div id="settings-panel" class="fixed right-0 top-0 h-full w-64 bg-white shadow-lg transform translate-x-full transition-transform duration-300 z-50">
        <div class="p-4 flex justify-between items-center border-b">
            <h2 class="font-bold text-lg">Settings</h2>
            <button id="close-settings" class="text-gray-500 hover:text-gray-700 text-xl">&times;</button>
        </div>
        <div id="settings-content" class="p-4">
            <!-- Not logged in -->
            <div id="not-logged-in" class="<?= $isLoggedIn ? 'hidden' : 'flex' ?> flex-col items-center space-y-4">
                <div class="w-16 h-16 bg-gray-300 rounded-full"></div>
                <a href="Login.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Login</a>
            </div>
            <!-- Logged in -->
            <div id="logged-in" class="<?= $isLoggedIn ? 'flex' : 'hidden' ?> flex-col items-center space-y-2">
                <div class="w-16 h-16 bg-gray-300 rounded-full"></div>
                <div class="text-center">
                    <p id="user-name" class="font-semibold"><?= htmlspecialchars($userName) ?></p>
                    <p id="user-email" class="text-gray-600 text-sm"><?= htmlspecialchars($userEmail) ?></p>
                </div>
                <form method="POST" action="logout.php">
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>

        </nav>
    </div>
</header>

<!-- JavaScript for settings & cart -->
<script>
const settingsBtn = document.getElementById('settings-btn');
const settingsPanel = document.getElementById('settings-panel');
const closeBtn = document.getElementById('close-settings');
settingsBtn.addEventListener('click', () => { settingsPanel.classList.toggle('translate-x-full'); });
closeBtn.addEventListener('click', () => { settingsPanel.classList.add('translate-x-full'); });

// Update cart count from localStorage
document.addEventListener("DOMContentLoaded", function () {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    const cartCount = document.getElementById("cart-count");
    cartCount.innerText = cart.length;
    cartCount.classList.toggle("hidden", cart.length === 0);
});
</script>

<!-- Hero Section -->
<section class="bg-blue-50 py-12">
    <div class="max-w-6xl mx-auto px-4 flex flex-col md:flex-row items-center gap-8">
        <div class="flex-1">
            <h1 class="text-4xl font-extrabold text-blue-800 mb-4">Safe, Sustainable Playground Surfaces</h1>
            <p class="text-lg text-gray-700 mb-6">
                Bohale Rubberworx specializes in high-quality, eco-friendly playground safety surfaces using the trusted wet pour rubber crumb system. We ensure international safety standards and long-lasting durability for every project.
            </p>
            <a href="Service.php" class="inline-block bg-gray-600 text-white px-6 py-3 rounded-lg shadow hover:bg-gray-700 transition">Our Services</a>
        </div>
        <img src="New folder (2)/playground.jpg" alt="Playground Safety Surface" class="rounded-lg shadow-lg w-full max-w-md">
    </div>
</section>

<!-- Services Section -->
<section class="max-w-6xl mx-auto px-4 py-12">
    <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Our Services</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white rounded-lg shadow-lg p-6 flex flex-col items-center">
            <img src="New folder (2)/plastic.jpg" alt="Rubber Surface" class="mb-4 rounded-lg w-full h-48 object-cover">
            <h3 class="text-xl font-semibold text-blue-700 mb-2">Wet Pour Rubber Crumb System</h3>
            <ul class="text-gray-700 list-disc list-inside mb-4">
                <li>100% Recycled vehicle tyres</li>
                <li>20mm thickness to prevent fall impact</li>
                <li>Non-slip & odourless surface</li>
                <li>Reduces maintenance time & expense</li>
                <li>Long-lasting & eco-friendly</li>
            </ul>
        </div>
        <div class="bg-white rounded-lg shadow-lg p-6 flex flex-col items-center">
            <img src="New folder (2)/work1.jpg" alt="School Playground" class="mb-4 rounded-lg w-full h-48 object-cover">
            <h3 class="text-xl font-semibold text-blue-700 mb-2">Environments We Serve</h3>
            <ul class="text-gray-700 list-disc list-inside mb-4">
                <li>Schools</li>
                <li>Parks</li>
                <li>Households</li>
                <li>Community Spaces</li>
            </ul>
        </div>
        <div class="bg-white rounded-lg shadow-lg p-6 flex flex-col items-center">
            <img src="New folder (2)/work2.jpg" alt="Our Work" class="mb-4 rounded-lg w-full h-48 object-cover">
            <h3 class="text-xl font-semibold text-blue-700 mb-2">Why Choose Us?</h3>
            <ul class="text-gray-700 list-disc list-inside mb-4">
                <li>Internationally recognized safety standards</li>
                <li>Expert installation team</li>
                <li>Customer-focused service</li>
                <li>Proven track record</li>
            </ul>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-white py-6 mt-8 shadow-inner">
    <div class="max-w-6xl mx-auto text-center">
        <p class="text-gray-600">2025 Bohale Rubberworx</p>
    </div>
</footer>

</body>
</html>
