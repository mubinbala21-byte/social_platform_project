<?php
// Run this once to create tables and a sample user + posts.
require_once 'includes/db.php';

// create tables by executing schema file
$schema = file_get_contents(__DIR__ . '/database/schema.sql');
try {
    $pdo->exec($schema);
} catch (Exception $e) {
    echo 'Error creating schema: ' . $e->getMessage();
}

// sample user
$fullname = 'Mohamed Mubin Bala';
$email = 'mohamed.bala@example.com';
$password = 'Password123!';

// check if user exists
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute([$email]);
if (!$stmt->fetch()) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (fullname,email,password) VALUES (?, ?, ?)');
    $stmt->execute([$fullname, $email, $hash]);
    $user_id = $pdo->lastInsertId();

    // sample posts
    $stmt = $pdo->prepare('INSERT INTO posts (user_id, content) VALUES (?, ?)');
    $stmt->execute([$user_id, 'Hello world! This is my first post.']);
    $stmt->execute([$user_id, 'Welcome to my profile.']);
    echo 'Sample user and posts created. Email: ' . $email . ' Password: ' . $password;
} else {
    echo 'Sample user already exists.';
}
echo '<br><a href="index.php">Go to home</a>';
?>
