<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
$q = trim($_GET['q'] ?? '');
$out = [];
if ($q !== '') {
    $like = '%' . $q . '%';
    $stmt = $pdo->prepare('SELECT id, fullname, email FROM users WHERE fullname LIKE ? OR email LIKE ? LIMIT 10');
    $stmt->execute([$like, $like]);
    $out = $stmt->fetchAll();
}
header('Content-Type: application/json');
echo json_encode($out);
