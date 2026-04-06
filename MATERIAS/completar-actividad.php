<?php
session_start();
require "../conexion.php";

if (!isset($_SESSION['username']) || empty($_POST['actividad_id'])) {
    header("Location: ../areas.php");
    exit();
}

$actividad_id = (int) $_POST['actividad_id'];
$usuario = $_SESSION['username'];

/* Insertar o actualizar estado */
$sql = "
INSERT INTO actividad_usuario (actividad_id, usuario, estado)
VALUES (?, ?, 'completada')
ON DUPLICATE KEY UPDATE estado = 'completada'
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "is", $actividad_id, $usuario);
mysqli_stmt_execute($stmt);

/* Volver a la página anterior */
header("Location: " . $_SERVER['HTTP_REFERER']);
exit();