<?php if ($paginas > 1): ?>
    <?php
    $compacta = $paginas > 9;
    $primeraVisible = $pagina <= 9 ? 1 : min($pagina - 4, $paginas - 8);
    $ultimaVisible = min($paginas, $primeraVisible + 8);
    $numeros = range($primeraVisible, $ultimaVisible);

    if ($primeraVisible > 1) {
        array_unshift($numeros, 1);
    }
    if ($ultimaVisible < $paginas) {
        $numeros[] = $paginas;
    }

    $anterior = $compacta ? '<<' : '← Anterior';
    $siguiente = $compacta ? '>>' : 'Siguiente →';
    ?>
    <nav class="tes-paginacion" aria-label="<?= e($etiquetaPaginacion) ?>">
        <?php if ($pagina > 1): ?>
            <a class="tes-paginacion__control" href="<?= e($enlacePagina($pagina - 1)) ?>"
               rel="prev" aria-label="Página anterior"><?= e($anterior) ?></a>
        <?php else: ?>
            <span class="tes-paginacion__control tes-paginacion__control--desactivado"
                  aria-hidden="true"><?= e($anterior) ?></span>
        <?php endif; ?>

        <div class="tes-paginacion__numeros">
            <?php foreach ($numeros as $indice => $numero): ?>
                <?php if ($indice > 0 && $numero > $numeros[$indice - 1] + 1): ?>
                    <span class="tes-paginacion__salto" aria-hidden="true">...</span>
                <?php endif; ?>

                <?php if ($numero === $pagina): ?>
                    <span class="tes-paginacion__numero tes-paginacion__numero--actual"
                          aria-current="page"><?= $numero ?></span>
                <?php else: ?>
                    <a class="tes-paginacion__numero" href="<?= e($enlacePagina($numero)) ?>"
                       aria-label="Ir a la página <?= $numero ?>"><?= $numero ?></a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <?php if ($pagina < $paginas): ?>
            <a class="tes-paginacion__control" href="<?= e($enlacePagina($pagina + 1)) ?>"
               rel="next" aria-label="Página siguiente"><?= e($siguiente) ?></a>
        <?php else: ?>
            <span class="tes-paginacion__control tes-paginacion__control--desactivado"
                  aria-hidden="true"><?= e($siguiente) ?></span>
        <?php endif; ?>

        <small class="tes-paginacion__total">Página <?= $pagina ?> de <?= $paginas ?></small>
    </nav>
<?php endif; ?>
