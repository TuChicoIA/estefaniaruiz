(function () {
	var carrusel = document.querySelector('[data-er-carrusel]');
	if (!carrusel) return;

	var slides = Array.prototype.slice.call(carrusel.querySelectorAll('.er-testimonios__slide'));
	var dots = Array.prototype.slice.call(document.querySelectorAll('.er-testimonios__dots button'));
	var index = 0;
	var intervalId = null;
	var DURATION = 8000;

	function show(i) {
		index = (i + slides.length) % slides.length;
		slides.forEach(function (s, n) { s.classList.toggle('is-active', n === index); });
		dots.forEach(function (d, n) { d.classList.toggle('is-active', n === index); });
	}

	function start() {
		stop();
		intervalId = window.setInterval(function () { show(index + 1); }, DURATION);
	}

	function stop() {
		if (intervalId) { window.clearInterval(intervalId); intervalId = null; }
	}

	dots.forEach(function (dot, n) {
		dot.addEventListener('click', function () { show(n); start(); });
	});

	carrusel.addEventListener('mouseenter', stop);
	carrusel.addEventListener('mouseleave', start);
	carrusel.addEventListener('focusin', stop);
	carrusel.addEventListener('focusout', start);

	if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		start();
	}
})();
