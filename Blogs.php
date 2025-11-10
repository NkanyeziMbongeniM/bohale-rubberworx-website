<?php
session_start();

// Check login status
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['username'] : '';
$userEmail = $isLoggedIn ? $_SESSION['email'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Behind the Scenes - Bohale Rubberworx</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <style>
    .fade-in {
      animation: fadeIn 1s ease forwards;
      opacity: 0;
    }
    @keyframes fadeIn {
      to { opacity: 1; }
    }
  </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-blue-100 min-h-screen text-gray-800">

<<!-- Header -->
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
        </nav>
    </div>
</header>


<script>
// Toggle settings panel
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

<!-- Main Content -->
<main class="max-w-6xl mx-auto px-6 py-12 space-y-12">

  <!-- Intro Text -->
  <section class="text-center max-w-3xl mx-auto">
    <h1 class="text-4xl font-extrabold text-blue-700 mb-4">Behind the Scenes at Bohale Rubberworx</h1>
    <p class="text-lg text-gray-600 leading-relaxed">
      Discover the passion, dedication, and craftsmanship that goes into every service we provide.
      We take pride in the measures we take to make you happy and ensure the highest quality.
    </p>
  </section>

  <!-- Image Gallery -->
  <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <img src="New folder (2)/blogs.jpg" alt="Behind the scenes 1" class="rounded-lg shadow-lg object-cover w-full h-64 fade-in" />
    <img src="New folder (2)/blogs2.jpg" alt="Behind the scenes 2" class="rounded-lg shadow-lg object-cover w-full h-64 fade-in" style="animation-delay: 0.2s" />
    <img src="New folder (2)/blogs3.jpg" alt="Behind the scenes 3" class="rounded-lg shadow-lg object-cover w-full h-64 fade-in" style="animation-delay: 0.4s" />
    <img src="New folder (2)/blogs4.jpg" alt="Behind the scenes 4" class="rounded-lg shadow-lg object-cover w-full h-64 fade-in" style="animation-delay: 0.6s" />
  </section>

  <!-- Process Section -->
  <section class="max-w-3xl mx-auto text-center space-y-6">
    <h2 class="text-3xl font-bold text-blue-700">The Process</h2>
    <p class="text-gray-600 text-lg leading-relaxed">
      Every step we take is carefully planned and executed to ensure your satisfaction. From the initial consultation to the final delivery, we maintain the highest standards.
    </p>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
      <img src="New folder (2)/blogs5.jpg" alt="Process step 1" class="rounded-lg shadow-lg object-cover w-full h-64 fade-in" />
      <img src="New folder (2)/blogs6.jpg" alt="Process step 2" class="rounded-lg shadow-lg object-cover w-full h-64 fade-in" style="animation-delay: 0.2s" />
    </div>
  </section>

</main>

<!-- Footer -->
<footer class="bg-white py-6 mt-12 shadow-inner text-center text-gray-600 text-sm">
  © 2025 Bohale Rubberworx. All rights reserved.
</footer>

</body>
</html>
