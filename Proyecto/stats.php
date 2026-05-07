<?php
require '/var/www/html/app/stats_logic.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Estadísticas del Juego</title>
<link rel="icon" type="image/png" href="images/favicon.png">
<!-- Link a tu CSS externo -->
<link rel="stylesheet" href="/css/styles_stats.css">
</head>
<body>

<header>
    <div class="header-left">
        <h1>Estadísticas del Juego</h1>
        <p>Jugador actual: <strong><?= htmlspecialchars($username) ?></strong></p>
    </div>
    <button onclick="location.href='juego.php'">Volver al juego</button>
</header>

<div class="columns-container">
    <!-- Columna Mis Datos -->
    <div class="stats-column">
        <h2> Mis Partidas</h2>
        <table>
            <tr><th>Puntuación</th><th>Tiempo</th><th>Eficiencia</th><th>Fecha</th></tr>
            <?php foreach ($personales as $p): ?>
            <tr>
                <td><?= $p['puntuacion'] ?></td>
                <td><?= $p['tiempo'] ?>s</td>
                <td><?= $p['eficiencia'] ?></td>
                <td><?= $p['created_at'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- Columna Rankings -->
    <div class="stats-column">
        <h2> Ranking por Puntuación</h2>
        <table>
            <tr><th>#</th><th>Jugador</th><th>Puntuación</th></tr>
            <?php foreach ($rankingPuntuacion as $i => $r): ?>
            <tr>
                <td><?= $i+1 ?></td>
                <td><?= $r['username'] ?></td>
                <td><?= $r['best_score'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <h2> Ranking por Tiempo</h2>
        <table>
            <tr><th>#</th><th>Jugador</th><th>Tiempo</th></tr>
            <?php foreach ($rankingTiempo as $i => $r): ?>
            <tr>
                <td><?= $i+1 ?></td>
                <td><?= $r['username'] ?></td>
                <td><?= $r['best_time'] ?>s</td>
            </tr>
            <?php endforeach; ?>
        </table>

        <h2> Ranking por Eficiencia</h2>
        <table>
            <tr><th>#</th><th>Jugador</th><th>Eficiencia</th></tr>
            <?php foreach ($rankingEficiencia as $i => $r): ?>
            <tr>
                <td><?= $i+1 ?></td>
                <td><?= $r['username'] ?></td>
                <td><?= $r['best_eff'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

</body>
</html>
