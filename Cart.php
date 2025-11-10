<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$isLoggedIn) {
    $_SESSION['redirect_to'] = 'Cart.php';
    header("Location: Login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cart - Bohale Rubberworx</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css"/>
</head>
<body class="bg-gray-100">

<header class="bg-white shadow">
<div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
    <a href="index.php" class="font-bold text-blue-700 text-2xl">Bohale Rubberworx</a>
    <nav class="flex space-x-6 items-center">
        <a href="Services.php" class="text-gray-700 hover:text-blue-600">Services</a>
        <a href="Cart.php" class="text-gray-700 hover:text-blue-600">Cart</a>
    </nav>
</div>
</header>

<div class="max-w-6xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-4">Cart</h1>
    <div id="cart-items" class="bg-white rounded shadow p-4">
        <p id="empty-cart-msg" class="text-gray-600 text-center">Your cart is empty.</p>
    </div>
    <div class="mt-4 flex justify-between items-center">
        <h2 class="text-lg font-semibold">Total: R<span id="total-price">0.00</span></h2>
        <form method="POST" id="checkout-form">
            <button type="submit" id="checkout-btn" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-400 hidden">Proceed to Payment</button>
        </form>
    </div>
</div>

<footer class="bg-white py-4 mt-8 text-center">© 2025 Bohale Rubberworx</footer>

<script>
document.addEventListener("DOMContentLoaded", ()=>{
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    const cartItems = document.getElementById("cart-items");
    const totalPriceEl = document.getElementById("total-price");
    const checkoutBtn = document.getElementById("checkout-btn");
    const emptyCartMsg = document.getElementById("empty-cart-msg");

    function renderCart(){
        cartItems.innerHTML = '';
        let total = 0;
        if(cart.length === 0){
            emptyCartMsg.classList.remove('hidden');
            checkoutBtn.classList.add('hidden');
            return;
        }
        emptyCartMsg.classList.add('hidden');
        checkoutBtn.classList.remove('hidden');

        cart.forEach((item, i)=>{
            total += item.totalPrice;
            const div = document.createElement('div');
            div.className = "flex justify-between items-center border-b py-4";
            div.innerHTML = `
                <div class="flex items-center space-x-4">
                    <img src="${item.image}" class="w-16 h-16 object-cover rounded">
                    <div>
                        <h3 class="font-semibold">${item.name}</h3>
                        <p class="text-gray-600">m²: ${item.squareMeters}</p>
                        <p class="text-gray-600">R${item.totalPrice.toFixed(2)}</p>
                    </div>
                </div>
                <button class="remove-btn bg-red-500 text-white px-3 py-1 rounded hover:bg-red-400" data-index="${i}">Remove</button>
            `;
            cartItems.appendChild(div);
        });
        totalPriceEl.textContent = total.toFixed(2);
    }

    cartItems.addEventListener('click', e=>{
        if(e.target.classList.contains('remove-btn')){
            const i = e.target.dataset.index;
            cart.splice(i,1);
            localStorage.setItem('cart', JSON.stringify(cart));
            renderCart();
        }
    });

    renderCart();
});
</script>
</body>
</html>
