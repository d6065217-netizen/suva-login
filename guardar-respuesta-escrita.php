<?php
session_start();
require "../conexion.php";

$actividad_id = (int)$_POST['actividad_id'];
$usuario = $_SESSION['username'];
$respuesta = $_POST['respuesta'];

mysqli_query(
    $conn,
    "INSERT INTO respuestas_actividad (actividad_id, usuario, respuesta)
     VALUES ($actividad_id, '$usuario', '$respuesta')
     ON DUPLICATE KEY UPDATE respuesta = '$respuesta'"
);

/* Marcar completada */
mysqli_query(
    $conn,
    "INSERT INTO actividad_usuario (actividad_id, usuario, estado)
     VALUES ($actividad_id, '$usuario', 'completada')
     ON DUPLICATE KEY UPDATE estado='completada'"
);

header("Location: ../progreso.php");
exit();