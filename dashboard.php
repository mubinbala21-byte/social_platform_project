<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_login();
$user = current_user($pdo);

// Handle new post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_content'])) {
    $content = trim($_POST['post_content']);
    $image = handle_image_upload($_FILES['post_image'] ?? null);
    if ($content === '' && !$image) {
        $error = 'Post cannot be empty.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO posts (user_id, content, image) VALUES (?, ?, ?)');
        $stmt->execute([$user['id'], $content, $image]);
        header('Location: dashboard.php');
        exit;
    }
}

// Fetch posts (simple: all posts in reverse chronological order)
$stmt = $pdo->query('SELECT p.*, u.fullname, u.profile_pic FROM posts p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC LIMIT 100');
$posts = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard - MiniSocial</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/main.js"></script>
</head>
<body>
  <div class="topbar">
    <div class="brand"><a href="dashboard.php">MiniSocial</a></div>
    <div class="search">
      <input type="text" id="liveSearch" placeholder="Search users by name or email...">
      <div id="searchResults" class="search-results"></div>
    </div>
    <div class="nav">
      <a href="profile.php?u=<?php echo $user['id']; ?>">My Profile</a> |
      <a href="messages.php">Messages</a> |
      <a href="logout.php">Logout</a>
    </div>
  </div>

  <div class="container">
    <div class="left">
      <div class="profile-card">
        <img src="<?php echo e($user['profile_pic'] ? 'uploads/'.e($user['profile_pic']) : ''); ?>" alt="" class="avatar">
        <h3><?php echo e($user['fullname']); ?></h3>
      </div>

      <div class="post-form">
        <h3>Create post</h3>
        <?php if (!empty($error)) echo '<div class="errors">'.e($error).'</div>'; ?>
        <form method="post" enctype="multipart/form-data">
          <textarea name="post_content" rows="4" placeholder="What's happening?"></textarea>
          <label>Image (optional)<input type="file" name="post_image" accept="image/*" id="postImageInput"></label>
          <div id="postPreview"></div>
          <button type="submit">Post</button>
        </form>
      </div>
    </div>

    <div class="feed">
      <h2>Timeline</h2>
      <?php foreach ($posts as $p): ?>
        <div class="post">
          <div class="post-user">
            <?php if ($p['profile_pic']): ?><img src="uploads/<?php echo e($p['profile_pic']); ?>" class="avatar-small"><?php endif; ?>
            <strong><?php echo e($p['fullname']); ?></strong>
            <span class="time"><?php echo e($p['created_at']); ?></span>
          </div>
          <div class="post-content">
            <p><?php echo nl2br(e($p['content'])); ?></p>
            <?php if ($p['image']): ?>
              <div class="post-image"><img src="uploads/<?php echo e($p['image']); ?>" alt=""></div>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</body>
</html>
