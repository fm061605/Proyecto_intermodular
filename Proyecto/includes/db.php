<?php

if (basename(__FILE__) == basename($_SERVER['PHP_SELF'])) {
    header("Location: index.php");
    exit;
}

$host = "localhost";
$user = "adminsql";
$pass = "N0s3qu3P0Ner"; 
$dbname = "project_ekans";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
