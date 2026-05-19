<?php
// ============================================
// db.php - Database Connection
// Cellphone Inventory Management System
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // Change if your MySQL has a password
define('DB_NAME', 'cellphone_inventory');
define('DB_CHARSET', 'utf8mb4');

// ============================================
// PDO Connection (preferred)
// ============================================
function getDBConnection(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die(json_encode([
                'error' => true,
                'message' => 'Database connection failed: ' . $e->getMessage()
            ]));
        }
    }
    return $pdo;
}

// ============================================
// MySQLi Connection (for backward compat)
// ============================================
function getMySQLiConnection(): mysqli {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $conn->set_charset(DB_CHARSET);
    return $conn;
}

// Alias for convenience
$pdo = getDBConnection();

// ============================================
// Helper: Sanitize input
// ============================================
function sanitize(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)));
}

// ============================================
// Helper: Flash messages (session-based)
// ============================================
function setFlash(string $type, string $message): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// ============================================
// Helper: Auth check
// ============================================
function requireLogin(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function isAdmin(): bool {
    if (session_status() === PHP_SESSION_NONE) session_start();
    return ($_SESSION['role'] ?? '') === 'admin';
}
?>