<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

function db(): ?PDO {
    static $pdo = false;
    if ($pdo === false) {
        try {
            $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (Throwable $e) { $pdo = null; }
    }
    return $pdo;
}

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function naira($n): string { return '₦' . number_format((float)$n); }

function get_properties(): array {
    if ($pdo = db()) {
        try { return $pdo->query('SELECT * FROM properties ORDER BY id')->fetchAll(); } catch (Throwable $e) {}
    }
    return fallback_properties();
}
function find_property(int $id): ?array {
    foreach (get_properties() as $p) { if ((int)$p['id'] === $id) return $p; }
    return null;
}
function price_label(array $p): string {
    return naira($p['price']) . ($p['listing_type'] === 'Rent' ? ' / year' : '');
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
    return $_SESSION['csrf'];
}
