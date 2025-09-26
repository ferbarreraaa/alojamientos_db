<?php
include '../includes/db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$alojamiento_id = $_GET['id'];
$usuario_id = $_SESSION['user_id'];

$sql = "INSERT INTO usuario_alojamientos (usuario_id, alojamiento_id) VALUES ('$usuario_id', '$alojamiento_id')";
mysqli_query($conn, $sql);
header("Location: mi_cuenta.php");
