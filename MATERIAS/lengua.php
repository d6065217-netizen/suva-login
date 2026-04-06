<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

// Página actual para el sidebar
$currentPage = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SUVA | Lengua Castellana</title>

    <!-- CSS GENERAL -->
    <link rel="stylesheet" href="../styles-dashboard.css">
    <!-- CSS ESPECÍFICO (opcional) -->
    <link rel="stylesheet" href="styles-lengua.css">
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
        <div class="user-text">
            <span class="user-name"><?= htmlspecialchars($_SESSION['nombre']) ?></span>
            <span class="user-links">
                <a href="../mi-perfil.php">Mi Perfil</a> |
                <a href="../logout.php">Cerrar sesión</a>
            </span>
        </div>
        <img src="../user.png" class="user-avatar" alt="Usuario">
    </div>
</header>

<div class="overlay" onclick="toggleMenu()"></div>

<!-- LAYOUT -->
<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <ul>
            <li class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
                <a href="../dashboard.php">🏠 Inicio</a>
            </li>

            <li class="<?= $currentPage === 'areas.php' ? 'active' : '' ?>">
                <a href="../areas.php">📚 Áreas de Repaso</a>
            </li>

            <li class="<?= $currentPage === 'mis-actividades.php' ? 'active' : '' ?>">
                <a href="../mis-actividades.php">✅ Mis Actividades</a>
            </li>

            <li class="<?= $currentPage === 'progreso.php' ? 'active' : '' ?>">
                <a href="../progreso.php">📊 Progreso</a>
            </li>

            <li class="<?= $currentPage === 'documentos.php' ? 'active' : '' ?>">
                <a href="../documentos.php">📄 Documentos</a>
            </li>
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

        <h1>Lengua Castellana</h1>
        <p class="subtitle">
            Actividades para fortalecer la lectura, la escritura
            y la comprensión del lenguaje.
        </p>

        <!-- GRID DE TEMAS -->
        <div class="activities-grid">

            <!-- Comprensión Lectora -->
            <div class="activity-card">
                <h3>Comprensión Lectora</h3>
                <p>Análisis, interpretación y comprensión de textos.</p>
                <a href="actividades-area.php?area=Lengua%20Castellana&competencia=Comprensión%20Lectora"
                   class="activity-btn">
                    Empezar
                </a>
            </div>

            <!-- Producción de Textos -->
            <div class="activity-card">
                <h3>Producción de Textos</h3>
                <p>Redacción, coherencia y estructura textual.</p>
                <a href="actividades-area.php?area=Lengua%20Castellana&competencia=Producción%20de%20Textos"
                   class="activity-btn">
                    Empezar
                </a>
            </div>

            <!-- Ortografía -->
            <div class="activity-card">
                <h3>Ortografía</h3>
                <p>Uso correcto de las normas ortográficas.</p>
                <a href="actividades-area.php?area=Lengua%20Castellana&competencia=Ortografía"
                   class="activity-btn">
                    Empezar
                </a>
            </div>

        </div>

        <!-- VOLVER -->
        <div class="back-area">
            <a href="../areas.php">← Volver a Áreas de Repaso</a>
        </div>

    </main>
</div>

<!-- FOOTER -->
<footer class="footer">
    © 2026 SUVA
</footer>

<!-- JS SIDEBAR -->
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