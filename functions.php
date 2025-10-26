<?php
session_start();

function h(string $s): string{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8',);
}

function issue_csrf_token(): string {
    if (empty($_SESSION['csrf_token'])){
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token(?string $token): void {
    if (!$token || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)){
        http_response_code(400);
        exit('不正なリクエストです。');
    }
}

function validate_post(string $name, string $body): array{
    $errors = [];
    if ($name === '' || mb_strlen($name) > 50){
        $errors[] = '名前は必須で、50文字以内で入力してください。';
    }
    if ($body === '' || mb_strlen($body) > 2000){
        $errors[] = 'コメントは必須で、2000文字以内で入力してください。';
    }

    return $errors;
}
