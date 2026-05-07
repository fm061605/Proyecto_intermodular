<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLogged(): bool {
    return !empty($_SESSION['user_id']);
}

function requireLogin(): void {
    if (!isLogged()) {
        header('Location: /index.php');
        exit;
    }
}
