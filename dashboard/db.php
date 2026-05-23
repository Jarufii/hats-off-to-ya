<?php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'umdc');
define('DB_USER', 'root');
define('DB_PASS', '');          // XAMPP default: no password
define('DB_CHARSET', 'utf8mb4');

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

/**
 * Write an entry to audit_logs.
 */
function audit(int $userId, string $action, string $entityType = '', int $entityId = 0): void {
    try {
        db()->prepare(
            'INSERT INTO audit_logs (user_id, action, entity_type, entity_id, ip_address)
             VALUES (?, ?, ?, ?, ?)'
        )->execute([
            $userId, $action, $entityType, $entityId ?: null,
            $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    } catch (Throwable) { /* never break the main flow */ }
}
