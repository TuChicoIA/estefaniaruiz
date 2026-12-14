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
})();
