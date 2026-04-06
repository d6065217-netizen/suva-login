<?php
session_start();
require "../conexion.php";

$actividad_id = (int)$_POST['actividad_id'];
$usuario = $_SESSION['username'];

foreach ($_POST['respuesta'] as $pregunta_id => $opcion_id) {
    mysqli_query(
        $conn,
        "INSERT INTO respuestas_opcion (pregunta_id, usuario, opcion_id)
         VALUES ($pregunta_id, '$usuario', $opcion_id)"
    );
}

/* Marcar completada */
mysqli_query(
    $conn,
    "INSERT INTO actividad_usuario (actividad_id, usuario, estado)
     VALUES ($actividad_id, '$usuario', 'completada')
     ON DUPLICATE KEY UPDATE estado='completada'"
);

header("Location: ../progreso.php");
exit();