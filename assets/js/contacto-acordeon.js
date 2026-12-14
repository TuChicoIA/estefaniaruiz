(function () {
    var acordeon = document.querySelector('.er-contacto-hero__acordeon');
    if (!acordeon) return;

    var paneles = Array.prototype.slice.call(acordeon.querySelectorAll('.er-contacto-hero__panel'));
    var retrato = acordeon.querySelector('.er-contacto-hero__panel--retrato');

    if (retrato && retrato.classList.contains('is-activo')) {
        retrato.classList.add('is-contain');
    }

    paneles.forEach(function (panel) {
        panel.addEventListener('click', function () {
            if (panel.classList.contains('is-activo')) return;

            paneles.forEach(function (p) { p.classList.toggle('is-activo', p === panel); });

            if (retrato) retrato.classList.remove('is-contain');

            if (panel === retrato) {
                var onFin = function (e) {
                    if (e.propertyName !== 'flex-grow' && e.propertyName !== 'flex-basis') return;
                    panel.removeEventListener('transitionend', onFin);
                    if (panel.classList.contains('is-activo')) panel.classList.add('is-contain');
                };
                panel.addEventListener('transitionend', onFin);
            }
        });
    });
})();
