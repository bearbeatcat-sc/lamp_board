<?php
$env = parse_ini_file(__DIR__ . '/.env', false, INI_SCANNER_RAW);
if ($env === false){
    error_log('Failed to load .env file.');
    http_response_code(500);
    exit('.envファイルの読み込みに失敗しました。');
}

$DB_HOST = $env['DB_HOST'];
$DB_NAME = $env['DB_NAME'];
$DB_USER = $env['DB_USER'];
$DB_PASS = $env['DB_PASS'];

$dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4";

try{
    $pdo = new PDO(
        $dsn, $DB_USER, $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
        );
} catch (PDOException $e) {
    http_response_code(500);
    exit('DBの接続に失敗しました。');
}
