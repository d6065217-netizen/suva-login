<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: /SUVA-LOGIN/index.php");
    exit();
}
require "conexion.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Actividades | SUVA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/SUVA-LOGIN/styles-dashboard.css">
</head>

<!-- ✅ Clase específica para ajustar SOLO esta página -->
<body class="mis-actividades">

<script>
function toggleMenu() {
    document.querySelector('.sidebar').classList.toggle('open');
    document.querySelector('.overlay').classList.toggle('show');
}
</script>

<header class="header">
    <div class="header-left">
        <div class="hamburger" onclick="toggleMenu()">
            <span></span><span></span><span></span>
        </div>
        <img src="/SUVA-LOGIN/logo.png" class="logo" alt="SUVA">
    </div>

    <div class="header-right">
        <div class="user-text">
            <span class="user-name"><?= $_SESSION['nombre']; ?></span>
            <span class="user-links">
                <a href="/SUVA-LOGIN/perfil.php">Mi Perfil</a> |
                <a href="/SUVA-LOGIN/logout.php">Cerrar sesión</a>
            </span>
        </div>
        <img src="/SUVA-LOGIN/user.png" class="user-avatar" alt="Usuario">
    </div>
</header>

<div class="overlay" onclick="toggleMenu()"></div>

<div class="layout">

    <!-- ✅ SIDEBAR COMPLETA -->
<?php
// Página actual (dashboard.php, areas.php, etc.)
$currentPage = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
?>

<aside class="sidebar">
    <ul>
        <li class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
            <a href="dashboard.php">🏠 Inicio</a>
        </li>

        <li class="<?= $currentPage === 'areas.php' ? 'active' : '' ?>">
            <a href="areas.php">📚 Áreas de Repaso</a>
        </li>

        <li class="<?= $currentPage === 'mis-actividades.php' ? 'active' : '' ?>">
            <a href="mis-actividades.php">✅ Mis Actividades</a>
        </li>

        <li class="<?= $currentPage === 'progreso.php' ? 'active' : '' ?>">
            <a href="progreso.php">📊 Progreso</a>
        </li>

        <li class="<?= $currentPage === 'documentos.php' ? 'active' : '' ?>">
            <a href="documentos.php">📄 Documentos</a>
        </li>
    </ul>

    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
        <div class="action">
            <a href="/SUVA-LOGIN/admin/admin.php" class="admin-link">
                👨‍🏫 Ir al Panel Docente
            </a>
        </div>
    <?php endif; ?>
</aside>

    <main class="content">
        <h1>Mis Actividades</h1>
        <p class="subtitle">Actividades asignadas y su estado</p>

        <!-- ✅ Botón SOLO para admin -->
        <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
            <div class="action">
                <a href="/SUVA-LOGIN/admin/crear-actividad.php" class="admin-link">
                    ➕ Agregar actividad
                </a>
            </div>
        <?php endif; ?>

        <div class="cards">
            <?php
            $res = mysqli_query($conn, "SELECT * FROM actividades ORDER BY fecha DESC");
            if (mysqli_num_rows($res) === 0) {
                echo "<p>No hay actividades registradas.</p>";
            }
            while ($a = mysqli_fetch_assoc($res)) {
                echo "
                <div class='card'>
                    <h3>{$a['area']}</h3>
                    <p>{$a['actividad']}</p>
                    <p><strong>Estado:</strong> {$a['estado']}</p>
                    <p><strong>Fecha:</strong> {$a['fecha']}</p>
                </div>";
            }
            ?>
        </div>
    </main>
</div>

<footer class="footer">© 2026 SUVA</footer>

</body>
</html>