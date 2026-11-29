<?php $esImagen = str_starts_with($mimeAdjunto, 'image/'); ?>
<section class="<?= e($claseAdjunto) ?>" aria-labelledby="adjunto-testimonio">
    <h2 id="adjunto-testimonio"><?= $esImagen ? 'Imagen del testimonio' : 'Video del testimonio' ?></h2>
    <?php if ($esImagen): ?>
        <img src="<?= e($urlAdjunto) ?>" alt="Imagen del testimonio">
    <?php else: ?>
        <video controls playsinline preload="metadata" aria-labelledby="adjunto-testimonio">
            <source src="<?= e($urlAdjunto) ?>">
            Tu navegador no admite la reproducción de este video.
        </video>
    <?php endif; ?>
    <p><a href="<?= e($urlDescarga) ?>"><?= $esImagen ? 'Descargar imagen' : 'Descargar video' ?></a></p>
</section>
