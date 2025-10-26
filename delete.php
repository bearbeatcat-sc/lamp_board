<?php
require __DIR__ .'/db.php';
require __DIR__ .'/functions.php';

verify_csrf_token($_POST['csrf_token'] ?? null);

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    http_response_code(400);
    exit('不正なリクエストです。');
}

$stmt = $pdo->prepare('DELETE FROM posts WHERE id = :id');
$stmt->execute([
    ':id' => $id,
]);

header('Location: index.php');
exit;
