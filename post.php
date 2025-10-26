<?php
require __DIR__ .'/db.php';
require __DIR__ .'/functions.php';

verify_csrf_token($_POST['csrf_token'] ?? null);

$name = trim((string)($_POST['name'] ?? ''));
$body = trim((string)($_POST['body'] ?? ''));

$errors = validate_post($name, $body);
if ($errors){
    http_response_code(400);
    exit(h($errors[0]));
}

$stmt = $pdo->prepare('INSERT INTO posts (name, body) VALUES (:name, :body)');
$stmt->execute([
    ':name' => $name,
    ':body' => $body,
]);

header('Location: index.php');
exit;
