<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_login();
$user = current_user($pdo);

$to = isset($_GET['to']) ? (int)$_GET['to'] : null;
if ($to) {
    // validate exists
    $stmt = $pdo->prepare('SELECT id, fullname FROM users WHERE id = ?');
    $stmt->execute([$to]);
    $other = $stmt->fetch();
    if (!$other) $to = null;
}

// send message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['message'])) {
    $receiver = (int)$_POST['receiver_id'];
    $msg = trim($_POST['message']);
    if ($msg !== '') {
        $stmt = $pdo->prepare('INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)');
        $stmt->execute([$user['id'], $receiver, $msg]);
        header('Location: messages.php?to=' . $receiver);
        exit;
    }
}

// Fetch conversations summary (users the current user has messages with)
$stmt = $pdo->prepare('
  SELECT u.id, u.fullname, u.profile_pic, MAX(m.created_at) AS last_time
  FROM users u
  JOIN messages m ON (u.id = m.sender_id OR u.id = m.receiver_id)
  WHERE u.id != ? AND (m.sender_id = ? OR m.receiver_id = ?)
  GROUP BY u.id, u.fullname, u.profile_pic
  ORDER BY last_time DESC
');
$stmt->execute([$user['id'], $user['id'], $user['id']]);
$convos = $stmt->fetchAll();

// If viewing a conversation, load messages between the two users
$conversation = [];
if ($to) {
    $stmt = $pdo->prepare('SELECT m.*, s.fullname AS sender_name FROM messages m JOIN users s ON m.sender_id = s.id WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?) ORDER BY m.created_at ASC');
    $stmt->execute([$user['id'], $to, $to, $user['id']]);
    $conversation = $stmt->fetchAll();
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Messages</title><link rel="stylesheet" href="css/style.css"></head>
<body>
  <div class="topbar"><div class="brand"><a href="dashboard.php">MiniSocial</a></div><div class="nav"><a href="dashboard.php">Home</a> | <a href="logout.php">Logout</a></div></div>
  <div class="container messages-page">
    <div class="left convos">
      <h3>Conversations</h3>
      <?php foreach ($convos as $c): ?>
        <div class="convo-item">
          <a href="messages.php?to=<?php echo e($c['id']); ?>"><?php echo e($c['fullname']); ?></a>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="right conversation">
      <?php if ($to && $other): ?>
        <h3>Conversation with <?php echo e($other['fullname']); ?></h3>
        <div class="messages">
          <?php foreach ($conversation as $m): ?>
            <div class="message <?php echo $m['sender_id'] == $user['id'] ? 'mine' : 'theirs'; ?>">
              <div class="meta"><strong><?php echo e($m['sender_name']); ?></strong> <span class="time"><?php echo e($m['created_at']); ?></span></div>
              <div class="body"><?php echo nl2br(e($m['message'])); ?></div>
            </div>
          <?php endforeach; ?>
        </div>
        <form method="post">
          <input type="hidden" name="receiver_id" value="<?php echo e($other['id']); ?>">
          <textarea name="message" rows="3" required></textarea>
          <button type="submit">Send</button>
        </form>
      <?php else: ?>
        <p>Select a conversation or <a href="dashboard.php">search users</a> to message someone.</p>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
