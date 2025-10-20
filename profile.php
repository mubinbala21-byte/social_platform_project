<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$viewer = null;
if (is_logged_in()) $viewer = current_user($pdo);

$uid = isset($_GET['u']) ? (int)$_GET['u'] : ($viewer['id'] ?? null);
if (!$uid) {
    die('User not specified.');
}
$stmt = $pdo->prepare('SELECT id, fullname, profile_pic FROM users WHERE id = ?');
$stmt->execute([$uid]);
$profile = $stmt->fetch();
if (!$profile) die('User not found.');

// profile edit
if (is_logged_in() && $viewer['id'] == $profile['id'] && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $newname = trim($_POST['fullname'] ?? '');
    if ($newname) {
        $pic = handle_image_upload($_FILES['profile_pic'] ?? null);
        if ($pic) {
            $stmt = $pdo->prepare('UPDATE users SET fullname = ?, profile_pic = ? WHERE id = ?');
            $stmt->execute([$newname, $pic, $viewer['id']]);
        } else {
            $stmt = $pdo->prepare('UPDATE users SET fullname = ? WHERE id = ?');
            $stmt->execute([$newname, $viewer['id']]);
        }
        header('Location: profile.php?u='.$viewer['id']);
        exit;
    }
}

$stmt = $pdo->prepare('SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$profile['id']]);
$posts = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title><?php echo e($profile['fullname']); ?> - Profile</title><link rel="stylesheet" href="css/style.css" /><script src="js/main.js"></script></head>
<body>
  <div class="topbar">
    <div class="brand"><a href="dashboard.php">MiniSocial</a></div>
    <div class="nav">
      <?php if (is_logged_in()): ?>
        <a href="dashboard.php">Home</a> | <a href="messages.php">Messages</a> | <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="index.php">Home</a> | <a href="login.php">Login</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="container profile-page">
    <div class="profile-header">
      <img src="<?php echo e($profile['profile_pic'] ? 'uploads/'.e($profile['profile_pic']) : ''); ?>" class="avatar-large" alt="">
      <h2><?php echo e($profile['fullname']); ?></h2>
      <?php if (is_logged_in() && $viewer['id'] == $profile['id']): ?>
        <form method="post" enctype="multipart/form-data">
          <label>Change display name<input type="text" name="fullname" value="<?php echo e($profile['fullname']); ?>"></label>
          <label>Change picture<input type="file" name="profile_pic" accept="image/*"></label>
          <button type="submit">Save profile</button>
        </form>
      <?php else: ?>
        <?php if (is_logged_in()): ?>
          <a href="messages.php?to=<?php echo e($profile['id']); ?>" class="btn">Send message</a>
        <?php endif; ?>
      <?php endif; ?>
    </div>

    <div class="profile-posts">
      <h3>Posts by <?php echo e($profile['fullname']); ?></h3>
      <?php foreach ($posts as $p): ?>
        <div class="post">
          <div class="post-user">
            <span class="time"><?php echo e($p['created_at']); ?></span>
          </div>
          <div class="post-content">
            <p><?php echo nl2br(e($p['content'])); ?></p>
            <?php if ($p['image']): ?><div class="post-image"><img src="uploads/<?php echo e($p['image']); ?>" alt=""></div><?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</body>
</html>
