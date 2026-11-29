<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../nucleo/comun.php';
requerir_rol('coordinacion');
require_once __DIR__ . '/../includes/etiquetas.php';
require_once __DIR__ . '/../includes/video.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    no_encontrado('El testimonio no existe.');
}

$consulta = bd()->prepare(
    "SELECT t.nombre, t.tipo_persona, c.nombre AS carrera, t.creado_en,
            t.testimonio, t.estado, t.video_archivo,
            (SELECT m.motivo FROM tes_moderacion AS m
             WHERE t.estado = 'rechazado' AND m.testimonio_id = t.id
               AND m.estado_nuevo = 'rechazado'
             ORDER BY m.id DESC LIMIT 1) AS motivo
     FROM tes_testimonios AS t
     LEFT JOIN carreras AS c ON c.id = t.carrera_id
     WHERE t.id = ?"
);
$consulta->execute([$id]);
$testimonio = $consulta->fetch();
if (!$testimonio) {
    no_encontrado('El testimonio no existe.');
}

$estado = $testimonio['estado'];
$etiquetaEstado = match ($estado) {
    'pendiente' => 'Enviado',
    'en_revision' => 'En revisión',
    'aprobado' => 'Publicado',
    'rechazado' => 'Rechazado',
    default => $estado,
};
$etiquetas = tes_etiquetas_por_testimonio([$id])[$id] ?? [];
$video = tes_mime_video_guardado($testimonio['video_archivo']) !== null;

cabecera('Revisión de testimonio', '', '../css/admin.css?v=' . filemtime(__DIR__ . '/../css/admin.css'));
?>

<section class="contenedor seccion">
    <p><a class="boton boton--secundario boton--pequeno" href="index.php"><span aria-hidden="true">←</span> Volver a moderación</a></p>
    <article class="ancho-lectura tes-revision">
        <h1><?= e($testimonio['nombre']) ?></h1>
        <p class="leyenda">
            <?= e(ucfirst($testimonio['tipo_persona'])) ?> ·
            <?= e($testimonio['carrera'] ?? 'Carrera no especificada') ?> ·
            Creado el <?= e((new DateTimeImmutable($testimonio['creado_en']))->format('d/m/Y')) ?>
        </p>
        <p><span class="insignia"><?= e($etiquetaEstado) ?></span></p>
        <?php pintar_mensajes(); ?>
        <p class="tes-revision__texto"><?= e($testimonio['testimonio']) ?></p>

        <?php if ($video): ?>
            <section class="tes-revision__adjunto" aria-labelledby="video-testimonio">
                <h2 id="video-testimonio">Video del testimonio</h2>
                <video controls playsinline preload="metadata" aria-labelledby="video-testimonio">
                    <source src="video.php?id=<?= $id ?>&amp;reproducir=1">
                    Tu navegador no admite la reproducción de este video.
                </video>
                <p><a href="video.php?id=<?= $id ?>">Descargar video</a></p>
            </section>
        <?php endif; ?>

        <section class="tes-revision__acciones" aria-labelledby="acciones-testimonio">
            <h2 id="acciones-testimonio">Moderación</h2>
            <div class="tes-acciones__botones">
                <?php foreach ($etiquetas as $etiqueta): ?>
                    <span class="insignia insignia--info"><?= e($etiqueta['nombre']) ?></span>
                <?php endforeach; ?>
                <a class="boton boton--secundario boton--pequeno" href="etiquetas.php?testimonio_id=<?= $id ?>">Editar etiquetas</a>
            </div>

            <?php if ($estado === 'en_revision'): ?>
                <form method="post" action="actualizar_estado.php">
                    <?= campo_token() ?>
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button class="boton boton--primario" type="submit" name="accion" value="publicar">Aprobar y publicar</button>
                </form>
                <form method="post" action="actualizar_estado.php">
                    <?= campo_token() ?>
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <div class="campo">
                        <label class="campo__etiqueta" for="motivo">Motivo de rechazo</label>
                        <textarea class="campo__control" id="motivo" name="motivo" rows="3" maxlength="300" required></textarea>
                    </div>
                    <button class="boton boton--peligro" type="submit" name="accion" value="rechazar">Rechazar</button>
                </form>
            <?php elseif ($estado === 'rechazado' && $testimonio['motivo'] !== null): ?>
                <p class="tes-revision__texto"><strong>Motivo de rechazo:</strong> <?= e($testimonio['motivo']) ?></p>
            <?php endif; ?>
        </section>
    </article>
</section>

<?php pie(); ?>
