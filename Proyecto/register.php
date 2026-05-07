<?php
require 'app/register_logic.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro Test</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>
<div class="container">
    <h1>Creación Cuenta</h1>

    <?php if ($error): ?>
        <p class="error-msg"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p class="success-msg"><?= $success ?></p>
    <?php else: ?>
        <form method="POST">
            <label>Usuario:</label>
            <input type="text" name="username" required>

            <label>Correo:</label>
            <input type="email" name="email" required>

            <label>Contraseña:</label>
            <input type="password" name="password" required>

            <label>Repetir Contraseña:</label>
            <input type="password" name="password2" required>

            <button type="submit">Registrarse</button>
        </form>

        <p>¿Ya tienes cuenta? <a href="index.php">Inicia sesión aquí</a>.</p>
    <?php endif; ?>
</div>
</body>
</html>
