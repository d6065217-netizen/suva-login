<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['rol'] !== 'admin') {
    die("Acceso denegado");
}

require "../conexion.php";

if (
    empty($_POST['id']) ||
    empty($_POST['area']) ||
    empty($_POST['actividad']) ||
    empty($_POST['competencia_id']) ||
    empty($_POST['fecha'])
) {
    header("Location: admin.php");
    exit();
}

$sql = "UPDATE actividades
        SET area = ?, actividad = ?, competencia_id = ?, fecha = ?
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssisi",
    $_POST['area'],
    $_POST['actividad'],
    $_POST['competencia_id'],
    $_POST['fecha'],
    $_POST['id']
);

mysqli_stmt_execute($stmt);

header("Location: admin.php");
exit();