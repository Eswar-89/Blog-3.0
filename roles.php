<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function getUserRole(): string {
    return $_SESSION['role'] ?? '';
}

function isAdmin(): bool {
    return getUserRole() === 'admin';
}

function isEditor(): bool {
    return getUserRole() === 'editor';
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

function requireAdmin(): void {
    if (!isAdmin()) {
        http_response_code(403);
        echo "Access denied — Admin only";
        exit;
    }
}
?>
