<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="icon" type="image/png" href="images/favicon.png">
<title>Project Snake</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>
<div class="container">
    <h1>Iniciar Sesión</h1>

    <!-- Mostrar mensaje de error pasado por GET desde login.php -->
    <?php if (!empty($_GET['error'])): ?>
        <p class="error-msg">
            <?php
            $errors = [
                'empty' => 'Debes rellenar todos los campos.',
                '1' => 'Usuario o contraseña incorrectos.',
                'db_error' => 'Error conectando con la base de datos.',
                'not_verified' => 'Debes verificar tu correo antes de iniciar sesión.'
            ];
            echo $errors[$_GET['error']] ?? 'Error desconocido.';
            ?>
        </p>
    <?php endif; ?>

    <form action="app/login.php" method="POST">
        <label>Usuario o Correo:</label>
        <input type="text" name="username" required>

        <label>Contraseña:</label>
        <input type="password" name="password" required>

        <button type="submit">Entrar</button>
    </form>

    <p>¿No tienes cuenta? <a href="/register.php">Regístrate</a></p>
</div>
</body>
</html>
