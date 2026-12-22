(function () {
    var slider = document.querySelector('.er-tienda-slider');
    if (!slider) return;

    var slides = Array.prototype.slice.call(slider.querySelectorAll('.er-tienda-slider__slide'));
    var dots = Array.prototype.slice.call(slider.querySelectorAll('.er-tienda-slider__dots button'));
    if (slides.length < 2) return;

    function reproducirEntrada(slide) {
        slide.querySelectorAll('.er-reveal, .er-reveal-stagger').forEach(function (el) {
            el.classList.remove('is-in');
            void el.offsetWidth;
            el.classList.add('is-in');
        });
    }

    function mostrar(i) {
        slides.forEach(function (slide, idx) {
            var activa = idx === i;
            slide.classList.toggle('is-active', activa);
            if (activa) reproducirEntrada(slide);
        });
        dots.forEach(function (dot, idx) {
            dot.classList.toggle('is-active', idx === i);
            dot.setAttribute('aria-selected', idx === i ? 'true' : 'false');
        });
    }

    dots.forEach(function (dot, i) {
        dot.addEventListener('click', function () { mostrar(i); });
    });

    /* El slider usa diapositivas absolutamente posicionadas y centradas (fundido entre ellas),
       así que su altura la marca el contenido: la diapositiva más alta más el hueco de los puntos. */
    function recalcularAltura() {
        if (window.matchMedia('(max-width: 767px)').matches) {
            slider.style.minHeight = ''; // en móvil el slide fluye en normal flow (ver style.css)
            return;
        }
        var reserva = 56; // puntos + aire antes de ellos
        var padVertical = 48; // 24px arriba + 24px abajo (.er-tienda-slider__slide)
        var piso = 480; // debe igualar el mínimo de style.css
        var maxAlto = 0;
        slides.forEach(function (slide) {
            var info = slide.querySelector('.er-tienda-slider__info');
            var portada = slide.querySelector('.er-tienda-slider__portada');
            var alto = Math.max(info ? info.scrollHeight : 0, portada ? portada.scrollHeight : 0);
            if (alto > maxAlto) maxAlto = alto;
        });
        slider.style.minHeight = Math.max(piso, maxAlto + padVertical + reserva) + 'px';
    }
    recalcularAltura();
    window.addEventListener('resize', recalcularAltura);
})();
