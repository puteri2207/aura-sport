<?php
session_start();

// If already logged in → go home
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Accept ANY username + ANY password
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Just check if they typed something (at least 1 character)
    if ($username !== "" && $password !== "") {

        // Log user in
        $_SESSION['user_id'] = uniqid(); 
        $_SESSION['username'] = $username;

        header("Location: index.php");
        exit;

    } else {
        $error = "Please enter a username and password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Aura Sports – Login</title>

<style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #00b4d8 100%);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    /* Top navigation (like your other pages) */
    .navbar {
        width: 100%;
        background: rgba(255,255,255,0.95);
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 40px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.15);
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .navbar-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .navbar-left img {
        height: 55px;
    }

    .navbar-left span {
        font-weight: 700;
        font-size: 20px;
        color: #1e293b;
    }

    .navbar-right a {
        text-decoration: none;
        color: #1e293b;
        margin-left: 18px;
        font-size: 14px;
        font-weight: 600;
    }

    .navbar-right a:hover {
        color: #0078ff;
    }

    /* Center container */
    .page-wrapper {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }

    .login-box {
        background: #ffffff;
        width: 100%;
        max-width: 420px;
        border-radius: 16px;
        padding: 30px 28px 32px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .login-header {
        text-align: center;
        margin-bottom: 20px;
    }

    .login-header h1 {
        font-size: 26px;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #111827;
        margin-bottom: 5px;
    }

    .login-header p {
        font-size: 14px;
        color: #6b7280;
    }

    .error-msg {
        background: #fee2e2;
        color: #b91c1c;
        padding: 10px 12px;
        border-radius: 6px;
        font-size: 13px;
        margin-bottom: 15px;
        border: 1px solid #fecaca;
    }

    form label {
        font-size: 14px;
        font-weight: 600;
        color: #111827;
        display: block;
        margin-top: 15px;
        margin-bottom: 4px;
    }

    form input[type="text"],
    form input[type="password"] {
        width: 100%;
        padding: 10px 12px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        font-size: 14px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    form input[type="text"]:focus,
    form input[type="password"]:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 1px rgba(37,99,235,0.25);
    }

    .login-actions {
        margin-top: 20px;
    }

    .login-btn {
        width: 100%;
        padding: 11px;
        border-radius: 999px;
        border: none;
        background: #111827;
        color: #ffffff;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s, transform 0.1s;
    }

    .login-btn:hover {
        background: #020617;
        transform: translateY(-1px);
    }

    .helper-text {
        margin-top: 12px;
        text-align: center;
        font-size: 13px;
        color: #6b7280;
    }

    .helper-text a {
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
    }

    .helper-text a:hover {
        text-decoration: underline;
    }

    .demo-note {
        margin-top: 16px;
        font-size: 12px;
        color: #9ca3af;
        text-align: center;
    }

    /* Footer */
    footer {
        text-align: center;
        padding: 16px;
        font-size: 12px;
        color: #e5e7eb;
    }
</style>
</head>
<body>

<!-- Top navbar (simple version) -->
<header class="navbar">
    <div class="navbar-left">
        <a href="index.php">
            <img src="LOGO.AURA (1).png" alt="Aura Sports Logo">
        </a>
        <span>Aura Sports</span>
    </div>
    <div class="navbar-right">
        <a href="index.php">Home</a>
        <a href="promopage.html">Promo</a>
        <a href="newarrival.html">New Arrival</a>
    </div>
</header>

<div class="page-wrapper">
    <div class="login-box">
        <div class="login-header">
            <h1>Account Login</h1>
            <p>Please log in to continue shopping and add items to your cart.</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="error-msg">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="login.php">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <div class="login-actions">
                <button type="submit" class="login-btn">LOGIN</button>
            </div>

            <div class="helper-text">
                Don't have an account? <a href="#">Click here</a>
                (demo only – no registration page yet)
            </div>

            <div class="demo-note">
                Demo login: <strong>user</strong> / <strong>1234</strong>
            </div>
        </form>
    </div>
</div>

<footer>
    © 2025 Aura Sports. All Rights Reserved.
</footer>

</body>
</html>
