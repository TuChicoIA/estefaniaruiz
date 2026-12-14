(function () {
    var acordeon = document.querySelector('.er-contacto-hero__acordeon');
    if (!acordeon) return;

    var info = document.querySelector('.er-contacto-hero__info');
    var retratoImg = acordeon.querySelector('.er-contacto-hero__panel--retrato img');
    var paneles = Array.prototype.slice.call(acordeon.querySelectorAll('.er-contacto-hero__panel:not(.er-contacto-hero__panel--retrato)'));

    function sincronizarAltura() {
        if (window.innerWidth <= 767) {
            acordeon.style.height = '';
            return;
        }
        var alturaPrevia = retratoImg.style.height;
        retratoImg.style.height = '0px';
        var altura = info.scrollHeight;
        retratoImg.style.height = alturaPrevia;
        acordeon.style.height = altura + 'px';
    }

    sincronizarAltura();

    var pendiente;
    window.addEventListener('resize', function () {
        clearTimeout(pendiente);
        pendiente = setTimeout(sincronizarAltura, 150);
    });

    if (!paneles.length) return;

    paneles.forEach(function (panel) {
        panel.addEventListener('click', function () {
            if (panel.classList.contains('is-activo')) return;
            paneles.forEach(function (p) { p.classList.toggle('is-activo', p === panel); });
        });
    });
})();
