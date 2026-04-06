<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['rol'] !== 'admin') {
    header("Location: /SUVA-LOGIN/dashboard.php");
    exit();
}

require "../conexion.php";

/* Competencias disponibles */
$competencias = mysqli_query(
    $conn,
    "SELECT co.id, co.nombre, cu.nombre AS curso
     FROM competencias co
     JOIN cursos cu ON co.curso_id = cu.id
     ORDER BY cu.nombre, co.nombre"
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Crear Actividad</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="/SUVA-LOGIN/styles-dashboard.css">
</head>
<body>

<main class="content">

    <div class="admin-back">
        <a href="/SUVA-LOGIN/admin/admin.php" class="admin-back-link">
            ⬅ Panel Admin
        </a>
    </div>

    <div class="admin-card">
        <h1>➕ Nueva Actividad</h1>

        <form method="post" action="guardar-actividad.php">

            <label>Área</label>
            <select name="area" required>
                <option value="">Seleccione un área</option>
                <option>Lengua Castellana</option>
                <option>Matemáticas</option>
                <option>Ciencias Sociales</option>
                <option>Ciencias Naturales</option>
                <option>Inglés</option>
                <option>Pedagogía</option>
            </select>

            <label>Nombre de la actividad</label>
            <input type="text" name="actividad" required>

            <label>Descripción / Enunciado</label>
            <textarea name="descripcion" rows="4" required></textarea>

            <label>Competencia (tema)</label>
            <select name="competencia_id" required>
                <option value="">Seleccione una competencia</option>
                <?php while ($c = mysqli_fetch_assoc($competencias)): ?>
                    <option value="<?= $c['id'] ?>">
                        <?= htmlspecialchars($c['nombre']) ?> — <?= htmlspecialchars($c['curso']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Tipo de actividad</label>
            <select name="tipo" required>
                <option value="escrita">✍️ Escrita</option>
                <option value="opcion_multiple">✅ Opción múltiple</option>
            </select>

            <button type="submit" class="admin-btn">
                Crear actividad
            </button>

        </form>
    </div>

</main>

</body>
</html>