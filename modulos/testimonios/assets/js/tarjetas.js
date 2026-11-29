(() => {
    let observador = null;

    function actualizar() {
        document.querySelectorAll('.tes-tarjeta').forEach(tarjeta => {
            const texto = tarjeta.querySelector('.tes-tarjeta__extracto');
            const enlaceVisual = tarjeta.querySelector('.tes-tarjeta__accion');
            if (!texto || !enlaceVisual) return;
            tarjeta.setAttribute('data-tes-medido', '');
            // Mide con la misma distribución cada vez, aunque antes tuviera enlace.
            enlaceVisual.hidden = true;
            const requiereFicha = enlaceVisual.dataset.requiereFicha === '1'
                || texto.scrollHeight > texto.clientHeight + 1;
            enlaceVisual.hidden = !requiereFicha;
            if (requiereFicha) {
                tarjeta.setAttribute('href', tarjeta.dataset.ficha);
                tarjeta.setAttribute('aria-label', tarjeta.dataset.nombreEnlace);
            } else {
                tarjeta.removeAttribute('href');
                tarjeta.removeAttribute('aria-label');
            }
        });
    }

    function observar() {
        observador?.disconnect();
        actualizar();
        if (typeof ResizeObserver !== 'undefined') {
            observador = new ResizeObserver(actualizar);
            document.querySelectorAll('.tes-tarjeta').forEach(tarjeta => observador.observe(tarjeta));
        }
    }

    observar();
    document.fonts?.ready?.then(actualizar);
    document.addEventListener('tes:listado-actualizado', observar);
    window.addEventListener('resize', actualizar, { passive: true });
})();
