<?php
require '/var/www/html/includes/session.php';
require '/var/www/html/includes/db.php';

$message = '';

if (!empty($_SESSION['user_id'])) {
    header("Location: ../juego.php");
    exit;
}

if (empty($_GET['token'])) {
    header("Location: ../index.php");
    exit;
}

$token = $_GET['token'];

$stmt = $conn->prepare("SELECT id, is_verified FROM users WHERE verification_token = ?");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    header("Location: ../index.php");
    exit;
}

if ($user['is_verified']) {
    $message = "Tu cuenta ya estaba verificada. Puedes iniciar sesión.";
} else {
    $stmt2 = $conn->prepare("UPDATE users SET is_verified = 1, verification_token = NULL WHERE id = ?");
    $stmt2->bind_param("i", $user['id']);
    if ($stmt2->execute()) {
        $message = "Cuenta verificada correctamente. Ya puedes iniciar sesión.";
    } else {
        $message = "Error al verificar la cuenta. Intenta más tarde.";
    }
    $stmt2->close();
}
?>
