<h1><?= htmlspecialchars($actividad['actividad']) ?></h1>
<p class="subtitle"><?= nl2br(htmlspecialchars($actividad['descripcion'])) ?></p>

<form method="post" action="guardar-respuesta-escrita.php">
    <input type="hidden" name="actividad_id" value="<?= $actividad_id ?>">

    <label>Tu respuesta:</label><br>
    <textarea name="respuesta" rows="6" required></textarea>

    <br><br>
    <button type="submit" class="activity-btn">
        Enviar respuesta
    </button>
</form>