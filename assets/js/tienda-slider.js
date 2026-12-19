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

    /* La altura del slider es fija (ver .er-tienda-slider en style.css) para poder hacer
       fundidos entre diapositivas absolutamente posicionadas; si el texto de alguna es más
       largo de lo habitual, aquí se amplía esa altura mínima para que nunca tape a los puntos. */
    function recalcularAltura() {
        var reserva = 56; // puntos + aire antes de ellos
        var padVertical = 48; // 24px arriba + 24px abajo (.er-tienda-slider__slide)
        var pisoVh = Math.max(336, (window.innerHeight - 76 - 110) * .8); // debe igualar el mínimo de style.css
        var maxAlto = 0;
        slides.forEach(function (slide) {
            var info = slide.querySelector('.er-tienda-slider__info');
            var portada = slide.querySelector('.er-tienda-slider__portada');
            var alto = Math.max(info ? info.scrollHeight : 0, portada ? portada.scrollHeight : 0);
            if (alto > maxAlto) maxAlto = alto;
        });
        slider.style.minHeight = Math.max(pisoVh, maxAlto + padVertical + reserva) + 'px';
    }
    recalcularAltura();
    window.addEventListener('resize', recalcularAltura);
})();
