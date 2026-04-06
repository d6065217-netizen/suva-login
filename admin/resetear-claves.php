<?php
session_start();

/* 🔐 SOLO ADMIN */
if (!isset($_SESSION['username']) || $_SESSION['rol'] !== 'admin') {
    die("Acceso denegado");
}

require "../conexion.php";

echo "<h2>Hash de contraseñas generadas</h2>";
echo "<p><em>Las contraseñas se generan internamente y se guardan encriptadas.</em></p>";

$res = mysqli_query(
    $conn,
    "SELECT id, nombre_completo FROM usuarios WHERE rol = 'estudiante'"
);

$contador = 2;

while ($u = mysqli_fetch_assoc($res)) {

    $nombreCompleto = trim($u['nombre_completo']);
    $partes = preg_split('/\s+/', $nombreCompleto);

    $inicial = strtoupper(substr($partes[0], 0, 1));
    $apellido = strtolower($partes[1] ?? '');

    /* 📌 CONTRASEÑA INTERNA (NO SE MUESTRA) */
    $passwordPlano = $inicial . $apellido . $contador;

    /* 🔐 HASH SEGURO */
    $passwordHash = password_hash($passwordPlano, PASSWORD_DEFAULT);

    /* GUARDAR HASH */
    mysqli_query(
        $conn,
        "UPDATE usuarios SET password = '" . mysqli_real_escape_string($conn, $passwordHash) . "'
         WHERE id = {$u['id']}"
    );

    /* ✅ MOSTRAR SOLO EL HASH */
    echo "<strong>{$nombreCompleto}</strong><br>";
    echo "Hash: <code>{$passwordHash}</code><br><br>";

    $contador++;
}

echo "<hr><strong>✅ Contraseñas generadas y guardadas de forma segura</strong>";