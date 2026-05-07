<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '/var/www/html//includes/db.php';
require '/var/www/html/includes/session.php';
require '/var/www/html/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$input || !$password) {
        header("Location: /index.php?error=empty");
        exit;
    }

    $user = loginUser($input, $password);

    if ($user) {
        if (isVerified($user)) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: /juego.php");
            exit;
        } else {
            header("Location: /index.php?error=not_verified");
            exit;
        }
    } else {
        header("Location: /index.php?error=1");
        exit;
    }

} else {
    header("Location: /index.php");
    exit;
}
