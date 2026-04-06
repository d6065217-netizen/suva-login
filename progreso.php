<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

require "conexion.php";

$usuario = $_SESSION['username'];

/* ✅ Obtener curso del estudiante (VALIDADO) */
$stmtCurso = mysqli_prepare(
    $conn,
    "SELECT curso_id FROM usuarios WHERE username = ?"
);
mysqli_stmt_bind_param($stmtCurso, "s", $usuario);
mysqli_stmt_execute($stmtCurso);
$resCurso = mysqli_stmt_get_result($stmtCurso);

if (!$resCurso || mysqli_num_rows($resCurso) === 0) {
    die("Error: el usuario no tiene curso asignado.");
}

$rowCurso = mysqli_fetch_assoc($resCurso);
$curso_id = (int) $rowCurso['curso_id'];

if ($curso_id === 0) {
    die("Error: curso inválido.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Progreso | SUVA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles-dashboard.css">
</head>
<body>

<!-- HEADER -->
<header class="header">
    <div class="header-left">
        <div class="hamburger" onclick="toggleMenu()">
            <span></span><span></span><span></span>
        </div>
        <img src="logo.png" class="logo" alt="SUVA">
    </div>
    <div class="header-right">
        <span class="user-name"><?= htmlspecialchars($_SESSION['nombre']) ?></span>
    </div>
</header>

<div class="overlay" onclick="toggleMenu()"></div>

<div class="layout">

<!-- SIDEBAR -->
<aside class="sidebar">
    <ul>
        <li><a href="dashboard.php">🏠 Inicio</a></li>
        <li><a href="areas.php">📚 Áreas de Repaso</a></li>
        <li><a href="mis-actividades.php">✅ Mis Actividades</a></li>
        <li class="active"><a href="progreso.php">📊 Progreso</a></li>
        <li><a href="documentos.php">📄 Documentos</a></li>
    </ul>

    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
        <div class="action">
            <a href="admin/admin.php" class="admin-link">
                👨‍🏫 Ir al Panel Docente
            </a>
        </div>
    <?php endif; ?>
</aside>

<!-- CONTENIDO -->
<main class="content">

    <h1>📊 Mi Progreso</h1>
<p class="subtitle">Seguimiento de tu avance por áreas.</p>

<?php
/* =========================
   PROGRESO POR ÁREA
========================= */

/* Obtener áreas del curso */
$stmtAreas = mysqli_prepare(
    $conn,
    "SELECT DISTINCT a.area
     FROM actividades a
     JOIN competencias c ON a.competencia_id = c.id
     WHERE c.curso_id = ?"
);
mysqli_stmt_bind_param($stmtAreas, "i", $curso_id);
mysqli_stmt_execute($stmtAreas);
$resAreas = mysqli_stmt_get_result($stmtAreas);

if (!$resAreas || mysqli_num_rows($resAreas) === 0): ?>

    <p>No hay actividades registradas para tu curso.</p>

<?php else: ?>

    <div class="activities-grid">

    <?php while ($row = mysqli_fetch_assoc($resAreas)):

        $area = $row['area'];

        /* Total de actividades del área */
        $stmtTotal = mysqli_prepare(
            $conn,
            "SELECT COUNT(*) AS total
             FROM actividades a
             JOIN competencias c ON a.competencia_id = c.id
             WHERE c.curso_id = ?
               AND a.area = ?"
        );
        mysqli_stmt_bind_param($stmtTotal, "is", $curso_id, $area);
        mysqli_stmt_execute($stmtTotal);
        $total = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtTotal))['total'];

        /* Actividades completadas del área */
        $stmtDone = mysqli_prepare(
            $conn,
            "SELECT COUNT(*) AS completadas
             FROM actividad_usuario au
             JOIN actividades a ON au.actividad_id = a.id
             JOIN competencias c ON a.competencia_id = c.id
             WHERE au.usuario = ?
               AND au.estado = 'completada'
               AND c.curso_id = ?
               AND a.area = ?"
        );
        mysqli_stmt_bind_param($stmtDone, "sis", $usuario, $curso_id, $area);
        mysqli_stmt_execute($stmtDone);
        $done = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtDone))['completadas'];

        $porcentaje = ($total > 0) ? round(($done / $total) * 100) : 0;
    ?>

        <div class="activity-card">
            <h3><?= htmlspecialchars($area) ?></h3>

            <div class="progress-bar">
                <div class="progress-fill" style="width: <?= $porcentaje ?>%"></div>
            </div>

            <p><?= $porcentaje ?>% completado (<?= $done ?> / <?= $total ?>)</p>
        </div>

    <?php endwhile; ?>

    </div>

<?php endif; ?>
</main>
</div>

<script>
function toggleMenu() {
    document.querySelector('.sidebar').classList.toggle('open');
    document.querySelector('.overlay').classList.toggle('show');
}
</script>

</body>
</html>