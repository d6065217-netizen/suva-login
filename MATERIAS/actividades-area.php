<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

require "../conexion.php";

// Parámetros recibidos
$area = $_GET['area'] ?? '';
$competencia = $_GET['competencia'] ?? '';

// Página actual (para sidebar)
$currentPage = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Usuario y curso
$usuario = $_SESSION['username'];
$resCurso = mysqli_query(
    $conn,
    "SELECT curso_id FROM usuarios WHERE username = '$usuario'"
);
$curso_id = mysqli_fetch_assoc($resCurso)['curso_id'];

// Actividades del tema
$sql = "
SELECT a.id, a.actividad, a.fecha
FROM actividades a
JOIN competencias c ON a.competencia_id = c.id
WHERE a.area = ?
  AND c.nombre = ?
  AND c.curso_id = ?
ORDER BY a.fecha ASC
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ssi", $area, $competencia, $curso_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($competencia) ?> | SUVA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles-dashboard.css">
</head>
<body>

<!-- HEADER -->
<header class="header">
    <div class="header-left">
        <div class="hamburger" onclick="toggleMenu()">
            <span></span><span></span><span></span>
        </div>
        <img src="../logo.png" class="logo" alt="SUVA">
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
            <li><a href="../dashboard.php">🏠 Inicio</a></li>
            <li><a href="../areas.php">📚 Áreas de Repaso</a></li>
            <li><a href="../mis-actividades.php">✅ Mis Actividades</a></li>
            <li><a href="../progreso.php">📊 Progreso</a></li>
            <li><a href="../documentos.php">📄 Documentos</a></li>
        </ul>

        <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
            <div class="action">
                <a href="../admin/admin.php" class="admin-link">
                    👨‍🏫 Ir al Panel Docente
                </a>
            </div>
        <?php endif; ?>
    </aside>

    <!-- CONTENIDO -->
    <main class="content">

        <h1><?= htmlspecialchars($competencia) ?></h1>
        <p class="subtitle"><?= htmlspecialchars($area) ?></p>

        <?php if (mysqli_num_rows($res) === 0): ?>
            <p>No hay actividades registradas para este tema.</p>
        <?php else: ?>
            <div class="activities-grid">
                <?php while ($a = mysqli_fetch_assoc($res)): ?>

                    <?php
                    // Estado del estudiante para esta actividad
                    $stmtEstado = mysqli_prepare(
                        $conn,
                        "SELECT estado FROM actividad_usuario
                         WHERE actividad_id = ? AND usuario = ?"
                    );
                    mysqli_stmt_bind_param($stmtEstado, "is", $a['id'], $usuario);
                    mysqli_stmt_execute($stmtEstado);
                    $resEstado = mysqli_stmt_get_result($stmtEstado);
                    $rowEstado = mysqli_fetch_assoc($resEstado);
                    $estado = $rowEstado['estado'] ?? 'pendiente';
                    ?>

                    <div class="activity-card">
                        <h3><?= htmlspecialchars($a['actividad']) ?></h3>
                        <p><strong>Fecha:</strong> <?= htmlspecialchars($a['fecha']) ?></p>

                        <?php if ($estado === 'completada'): ?>
                            <span class="estado completada">✔ Completada</span>
                        <?php else: ?>
                            <form method="post" action="completar-actividad.php">
                                <input type="hidden" name="actividad_id" value="<?= $a['id'] ?>">
                                <button type="submit" class="activity-btn">
                                    ✅ Marcar como completada
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>

                <?php endwhile; ?>
            </div>
        <?php endif; ?>

        <!-- VOLVER -->
        <div class="back-area">
            <a href="../areas.php">← Volver a Áreas de Repaso</a>
        </div>

    </main>
</div>

<script>
function toggleMenu() {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.querySelector('.overlay');
    if (!sidebar || !overlay) return;
    sidebar.classList.toggle('open');
    overlay.classList.toggle('show');
}
</script>

</body>
</html>