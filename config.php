<?php
declare(strict_types=1);

session_start();

$dbHost = '127.0.0.1';
$dbName = 'find_it_db';
$dbUser = 'root';
$dbPass = '';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    $pdo = null;
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function base_url(string $path = ''): string {
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $marker = '/find-it/';
    $markerPosition = strpos($script, $marker);
    if ($markerPosition !== false) {
        $base = substr($script, 0, $markerPosition) . $marker;
        return rtrim($base, '/') . '/' . ltrim($path, '/');
    }

    $base = preg_replace('#/(?:admin|student)/[^/]*$#', '/', $script);
    if ($base === $script) {
        $base = preg_replace('#/[^/]*$#', '/', $script);
    }
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): bool {
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

function require_login(): void {
    if (!is_logged_in()) {
        $_SESSION['flash_error'] = 'Please sign in to continue.';
        header('Location: ' . base_url('login.php'));
        exit;
    }
}
