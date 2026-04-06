<?php
session_start();

/* Seguridad: solo admin/docente */
if (!isset($_SESSION['username']) || $_SESSION['rol'] !== 'admin') {
    header("Location: /SUVA-LOGIN/dashboard.php");
    exit();
}

require "../conexion.php";

/* Guardar competencia */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $curso_id = intval($_POST['curso_id']);

    if ($nombre !== "" && $curso_id > 0) {
        mysqli_query(
            $conn,
            "INSERT INTO competencias (nombre, curso_id)
             VALUES ('$nombre', $curso_id)"
        );
    }
}

/* Consultar cursos */
$cursos = mysqli_query($conn, "SELECT * FROM cursos ORDER BY nombre ASC");

/* Consultar competencias */
$competencias = mysqli_query(
    $conn,
    "SELECT competencias.nombre AS competencia,
            cursos.nombre AS curso
     FROM competencias
     JOIN cursos ON competencias.curso_id = cursos.id
     ORDER BY cursos.nombre, competencias.nombre"
);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Competencias | Panel Docente</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/SUVA-LOGIN/styles-dashboard.css">
</head>

<body class="admin-page">

<main class="content">

    <div class="admin-card admin-panel">

        <h1>🎯 Competencias</h1>
        <p class="subtitle">Gestión de competencias por curso</p>

        <!-- FORMULARIO AGREGAR COMPETENCIA -->
        <form method="post" class="form-group" style="max-width:500px;">
            <label>Nombre de la competencia</label>
            <input
                type="text"
                name="nombre"
                placeholder="Ej: Resolución de problemas"
                required
            >

            <label>Curso</label>
            <select name="curso_id" required>
                <option value="">Seleccione un curso</option>
                <?php while ($c = mysqli_fetch_assoc($cursos)): ?>
                    <option value="<?= $c['id'] ?>">
                        <?= htmlspecialchars($c['nombre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <button type="submit" class="admin-btn">
                Agregar competencia
            </button>
        </form>

        <!-- LISTADO DE COMPETENCIAS -->
       <table class="admin-table">
    <tr>
        <th>Competencia</th>
        <th>Curso</th>
        <th>Acción</th>
    </tr>

    <?php while ($co = mysqli_fetch_assoc($competencias)): ?>
    <tr>
        <td><?= htmlspecialchars($co['competencia']) ?></td>
        <td><?= htmlspecialchars($co['curso']) ?></td>
        <td>
            <form method="post" action="eliminar-competencia.php">
                <input type="hidden" name="id" value="<?= $co['id'] ?>">
                <button type="submit" onclick="return confirm('¿Eliminar competencia?')">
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