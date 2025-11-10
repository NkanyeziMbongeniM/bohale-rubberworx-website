<?php
session_start();

// Example: simulate login status
// In real app, these would come from login process
// $_SESSION['user_id'], $_SESSION['username'], $_SESSION['email']
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['username'] : '';
$userEmail = $isLoggedIn ? $_SESSION['email'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Bohale Rubberworx</title>
    <!-- DaisyUI + Tailwind CDN -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.10.2/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-100 via-white to-green-100">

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

                </div>
            </div>
        </nav>
    </div>
</header>

<!-- JavaScript for settings & cart -->
<script>
// Toggle panel
const settingsBtn = document.getElementById('settings-btn');
const settingsPanel = document.getElementById('settings-panel');
const closeBtn = document.getElementById('close-settings');

settingsBtn.addEventListener('click', () => {
    settingsPanel.classList.toggle('translate-x-full');
});
closeBtn.addEventListener('click', () => {
    settingsPanel.classList.add('translate-x-full');
});

// Update cart count from localStorage
document.addEventListener("DOMContentLoaded", function () {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    const cartCount = document.getElementById("cart-count");
    cartCount.innerText = cart.length;
    cartCount.classList.toggle("hidden", cart.length === 0);
});
</script>

<!-- About Section -->
<main class="max-w-5xl mx-auto px-4 py-16">
    <div class="text-center mb-12">
        <h1 class="text-5xl font-extrabold text-blue-800 mb-3 drop-shadow">Bohale Rubberworx</h1>
        <p class="text-lg text-gray-600">Committed to sustainable and safe playground surfaces.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
        <div class="card bg-white shadow-xl border-t-4 border-blue-400">
            <div class="card-body">
                <h2 class="card-title text-2xl text-blue-700 font-bold">Our Mission</h2>
                <p class="mt-3 text-gray-700">
                    At the beginning of 2010, Sam resigned from Master Rubber (Pty) to start a fully black-owned recycled rubber surfacing company – Bagale Rubberworx (Pty) Ltd. 
                    He has been involved in multiple multi-million rand landscaping projects in design, installation, and rubber surfacing.
                </p>
            </div>
        </div>
        <div class="card bg-white shadow-xl border-t-4 border-green-400">
            <div class="card-body">
                <h2 class="card-title text-2xl text-green-700 font-bold">Our Values</h2>
                <ul class="mt-3 text-gray-700 space-y-2 list-disc list-inside">
                    <li>Experience at Trees for Africa and international study trips.</li>
                    <li>Prior experience in copywriting and landscaping business development.</li>
                    <li>Customer-focused and sustainable solutions.</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="mt-12 card bg-white shadow-xl border-t-4 border-indigo-400">
        <div class="card-body">
            <h2 class="card-title text-2xl text-indigo-700 font-bold">What to Expect</h2>
            <p class="mt-3 text-gray-700">Bohale Rubberworx has worked on projects with:</p>
            <ul class="mt-2 text-gray-700 grid grid-cols-2 gap-x-8 gap-y-1 list-disc list-inside">
                <li>King David PS</li>
                <li>RSA Landscaping</li>
                <li>PC Udingo JV</li>
                <li>Idube Landscaping</li>
            </ul>
        </div>
    </div>

    <div class="mt-10 flex justify-center">
        <a href="Contact.php" class="btn btn-primary btn-lg px-8 py-3 text-xl font-bold shadow-lg hover:scale-105 transition transform duration-200">
            Contact Us
        </a>
    </div>
</main>

<!-- Footer Section -->
<footer class="bg-white/90 py-6 mt-16 shadow-inner text-center">
    <p class="text-gray-600">&copy; 2025 Bohale Rubberworx</p>
</footer>

</body>
</html>
