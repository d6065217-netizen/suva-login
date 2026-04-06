<h1><?= htmlspecialchars($actividad['actividad']) ?></h1>
<p class="subtitle"><?= nl2br(htmlspecialchars($actividad['descripcion'])) ?></p>

<form method="post" action="guardar-respuesta-opcion.php">

<?php
$resPreg = mysqli_query(
    $conn,
    "SELECT * FROM preguntas WHERE actividad_id = $actividad_id"
);

while ($p = mysqli_fetch_assoc($resPreg)):
?>

    <p><strong><?= htmlspecialchars($p['pregunta']) ?></strong></p>

    <?php
    $resOpc = mysqli_query(
        $conn,
        "SELECT * FROM opciones WHERE pregunta_id = {$p['id']}"
    );
    while ($o = mysqli_fetch_assoc($resOpc)):
    ?>
        <label>
            <input type="radio"
                   name="respuesta[<?= $p['id'] ?>]"
                   value="<?= $o['id'] ?>" required>
            <?= htmlspecialchars($o['texto']) ?>
        </label><br>
    <?php endwhile; ?>

    <br>

<?php endwhile; ?>

<input type="hidden" name="actividad_id" value="<?= $actividad_id ?>">

<button type="submit" class="activity-btn">
    Enviar respuestas
</button>

</form>