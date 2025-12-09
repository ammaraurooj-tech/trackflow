<?php
/**
 * Database Connection File
 * Centralized database connection for Expense Tracker
 * 
 * This file handles all database connections using PDO with prepared statements
 * for security against SQL injection attacks.
 */

// Database configuration constants
define('DB_HOST', 'localhost');
define('DB_NAME', 'expense_tracker');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Get database connection using PDO
 * 
 * @return PDO|false Returns PDO object on success, false on failure
 */
function getDBConnection() {
    try {
        // Create PDO connection with security settings
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        // Throw exceptions on errors
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,   // Return associative arrays
                PDO::ATTR_EMULATE_PREPARES => false,                // Use real prepared statements
                PDO::ATTR_PERSISTENT => false                       // Don't use persistent connections
            ]
        );
        
        return $pdo;
    } catch (PDOException $e) {
        // Log error for debugging (in production, log to file)
        error_log("Database connection failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Test database connection
 * 
 * @return bool True if connection successful, false otherwise
 */
function testDBConnection() {
    $pdo = getDBConnection();
    return $pdo !== false;
}

/**
 * Initialize database if it doesn't exist
 * This function creates the database and tables if they don't exist
 * 
 * @return bool True on success, false on failure
 */
function initializeDatabase() {
    try {
        // First connect without database name to create it
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        
        // Create database if it doesn't exist
        $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
        $pdo->exec("USE " . DB_NAME);
        
        // Create users table with proper structure
        $createUsersTable = "
            CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                role VARCHAR(10) NOT NULL DEFAULT 'user',
                status VARCHAR(10) NOT NULL DEFAULT 'offline',
                email VARCHAR(150),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $pdo->exec($createUsersTable);
        
        // Check if admin user exists, if not create one
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = 'admin'");
        $stmt->execute();
        $adminExists = $stmt->fetchColumn();
        
        if ($adminExists == 0) {
            // Create default admin user (password: admin123)
            $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("
                INSERT INTO users (username, password, role, status, email) 
                VALUES ('admin', ?, 'admin', 'offline', 'admin@expensetracker.com')
            ");
            $stmt->execute([$adminPassword]);
        }
        
        return true;
    } catch (PDOException $e) {
        error_log("Database initialization failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Start secure PHP session
 * Configures session security settings
 */
function startSecureSession() {
    if (session_status() === PHP_SESSION_NONE) {
        // Configure secure session settings
        ini_set('session.cookie_httponly', 1);           // Prevent XSS attacks
        ini_set('session.cookie_secure', isset($_SERVER['HTTPS'])); // HTTPS only in production
        ini_set('session.use_strict_mode', 1);            // Prevent session fixation
        ini_set('session.cookie_samesite', 'Strict');     // CSRF protection
        
        session_start();
        
        // Regenerate session ID periodically for security
        if (!isset($_SESSION['last_regeneration'])) {
            $_SESSION['last_regeneration'] = time();
        } elseif (time() - $_SESSION['last_regeneration'] > 300) { // 5 minutes
            session_regenerate_id(true);
            $_SESSION['last_regeneration'] = time();
        }
    }
}

/**
 * Check if user is logged in
 * 
 * @return bool True if user is logged in, false otherwise
 */
function isLoggedIn() {
    startSecureSession();
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

/**
 * Get current user data from session
 * 
 * @return array|false User data array or false if not logged in
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return false;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'role' => $_SESSION['role'] ?? 'user'
    ];
}

/**
 * Redirect to login page if user is not authenticated
 * 
 * @param string $redirectTo Optional redirect URL after login
 */
function requireLogin($redirectTo = null) {
    if (!isLoggedIn()) {
        $redirect = $redirectTo ? '?redirect=' . urlencode($redirectTo) : '';
        header("Location: login.php" . $redirect);
        exit();
    }
}

/**
 * Redirect to dashboard if user is already logged in
 */
function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        header("Location: dashboard.php");
        exit();
    }
}
?>
