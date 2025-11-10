<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        echo "<script>alert('Both fields are required.'); window.history.back();</script>";
        exit;
    }

    $adminSuffix = '@admin.login4maintain';
    $isAdmin = substr($email, -strlen($adminSuffix)) === $adminSuffix;
    $table = $isAdmin ? 'admins' : 'customers';

    $stmt = $conn->prepare("SELECT * FROM `$table` WHERE email = ? LIMIT 1");
    if (!$stmt) {
        die("<script>alert('Database error: " . addslashes($conn->error) . "'); window.history.back();</script>");
    }

    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "<script>alert('No account found with that email.'); window.history.back();</script>";
        exit;
    }

    $user = $result->fetch_assoc();
    $stored = $user['password'] ?? '';

    if (!password_verify($password, $stored)) {
        echo "<script>alert('Incorrect password.'); window.history.back();</script>";
        exit;
    }

    // ✅ Store session info
    $_SESSION['username'] = $user['username'] ?? ($user['full_name'] ?? '');
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $isAdmin ? 'admin' : 'customer';

    // ✅ Redirect logic
    if ($isAdmin) {
        $redirect = 'admin/Dashboard.php';
    } else {
        // If user came from another page, redirect back there
        $redirect = $_SESSION['redirect_to'] ?? 'index.php';
    }

    // Clear redirect session after use
    unset($_SESSION['redirect_to']);

    echo "<script>window.location.href='$redirect';</script>";
    exit;
}

// ✅ Capture previous page when visiting login
if (empty($_SESSION['redirect_to']) && isset($_SERVER['HTTP_REFERER'])) {
    $ref = basename(parse_url($_SERVER['HTTP_REFERER'], PHP_URL_PATH));
    if (!in_array($ref, ['Login.php', 'Register.php', 'adminlogin.php'])) {
        $_SESSION['redirect_to'] = $_SERVER['HTTP_REFERER'];
    }
}
?>
