<?php
/**
 * Admin Session Authentication Guard
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

/**
 * Ensure admin_users table exists and has the default admin account
 */
function ensureAdminUsersTable($db) {
    $driver = $db->getAttribute(PDO::ATTR_DRIVER_NAME);
    if ($driver === 'pgsql') {
        $db->exec(
            "CREATE TABLE IF NOT EXISTS admin_users (
                id SERIAL PRIMARY KEY,
                username VARCHAR(50) NOT NULL UNIQUE,
                password_hash VARCHAR(255) NOT NULL,
                created_at TIMESTAMPTZ DEFAULT NOW()
            )"
        );
    } else {
        $db->exec(
            "CREATE TABLE IF NOT EXISTS admin_users (
                id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) NOT NULL UNIQUE,
                password_hash VARCHAR(255) NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
    }

    $count = (int)$db->query("SELECT COUNT(*) FROM admin_users")->fetchColumn();
    if ($count === 0) {
        $stmt = $db->prepare("INSERT INTO admin_users (username, password_hash) VALUES (?, ?)");
        $stmt->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT)]);
    }
}

function isAdminLoggedIn() {
    return !empty($_SESSION['admin_logged_in']) && !empty($_SESSION['admin_username']);
}

if (!defined('SKIP_ADMIN_AUTH') && !isAdminLoggedIn()) {
    header('Location: login.php');
    exit;
}

$adminUsername = $_SESSION['admin_username'] ?? 'admin';
$adminId       = (int)($_SESSION['admin_id'] ?? 1);
