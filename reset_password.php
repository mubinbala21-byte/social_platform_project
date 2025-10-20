<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$token = $_GET['token'] ?? '';
$msg = '';
if (!$token) {
    die('Invalid token.');
}
$stmt = $pdo->prepare('SELECT id FROM users WHERE reset_token = ?');
$stmt->execute([$token]);
$user = $stmt->fetch();
if (!$user) die('Invalid token.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    if (strlen($password) < 6) {
        $msg = 'Password must be at least 6 characters.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE users SET password = ?, reset_token = NULL WHERE id = ?');
        $stmt->execute([$hash, $user['id']]);
        header('Location: login.php?reset=1');
        exit;
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Reset Password</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container auth">
  <h2>Reset password</h2>
  <?php if ($msg) echo '<div class="errors">'.e($msg).'</div>'; ?>
  <form method="post">
    <label>New password<input type="password" name="password" required></label>
    <button type="submit">Set new password</button>
  </form>
</div>
</body>
</html>
