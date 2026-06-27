<?php
// secure-login.php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Secure Login</title>
  <style>
    body { margin:0; font-family:'Segoe UI', sans-serif; background:#eef2f7; }
    header { background:#1abc9c; color:white; padding:20px; text-align:center; font-size:2rem; }
    .container {
      max-width:1100px; margin:30px auto; background:white; padding:30px;
      border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1);
    }
    .step { margin-bottom:40px; }
    .step h3 { color:#16a085; }
    img { width:100%; border-radius:10px; margin-top:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
    .highlight { background:#dff0d8; padding:5px 10px; border-radius:6px; }
  </style>
</head>
<body>
  <header>🔐 Secure Login Process</header>

  <div class="container">
    <div class="step">
      <h3>Step 1: Visit Login Page</h3>
      <p>Go to <span class="highlight">login.php</span> from your browser.</p>
      <img src="uploads/login-page.png" alt="Login Page Screenshot">
    </div>
    <div class="step">
      <h3>Step 2: Enter Your Credentials</h3>
      <p>Students and Admins must enter their <b>Username</b> and <b>Password</b> correctly.</p>
      <img src="uploads/enter-credentials.png" alt="Enter Credentials Screenshot">
    </div>
    <div class="step">
      <h3>Step 3: Redirected to Dashboard</h3>
      <p>Upon successful login, users are redirected to their own dashboard (Admin → Admin Panel, Student → Profile).</p>
      <img src="uploads/dashboard.png" alt="Dashboard Screenshot">
    </div>
  </div>
</body>
</html>
