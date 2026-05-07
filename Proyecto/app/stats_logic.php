<?php
require '/var/www/html/includes/session.php';
require '/var/www/html/includes/db.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    header('Location: /index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $score = intval($_POST['score']);
    $time = $_POST['time']; // formato m:ss
    list($m, $s) = array_map('intval', explode(':', $time));
    $seconds = $m * 60 + $s;
    $eff = ($seconds > 0) ? round($score / $seconds, 4) : 0;

    $stmt = $conn->prepare(
        "INSERT INTO stats (user_id, puntuacion, tiempo, eficiencia) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("iiid", $user_id, $score, $seconds, $eff);
    $stmt->execute();
    $stmt->close();

    echo "OK";
    exit;
}

$q1 = "SELECT u.username, COALESCE(MAX(s.puntuacion),0) AS best_score
       FROM users u
       LEFT JOIN stats s ON u.id = s.user_id
       GROUP BY u.id
       ORDER BY best_score DESC";
$rankingPuntuacion = $conn->query($q1)->fetch_all(MYSQLI_ASSOC);

$q2 = "SELECT u.username, COALESCE(MAX(s.tiempo),0) AS best_time
       FROM users u
       LEFT JOIN stats s ON u.id = s.user_id
       GROUP BY u.id
       ORDER BY best_time DESC";
$rankingTiempo = $conn->query($q2)->fetch_all(MYSQLI_ASSOC);

$q3 = "SELECT u.username, COALESCE(MAX(s.eficiencia),0) AS best_eff
       FROM users u
       LEFT JOIN stats s ON u.id = s.user_id
       GROUP BY u.id
       ORDER BY best_eff DESC";
$rankingEficiencia = $conn->query($q3)->fetch_all(MYSQLI_ASSOC);

$q4 = "SELECT puntuacion, tiempo, eficiencia, created_at
       FROM stats
       WHERE user_id = ?
       ORDER BY id DESC";
$stmt = $conn->prepare($q4);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$personales = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
