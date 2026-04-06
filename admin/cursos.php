<?php
session_start();

/* Seguridad: solo admin/docente */
if (!isset($_SESSION['username']) || $_SESSION['rol'] !== 'admin') {
    header("Location: /SUVA-LOGIN/dashboard.php");
    exit();
}

require "../conexion.php";

/* Guardar curso */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $docente = $_SESSION['username'];

    if ($nombre !== "") {
        mysqli_query(
            $conn,
            "INSERT INTO cursos (nombre, docente)
             VALUES ('$nombre', '$docente')"
        );
    }
}

/* Consultar cursos */
$res = mysqli_query($conn, "SELECT * FROM cursos ORDER BY nombre ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cursos | Panel Docente</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/SUVA-LOGIN/styles-dashboard.css">
</head>

<body class="admin-page">

<main class="content">

    <div class="admin-card admin-panel">

        <h1>📘 Cursos</h1>
        <p class="subtitle">Gestión de cursos académicos</p>

        <!-- FORMULARIO CREAR CURSO -->
        <form method="post" class="form-group" style="max-width:400px;">
            <label>Nombre del curso</label>
            <input 
                type="text" 
                name="nombre" 
                placeholder="Ej: 6° Matemáticas" 
                required
            >
            <button type="submit" class="admin-btn">
                Crear curso
            </button>
        </form>

        <!-- LISTA DE CURSOS -->
   
<table class="admin-table">
    <tr>
        <th>Curso</th>
        <th>Docente</th>
        <th>Acción</th>
    </tr>

    <?php while ($c = mysqli_fetch_assoc($res)): ?>
    <tr>
        <td><?= htmlspecialchars($c['nombre']) ?></td>
        <td><?= htmlspecialchars($c['docente']) ?></td>
        <td>
            eliminar-curso.php
                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                <button type="submit" onclick="return confirm('¿Eliminar este curso?')">
                    🗑 Eliminar
                </button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>


        <!-- VOLVER -->
        <div class="admin-actions" style="margin-top:30px;">
            <a href="/SUVA-LOGIN/admin/admin.php" class="admin-link secondary">
                ← Volver al Panel Docente
            </a>
        </div>

    </div>

</main>

</body>
</html>