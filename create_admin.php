<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$config = require __DIR__ . '/config.php';
$dsn = 'mysql:host=' . $config['host'] . ';dbname=' . $config['name'] . ';charset=utf8mb4';
$pdo = new PDO($dsn, $config['user'], $config['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

function ask_value(string $prompt): string {
    fwrite(STDOUT, $prompt);
    return trim((string) fgets(STDIN));
}

$name = ask_value('Admin full name: ');
$email = strtolower(ask_value('Admin email: '));
fwrite(STDOUT, 'Admin password (8+ characters; input is visible): ');
$password = trim((string) fgets(STDIN));

if (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
    fwrite(STDERR, "Name must be 2 to 120 characters." . PHP_EOL);
    exit(1);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Enter a valid email address." . PHP_EOL);
    exit(1);
}
if (strlen($password) < 8) {
    fwrite(STDERR, "Password must have at least 8 characters." . PHP_EOL);
    exit(1);
}

$find = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$find->execute([$email]);
$id = $find->fetchColumn();
$hash = password_hash($password, PASSWORD_DEFAULT);

if ($id) {
    $save = $pdo->prepare("UPDATE users SET name = ?, password_hash = ?, role = 'admin' WHERE id = ?");
    $save->execute([$name, $hash, $id]);
    fwrite(STDOUT, "Existing account updated to administrator." . PHP_EOL);
} else {
    $save = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'admin')");
    $save->execute([$name, $email, $hash]);
    fwrite(STDOUT, "Administrator account created." . PHP_EOL);
}