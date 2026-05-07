<?php
require '/var/www/html/includes/db.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (!$username || !$email || !$password || !$password2) {
        $error = "Todos los campos son obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "El correo no es válido.";
    } elseif ($password !== $password2) {
        $error = "Las contraseñas no coinciden.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "El usuario o correo ya existe.";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $token = bin2hex(random_bytes(32)); // token de verificación

            $stmt2 = $conn->prepare("INSERT INTO users (username, email, password_hash, is_verified, verification_token) VALUES (?, ?, ?, 0, ?)");
            $stmt2->bind_param("ssss", $username, $email, $hash, $token);

            if ($stmt2->execute()) {
                $verification_link = "https://projectekans.es/verify.php?token=$token";
                $subject = "Verifica tu cuenta en ProjectEkans";
                $message = "Hola $username,\n\nGracias por registrarte. Por favor verifica tu cuenta haciendo clic en este enlace:\n\n$verification_link\n\nSi no solicitaste esta cuenta, ignora este correo.";
                $headers = "From: no-reply@projectekans.es\r\n";
                $headers .= "Reply-To: no-reply@projectekans.es\r\n";
                $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

                mail($email, $subject, $message, $headers);

                $success = "Usuario registrado correctamente. Revisa tu correo para activar la cuenta.<a href='index.php'>Ir al login</a>";
            } else {
                $error = "Error al insertar usuario: " . $stmt2->error;
            }

            $stmt2->close();
        }

        $stmt->close();
    }
}
