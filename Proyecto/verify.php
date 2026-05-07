<?php
require 'app/verify_logic.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Verificación de Cuenta</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>
<div class="container">
    <h1>Verificación de Cuenta</h1>
    <p><?= htmlspecialchars($message) ?></p>
    <p><a href="index.php">Ir al inicio de sesión</a></p>
</div>
</body>
</html>
