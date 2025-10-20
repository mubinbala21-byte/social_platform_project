<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email === '' || $password === '') {
        $error = 'Enter email and password.';
    } else {
        $stmt = $pdo->prepare('SELECT id, password FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid credentials.';
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - MiniSocial</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container auth">
    <h2>Login</h2>
    <?php if ($error): ?><div class="errors"><?php echo e($error); ?></div><?php endif; ?>
    <?php if (!empty($_GET['registered'])): ?><div class="success">Registration successful. Please login.</div><?php endif; ?>
    <form method="post">
      <label>Email<input type="email" name="email" required></label>
      <label>Password<input type="password" name="password" required></label>
      <button type="submit">Login</button>
    </form>
    <p><a href="forgot_password.php">Forgot password?</a></p>
  </div>
</body>
</html>
