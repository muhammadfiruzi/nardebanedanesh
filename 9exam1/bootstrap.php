<?php
declare(strict_types=1);
ini_set('session.save_path', '/home/nardeba1/exam_sessions');
ini_set('session.gc_maxlifetime', '10800');
ini_set('session.gc_probability', '1');
ini_set('session.gc_divisor', '100');
session_start();

$configFile = __DIR__ . '/config.php';
if (!file_exists($configFile)) {
    http_response_code(500);
    exit('ابتدا فایل config.example.php را به config.php تغییر نام دهید و تنظیمات را وارد کنید.');
}
$config = require $configFile;

try {
    $dsn = "mysql:host={$config['db']['host']};dbname={$config['db']['name']};charset={$config['db']['charset']}";
    $pdo = new PDO($dsn, $config['db']['user'], $config['db']['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    exit('اتصال به پایگاه داده برقرار نشد. تنظیمات دیتابیس را بررسی کنید.');
}

function h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
function redirect(string $path): never {
    global $config;
    header('Location: ' . rtrim($config['base_url'], '/') . '/' . ltrim($path, '/'));
    exit;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('درخواست معتبر نیست. صفحه را تازه‌سازی کنید.');
    }
}
function current_order(PDO $pdo): ?array {
    $id = $_SESSION['order_id'] ?? null;
    if (!$id) return null;
    $q = $pdo->prepare('SELECT * FROM exam_orders WHERE id = ? LIMIT 1');
    $q->execute([$id]);
    return $q->fetch() ?: null;
}
