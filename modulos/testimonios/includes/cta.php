<?php
declare(strict_types=1);
?>

<div class="tes-cta-flotante">
    <button
    type="button"
    class="boton boton--primario tes-cta-flotante__activador"
    popovertarget="tes-cta-panel"
>
    <span class="tes-cta-flotante__icono" aria-hidden="true">+</span>
    <span class="tes-cta-flotante__etiqueta">Subir testimonio</span>
</button>

    <div id="tes-cta-panel" class="tes-cta-flotante__panel" popover="auto">
        <p>Comparte tu experiencia con la comunidad UTBB.</p>
        <a class="boton boton--acento boton--bloque" href="formulario.php">
            Abrir formulario <span aria-hidden="true">→</span>
        </a>
    </div>
</div>