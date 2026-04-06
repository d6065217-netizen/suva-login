<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

require "../conexion.php";

$actividad_id = (int)($_GET['id'] ?? 0);
$usuario = $_SESSION['username'];

/* Obtener actividad */
$stmt = mysqli_prepare(
    $conn,
    "SELECT actividad, descripcion, tipo
     FROM actividades
     WHERE id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $actividad_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($res) === 0) {
    die("Actividad no encontrada");
}

$actividad = mysqli_fetch_assoc($res);

/* Redirigir según tipo */
if ($actividad['tipo'] === 'escrita') {
    include "actividad-escrita.php";
} elseif ($actividad['tipo'] === 'opcion_multiple') {
    include "actividad-opcion.php";
} else {
    die("Tipo de actividad no válido");
}