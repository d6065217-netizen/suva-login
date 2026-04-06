<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['rol'] !== 'admin') {
    header("Location: /SUVA-LOGIN/dashboard.php");
    exit();
}

require "../conexion.php";

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // ⚠️ Primero eliminar competencias asociadas
    mysqli_query($conn, "DELETE FROM competencias WHERE curso_id = $id");

    // ✅ Luego eliminar el curso
    mysqli_query($conn, "DELETE FROM cursos WHERE id = $id");
}

header("Location: cursos.php");
exit();