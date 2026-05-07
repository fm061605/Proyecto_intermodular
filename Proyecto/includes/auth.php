<?php
require_once '/var/www/html/includes/db.php';

function loginUser($input, $password) {
    global $conn;

    $stmt = $conn->prepare("SELECT id, username, password_hash, is_verified FROM users WHERE username = ? OR email = ?");
    if (!$stmt) return false;

    $stmt->bind_param("ss", $input, $input);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($password, $user['password_hash'])) {
        return $user;
    }

    return false;
}

function isVerified($user) {
    return !empty($user['is_verified']);
}
