<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user) {
        $token = bin2hex(random_bytes(16));
        $stmt = $pdo->prepare('UPDATE users SET reset_token = ? WHERE id = ?');
        $stmt->execute([$token, $user['id']]);
        // In real app: send email with link. Here we display the reset link for testing.
        $msg = 'Password reset link (for testing): <a href="reset_password.php?token=' . e($token) . '">Reset password</a>';
    } else {
        $msg = 'If that email exists in our system, a reset link has been generated.';
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Forgot Password</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container auth">
    <h2>Forgot password</h2>
    <?php if ($msg): ?><div class="info"><?php echo $msg; ?></div><?php endif; ?>
    <form method="post">
      <label>Enter your registered email<input type="email" name="email" required></label>
      <button type="submit">Generate reset link</button>
    </form>
  </div>
</body>
</html>
