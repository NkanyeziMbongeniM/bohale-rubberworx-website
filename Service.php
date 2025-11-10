<?php
session_start();
include 'db_connect.php';
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['username'] : '';
$userEmail = $isLoggedIn ? $_SESSION['email'] : '';

// Fetch products from DB (replace with actual table)
$products = [];
$result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
if ($result) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Handle adding to cart in JS, no login required here
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Services - Bohale Rubberworx</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css"/>
</head>
<body class="bg-blue-50">

<!-- Header -->
<header class="bg-white shadow">
<div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
    <a href="index.php" class="font-bold text-blue-700 text-2xl">Bohale Rubberworx</a>
    <nav class="flex space-x-6 items-center">
        <a href="index.php" class="text-gray-700 hover:text-blue-600">Home</a>
        <a href="Services.php" class="text-gray-700 hover:text-blue-600">Services</a>
        <a href="Aboutus.php" class="text-gray-700 hover:text-blue-600">About Us</a>
        <a href="Contact.php" class="text-gray-700 hover:text-blue-600">Contact</a>
        <a href="Cart.php" class="text-gray-700 hover:text-blue-600 relative">
            🛒 Cart <span id="cart-count" class="ml-1 bg-red-500 text-white px-2 rounded-full text-xs hidden">0</span>
        </a>

        <!-- Settings Panel -->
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

<!-- Products -->
<div class="max-w-6xl mx-auto px-4 py-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
<?php foreach($products as $p): ?>
<div class="bg-white p-5 rounded-xl shadow relative product-card">
    <?php if($p['badge'] ?? false): ?>
        <span class="badge"><?= $p['badge'] ?></span>
    <?php endif; ?>
    <img src="<?= $p['image_url'] ?>" alt="<?= $p['product_name'] ?>" class="w-full h-48 object-cover rounded mb-4">
    <h2 class="text-xl font-semibold text-blue-700"><?= htmlspecialchars($p['product_name']) ?></h2>
    <p class="text-gray-500 mb-2">R<?= number_format($p['price'], 2) ?></p>
    <input type="number" min="1" value="1" class="w-full border rounded p-2 mb-2 sqm-input" data-price="<?= $p['price'] ?>">
    <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 add-to-cart-btn" data-name="<?= htmlspecialchars($p['product_name']) ?>" data-image="<?= $p['image_url'] ?>" data-price="<?= $p['price'] ?>">Add to Cart</button>
</div>
<?php endforeach; ?>
</div>

<!-- Footer -->
<footer class="bg-white py-4 mt-8 text-center">© 2025 Bohale Rubberworx</footer>

<!-- JS -->
<script>
document.addEventListener("DOMContentLoaded", function(){
    const cartCount = document.getElementById("cart-count");
    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    function updateCartCount() {
        cartCount.textContent = cart.length;
        cartCount.classList.toggle("hidden", cart.length === 0);
    }

    document.querySelectorAll(".add-to-cart-btn").forEach(btn => {
        btn.addEventListener("click", () => {
            const name = btn.dataset.name;
            const image = btn.dataset.image;
            const price = parseFloat(btn.dataset.price);
            const quantity = parseInt(btn.previousElementSibling.value) || 1;

            cart.push({name, image, pricePerSqm: price, squareMeters: quantity, totalPrice: price*quantity});
            localStorage.setItem("cart", JSON.stringify(cart));
            updateCartCount();
            alert(`${name} added to cart!`);
        });
    });

    updateCartCount();

    // Settings panel toggle
    const settingsBtn = document.getElementById('settings-btn');
    const settingsPanel = document.getElementById('settings-panel');
    const closeBtn = document.getElementById('close-settings');
    settingsBtn.addEventListener('click', ()=> settingsPanel.classList.toggle('translate-x-full'));
    closeBtn.addEventListener('click', ()=> settingsPanel.classList.add('translate-x-full'));
});
</script>
</body>
</html>
