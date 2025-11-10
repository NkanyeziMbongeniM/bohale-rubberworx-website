<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['username'] : '';
$userEmail = $isLoggedIn ? $_SESSION['email'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Bohale Rubberworx</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css">
</head>
<body class="bg-gray-100">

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

<!-- Contact Section -->
<div class="max-w-6xl mx-auto px-4 py-16">
    <h1 class="text-4xl font-bold text-gray-800 text-center">Contact Us</h1>
    <p class="mt-4 text-gray-600 text-center">We would love to hear from you!</p>

    <div class="mt-8 bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-semibold text-gray-800">Contact Information</h2>
        <p class="mt-4 text-gray-600">Address: 2 Birmingham Road, Lombardy West, 2090</p>
        <p class="mt-2 text-gray-600">Phone: <a href="tel:0815445045" class="text-blue-500">0815445045</a></p>
        <p class="mt-2 text-gray-600">Email: <a href="mailto:rubberworxza@gmail.com" class="text-blue-500">rubberworxza@gmail.com</a></p>
    </div>
</div>

<!-- Footer Section -->
<footer class="bg-white py-4">
    <div class="max-w-6xl mx-auto text-center">
        <p class="text-gray-600">© Bohale Rubberworx. All rights reserved.</p>
    </div>
</footer>

<!-- Scripts -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    // Settings panel toggle
    const settingsBtn = document.getElementById('settings-btn');
    const settingsPanel = document.getElementById('settings-panel');
    const closeBtn = document.getElementById('close-settings');

    settingsBtn.addEventListener('click', () => {
        settingsPanel.classList.toggle('translate-x-full');
    });

    closeBtn.addEventListener('click', () => {
        settingsPanel.classList.add('translate-x-full');
    });

    // Phone number copy to clipboard
    const phoneNumber = document.querySelector("a[href^='tel']");
    if (phoneNumber) {
        phoneNumber.addEventListener("click", function (event) {
            event.preventDefault();
            const tempInput = document.createElement("input");
            document.body.appendChild(tempInput);
            tempInput.value = phoneNumber.innerText;
            tempInput.select();
            document.execCommand("copy");
            document.body.removeChild(tempInput);
            alert("Phone number copied: " + phoneNumber.innerText);
        });
    }

    // Mobile nav toggle
    const navToggle = document.createElement("button");
    navToggle.innerText = "☰";
    navToggle.className = "md:hidden text-gray-500 text-2xl";
    document.querySelector("header div").appendChild(navToggle);

    navToggle.addEventListener("click", function () {
        const navMenu = document.querySelector("nav");
        navMenu.classList.toggle("hidden");
    });
});
</script>

</body>
</html>
