<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Social Project - Home</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <h1>Welcome to MiniSocial</h1>
    <p>A simple social platform for the assignment.</p>
    <div class="auth-links">
      <a href="register.php">Register</a> | <a href="login.php">Login</a>
    </div>
  </div>
</body>
</html>
