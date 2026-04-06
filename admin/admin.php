<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

session_start();

if (!isset($_SESSION['username']) || $_SESSION['rol'] !== 'admin') {
    header("Location: /SUVA-LOGIN/dashboard.php");
    exit();
}

require "../conexion.php";

/*
  ✅ Actividades → Competencias → Cursos
  ✅ Modelo correcto
*/
$res = mysqli_query(
    $conn,
    "SELECT 
        a.id,
        a.area,
        a.actividad,
        a.estado,
        a.fecha,
        co.nombre AS competencia,
        cu.nombre AS curso
     FROM actividades a
     JOIN competencias co ON a.competencia_id = co.id
     JOIN cursos cu ON co.curso_id = cu.id
     ORDER BY a.fecha DESC"
);

if (!$res) {
    die("Error cargando actividades: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Docente | SUVA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/SUVA-LOGIN/styles-dashboard.css">
</head>

<body class="admin-page">

<main class="content">

    <div class="admin-card admin-panel">

        <h1>Panel Docente</h1>
        <p class="subtitle">Gestión académica y actividades</p>

        <!-- BOTONES -->
        <div class="admin-actions">

            <a href="/SUVA-LOGIN/dashboard.php" class="admin-link secondary">
                ← Volver al Dashboard
            </a>

            <a href="/SUVA-LOGIN/admin/cursos.php" class="admin-link">
                📘 Cursos
            </a>

            <a href="/SUVA-LOGIN/admin/competencias.php" class="admin-link">
                🎯 Competencias
            </a>

            <a href="/SUVA-LOGIN/admin/crear-actividad.php" class="admin-link">
                ➕ Crear actividad
            </a>

            <a href="/SUVA-LOGIN/admin/subir-documento.php" class="admin-link">
                📄 Subir documento
            </a>

        </div>

        <!-- TABLA -->
        <div class="table-responsive">
    <table class="admin-table">
            <tr>
                <th>Área</th>
                <th>Actividad</th>
                <th>Competencia</th>
                <th>Curso</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
            </table>
</div>

            <?php while ($a = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><?= htmlspecialchars($a['area']) ?></td>
                <td><?= htmlspecialchars($a['actividad']) ?></td>
                <td><?= htmlspecialchars($a['competencia']) ?></td>
                <td><?= htmlspecialchars($a['curso']) ?></td>
                <td><?= htmlspecialchars($a['estado']) ?></td>
                <td>
                    <form method="post" action="cambiar-estado.php" class="estado-form">
                        <input type="hidden" name="id" value="<?= $a['id'] ?>">
                        <select name="estado">
                            <option value="pendiente" <?= $a['estado']=='pendiente'?'selected':'' ?>>Pendiente</option>
                            <option value="completada" <?= $a['estado']=='completada'?'selected':'' ?>>Completada</option>
                        </select>
                        <button type="submit">Guardar</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

    </div>

</main>

</body>
</html>