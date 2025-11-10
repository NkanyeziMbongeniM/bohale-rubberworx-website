<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'];
    $confirm = $_POST['confirm-password'];

    if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
        echo "<script>alert('All fields are required!'); window.history.back();</script>";
        exit;
    }

    if ($password !== $confirm) {
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
        exit;
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Detect admin account based on email suffix
    $isAdmin = substr($email, -strlen('@admin.login4maintain')) === '@admin.login4maintain';

    if ($isAdmin) {
        $sql = "INSERT INTO admins (full_name, email, password, created_at) VALUES (?, ?, ?, NOW())";
    } else {
        $sql = "INSERT INTO customers (full_name, email, password, created_at) VALUES (?, ?, ?, NOW())";
    }

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("<script>alert('Database error: " . addslashes($conn->error) . "'); window.history.back();</script>");
    }

    $stmt->bind_param("sss", $username, $email, $hashed);

    if ($stmt->execute()) {
        $msg = $isAdmin ? "Admin account created — waiting for approval." : "Registration successful! You can now log in.";
        echo "<script>alert('$msg'); window.location.href='Login.php';</script>";
    } else {
        echo "<script>alert('Error: " . addslashes($stmt->error) . "'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register - Bohale Rubberworx</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet" />
    <style>
        body { background: linear-gradient(to right, #e0f2fe, #f0fdf4); }
        .modern-card { background: white; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); padding: 2rem; transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .modern-card:hover { transform: translateY(-4px); box-shadow: 0 16px 32px rgba(0,0,0,0.1); }
        .form-input:focus { box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3); }
    </style>
</head>
<body class="min-h-screen flex flex-col">

<header class="bg-white shadow">
    <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
        <a href="index.php" class="flex items-center">
            <span class="font-semibold text-gray-700 text-lg">Bohale Rubberworx</span>
        </a>
        <nav class="space-x-4 text-sm font-medium">
            <a href="Register.php" class="text-blue-600 font-semibold underline">Register</a>
            <a href="Login.php" class="text-gray-600 hover:text-blue-500">Login</a>
            <a href="index.php" class="text-gray-600 hover:text-blue-500">Home</a>
            <a href="Services.php" class="text-gray-600 hover:text-blue-500">Service</a>
            <a href="AboutUs.php" class="text-gray-600 hover:text-blue-500">About Us</a>
            <a href="Contact.php" class="text-gray-600 hover:text-blue-500">Contact</a>
            <a href="Blogs.php" class="text-gray-700 hover:text-blue-600">Blogs</a>
        </nav>
    </div>
</header>

<main class="flex-grow flex items-center justify-center py-16 px-4">
    <div class="w-full max-w-md modern-card">
        <h2 class="text-3xl font-bold text-center text-gray-800">Create an Account</h2>
        <p class="text-center text-gray-500 mt-2">Become a member and register so that you can see what we have to offer</p>

        <form id="registerForm" class="mt-6 space-y-4" action="Register.php" method="POST">
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                <input type="text" id="username" name="username" required class="form-input mt-1 w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500" />
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email" required class="form-input mt-1 w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500" />
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="password" name="password" required class="form-input mt-1 w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500" />
            </div>
            <div>
                <label for="confirm-password" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                <input type="password" id="confirm-password" name="confirm-password" required class="form-input mt-1 w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500" />
            </div>
            <div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-md transition duration-200">Register</button>
            </div>
        </form>

        <p class="mt-4 text-center text-sm text-gray-600">
            Already have an account?
            <a href="Login.php" class="text-blue-500 hover:underline">Log In</a>
        </p>
    </div>
</main>

<footer class="bg-white py-4 mt-8">
    <div class="max-w-6xl mx-auto text-center">
        <p class="text-gray-600 text-sm">© 2025 Bohale Rubberworx. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
