<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['rol'] !== 'admin') {
    die("Acceso denegado");
}

require "../conexion.php";

if (empty($_POST['id'])) {
    header("Location: admin.php");
    exit();
}

$id = (int) $_POST['id'];

/* ✅ Borrado seguro */
$sql = "DELETE FROM actividades WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Error SQL: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: admin.php");
exit();