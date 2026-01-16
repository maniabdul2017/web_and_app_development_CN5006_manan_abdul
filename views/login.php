<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Mitropolitiko College</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <div class="nav-brand">
           <h1 class="logo-icon">
                 <img src="../pictures/graduation-cap.svg" alt="Graduation Cap Icon"> 
                 Metropolitan College</h1>
        </div>
         <button class="theme-toggle-navbar" id="themeToggle" aria-label="Toggle theme">
            <img src="../pictures/sun.svg" alt="Light mode" class="sun-icon">
            <img src="../pictures/moon.svg" alt="Dark mode" class="moon-icon">
        </button>

    </div>
</nav>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
        <h1>
        <img src="../pictures/graduation-cap.svg" alt="Graduation Cap Icon">
        </h1>
            <h2>Welcome Back</h2>
            <p>Login to your account</p>
        </div>

        <div id="messageBox" class="message-box" style="display: none;"></div>

        <form id="loginForm" class="auth-form">
      <div class="form-group">
                <label for="username">Username or Email</label>
                <input type="text" id="username" name="username" required
                       placeholder="Enter username or email" class="form-input">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required
                       placeholder="Enter password" class="form-input">
            </div>

            <button type="submit" class="btn btn-primary btn-full" id="loginBtn">
                <span class="btn-text">Login</span>
                <span class="btn-loader" style="display: none;">
                    <img src="../pictures/loading.svg" alt="Loading" class="loader-icon">
                </span>
            </button>
        </form>

        <div class="auth-footer">
            <p>Don't have an account? <a href="register.php" class="link">Register here</a></p>
            <a href="../index.php" class="link">← Back to Home</a>
        </div>
    </div>


    <div class="auth-decoration">
        <div class="decoration-circle circle-1"></div>
        <div class="decoration-circle circle-2"></div>
        <div class="decoration-circle circle-3"></div>
    </div>
</div>

<script src="../js/main.js"></script>
<script>
    document.getElementById('loginForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const btn = document.getElementById('loginBtn');
        const btnText = btn.querySelector('.btn-text');
        const btnLoader = btn.querySelector('.btn-loader');
        const messageBox = document.getElementById('messageBox');
        btn.disabled = true;
        btnText.style.display = 'none';
        btnLoader.style.display = 'inline-block';
        const formData = new FormData(this);
        try {
            const response = await fetch('../controllers/AuthController.php?action=login', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();
            messageBox.style.display = 'block';
            messageBox.className = 'message-box ' + (data.success ? 'success' : 'error');
            messageBox.textContent = data.message;

            if (data.success) {
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1000);
            } else {
                btn.disabled = false;
                btnText.style.display = 'inline-block';
                btnLoader.style.display = 'none';
            }
        } catch (error) {
            messageBox.style.display = 'block';
            messageBox.className = 'message-box error';
            messageBox.textContent = 'An error occurred. Please try again.';

            btn.disabled = false;
            btnText.style.display = 'inline-block';
            btnLoader.style.display = 'none';
        }
    });
</script>
</body>
</html>
