<?php
session_start();

/* Seguridad: solo admin */
if (!isset($_SESSION['username']) || $_SESSION['rol'] !== 'admin') {
    header("Location: /SUVA-LOGIN/dashboard.php");
    exit();
}

require "../conexion.php";

/* ✅ Validación correcta */
if (
    empty($_POST['area']) ||
    empty($_POST['actividad']) ||
    empty($_POST['descripcion']) ||
    empty($_POST['competencia_id']) ||
    empty($_POST['tipo'])
) {
    header("Location: /SUVA-LOGIN/admin/crear-actividad.php");
    exit();
}

/* ✅ Datos */
$area = $_POST['area'];
$actividad = $_POST['actividad'];
$descripcion = $_POST['descripcion'];
$competencia_id = (int) $_POST['competencia_id'];
$tipo = $_POST['tipo'];

/* ✅ Insertar actividad */
$sql = "
INSERT INTO actividades (area, actividad, descripcion, competencia_id, tipo)
VALUES (?, ?, ?, ?, ?)
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Error SQL: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "sssis",
    $area,
    $actividad,
    $descripcion,
    $competencia_id,
    $tipo
);

mysqli_stmt_execute($stmt);

/* ✅ Obtener ID de la actividad creada */
$actividad_id = mysqli_insert_id($conn);

/* ✅ Redirección según tipo */
if ($tipo === 'opcion_multiple') {
    header("Location: /SUVA-LOGIN/admin/crear-opciones.php?id=$actividad_id");
} else {
    header("Location: /SUVA-LOGIN/admin/admin.php");
}

exit();