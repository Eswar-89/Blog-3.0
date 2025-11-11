<?php
// config.php - Database connection and helpers
session_start();

$DB_HOST = '127.0.0.1';
$DB_NAME = 'blog';
$DB_USER = 'root';
$DB_PASS = ''; // change if needed

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

// Helpers
function require_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function is_admin() {
    return (!empty($_SESSION['role']) && $_SESSION['role'] === 'admin');
}
?>