(function () {
	var carrusel = document.querySelector('[data-er-carrusel]');
	if (!carrusel) return;

	var slides = Array.prototype.slice.call(carrusel.querySelectorAll('.er-testimonios__slide'));
	var dots = Array.prototype.slice.call(document.querySelectorAll('.er-testimonios__dots button'));
	var index = 0;
	var intervalId = null;
	var DURATION = 8000;
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	slides.forEach(function (s, n) {
		s.style.transform = 'translateX(' + (n === 0 ? 0 : 100) + '%)';
		s.classList.toggle('is-active', n === 0);
	});

	function show(newIndex) {
		newIndex = (newIndex + slides.length) % slides.length;
		if (newIndex === index) return;
		var dir = newIndex > index || (index === slides.length - 1 && newIndex === 0) ? 1 : -1;
		if (index === 0 && newIndex === slides.length - 1) dir = -1;

		var oldEl = slides[index];
		var newEl = slides[newIndex];

		if (reduce) {
			oldEl.style.transition = newEl.style.transition = 'none';
			oldEl.style.transform = 'translateX(0)';
			newEl.style.transform = 'translateX(0)';
		} else {
			newEl.style.transition = 'none';
			newEl.style.transform = 'translateX(' + (dir * 100) + '%)';
			// force reflow so the next transform change animates
			void newEl.offsetWidth;
			newEl.style.transition = '';
			oldEl.style.transform = 'translateX(' + (dir * -100) + '%)';
			newEl.style.transform = 'translateX(0)';
		}

		oldEl.classList.remove('is-active');
		newEl.classList.add('is-active');
		dots.forEach(function (d, n) { d.classList.toggle('is-active', n === newIndex); });
		index = newIndex;
	}

	function start() {
		stop();
		if (reduce) return;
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

	start();
})();
