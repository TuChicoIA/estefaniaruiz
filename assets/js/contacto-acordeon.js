(function () {
    var acordeon = document.querySelector('.er-contacto-hero__acordeon');
    if (!acordeon) return;

    var paneles = Array.prototype.slice.call(acordeon.querySelectorAll('.er-contacto-hero__panel:not(.er-contacto-hero__panel--retrato)'));
    if (!paneles.length) return;

    paneles.forEach(function (panel) {
        panel.addEventListener('click', function () {
            if (panel.classList.contains('is-activo')) return;
            paneles.forEach(function (p) { p.classList.toggle('is-activo', p === panel); });
        });
    });
})();
