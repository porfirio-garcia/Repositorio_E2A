<?php if (!$testimonios): ?>
        <div class="vacio">
            <h2><?= $filtrosActivos ? 'No hay testimonios con estos filtros' : 'Todavía no hay testimonios publicados' ?></h2>
        </div>
    <?php else: ?>
        <div class="rejilla">
            <?php foreach ($testimonios as $t): ?>
                <?php
                $resumen = tes_resumir_testimonio($t['extracto']);
                $requiereFicha = $resumen['recortado'] || (bool) $t['tiene_adjunto_publico'];
                $elementoTarjeta = $requiereFicha ? 'a' : 'article';
                ?>
                <<?= $elementoTarjeta ?> class="tarjeta tes-tarjeta"
                    <?php if ($requiereFicha): ?>
                        href="ficha.php?id=<?= (int) $t['id'] ?>"
                        aria-label="<?= e('Ver testimonio de ' . $t['nombre']) ?>"
                    <?php endif; ?>>
                    <div class="tarjeta__cuerpo">
                        <h2 class="tarjeta__titulo"><?= e($t['nombre']) ?></h2>
                        <p class="leyenda tes-tarjeta__metadatos">
                            <?= e(ucfirst($t['tipo_persona'])) ?>

<?php if (!empty($t['carrera'])): ?>
    · <?= e($t['carrera']) ?>
<?php endif; ?>

<?php if (!empty($t['creado_en'])): ?>
    · Creado el <?= e((new DateTimeImmutable($t['creado_en']))->format('d/m/Y')) ?>
<?php endif; ?>
                        </p>
                        <p class="tes-tarjeta__extracto"><?= e($resumen['texto']) ?><?= $resumen['recortado'] ? '…' : '' ?></p>
                        <?php if ($requiereFicha): ?>
                            <span class="tes-tarjeta__accion">Ver más <span aria-hidden="true">→</span></span>
                        <?php endif; ?>
                    </div>
                    <?php if (isset($etiquetas[$t['id']])): ?>
                        <div class="tarjeta__pie tes-etiquetas">
                            <?php foreach ($etiquetas[$t['id']] as $tag): ?>
                                <span class="insignia insignia--info"><?= e($tag['nombre']) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </<?= $elementoTarjeta ?>>
            <?php endforeach; ?>
        </div>

        <?php
        $etiquetaPaginacion = 'Páginas de testimonios';
        require __DIR__ . '/paginacion.php';
        ?>
    <?php endif; ?>
