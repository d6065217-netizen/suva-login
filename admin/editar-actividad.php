<?php<?php (int) ($_GET['id'] ?? 0);

/* Actividad actual */
$res = mysqli_query(
    $conn,
    "SELECT * FROM actividades WHERE id = $id"
);
$actividad = mysqli_fetch_assoc($res);

if (!$actividad) {
    die("Actividad no encontrada");
}

/* Competencias */
$competencias = mysqli_query(
    $conn,
    "SELECT co.id, co.nombre, cu.nombre AS curso
     FROM competencias co
     JOIN cursos cu ON co.curso_id = cu.id"
);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar actividad</title>
/SUVA-LOGIN/styles-dashboard.css
</head>

<body>
<main class="content">
<div class="admin-card">
<h1>✏️ Editar Actividad</h1>

<form method="post" action="actualizar-actividad.php">
    <input type="hidden" name="id" value="<?= $actividad['id'] ?>">

    <label>Área</label>
    <select name="area">
        <option <?= $actividad['area']=='Lengua Castellana'?'selected':'' ?>>Lengua Castellana</option>
        <option <?= $actividad['area']=='Matemáticas'?'selected':'' ?>>Matemáticas</option>
        <option <?= $actividad['area']=='Ciencias Sociales'?'selected':'' ?>>Ciencias Sociales</option>
        <option <?= $actividad['area']=='Ciencias Naturales'?'selected':'' ?>>Ciencias Naturales</option>
        <option <?= $actividad['area']=='Inglés'?'selected':'' ?>>Inglés</option>
        <option <?= $actividad['area']=='Pedagogía'?'selected':'' ?>>Pedagogía</option>
    </select>

    <label>Actividad</label>
    <input type="text" name="actividad" value="<?= htmlspecialchars($actividad['actividad']) ?>">

    <label>Competencia</label>
    <select name="competencia_id">
        <?php while ($c = mysqli_fetch_assoc($competencias)): ?>
            <option value="<?= $c['id'] ?>"
                <?= $c['id']==$actividad['competencia_id']?'selected':'' ?>>
                <?= htmlspecialchars($c['nombre']) ?> — <?= $c['curso'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Fecha</label>
    <input type="date" name="fecha" value="<?= $actividad['fecha'] ?>">

    <button type="submit">Guardar cambios</button>
</form>
</div>
</main>
</body>
</html>

session_start();

if (!isset($_SESSION['username']) || $_SESSION['rol'] !== 'admin') {
    header("Location: /SUVA-LOGIN/dashboard.php");
    exit();
}

require "../conexion.php";

