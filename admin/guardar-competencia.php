<?php
session_start();

/* 🔐 Seguridad: solo admin */
($_POST['curso_id'])if (!isset($_SESSION['username']) || $_SESSION['rol'] !== 'admin') {
) {
    header("Location: /SUVA-LOGIN/admin/crear-competencia.php");
    exit();
}

/* ✅ Datos */
$nombre = $_POST['nombre'];
$curso_id = (int) $_POST['curso_id'];

/* ✅ Insertar competencia ASIGNADA AL CURSO */
$sql = "INSERT INTO competencias (nombre, curso_id)
        VALUES (?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Error SQL: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "si",
    $nombre,
    $curso_id
);

mysqli_stmt_execute($stmt);

/* ✅ Redirección */
header("Location: /SUVA-LOGIN/admin/competencias.php");
exit();

    header("Location: /SUVA-LOGIN/dashboard.php");
    exit();
}

require "../conexion.php";

/* ✅ Validación */
if (
    empty($_POST['nombre']) ||
    empty($_POST['curso_id'])
) 