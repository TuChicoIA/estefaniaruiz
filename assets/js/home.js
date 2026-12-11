(function () {
	var track = document.querySelector('[data-er-carrusel]');
	if (!track) return;

	var dots = Array.prototype.slice.call(document.querySelectorAll('.er-testimonios__dots button'));
	var manualPause = false;
	var hovering = false;

	function applyState() {
		var paused = manualPause || hovering;
		track.classList.toggle('is-paused', paused);
		dots.forEach(function (d) { d.classList.toggle('is-active', manualPause); });
	}

	dots.forEach(function (dot) {
		dot.addEventListener('click', function () {
			manualPause = !manualPause;
			applyState();
		});
	});

	track.addEventListener('mouseenter', function () { hovering = true; applyState(); });
	track.addEventListener('mouseleave', function () { hovering = false; applyState(); });
	track.addEventListener('focusin', function () { hovering = true; applyState(); });
	track.addEventListener('focusout', function () { hovering = false; applyState(); });
})();

(function () {
	var reveal = document.querySelector('[data-er-reveal]');
	if (!reveal) return;

	if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
		reveal.classList.add('is-in');
		return;
	}

	var observer = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			reveal.classList.toggle('is-in', entry.isIntersecting);
		});
	}, { threshold: .35 });

	observer.observe(reveal);
})();

(function () {
	var items = document.querySelectorAll('.er-reveal, .er-reveal-stagger');
	if (!items.length) return;

	if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
		items.forEach(function (el) { el.classList.add('is-in'); });
		return;
	}

	var observer = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (entry.isIntersecting) {
				entry.target.classList.add('is-in');
				observer.unobserve(entry.target);
			}
		});
	}, { threshold: .2, rootMargin: '0px 0px -8% 0px' });

	items.forEach(function (el) { observer.observe(el); });
})();

(function () {
	document.querySelectorAll('.er-tienda-carrusel').forEach(function (carrusel) {
		var track = carrusel.querySelector('.er-tienda-carrusel__track');
		var izq = carrusel.querySelector('.er-tienda-carrusel__flecha--izq');
		var der = carrusel.querySelector('.er-tienda-carrusel__flecha--der');
		if (!track) return;

		var originales = Array.prototype.slice.call(track.children);
		var n = originales.length;
		if (!n) return;

		originales.forEach(function (libro) { track.appendChild(libro.cloneNode(true)); });
		var copiaAntes = originales.map(function (libro) { return libro.cloneNode(true); });
		copiaAntes.reverse().forEach(function (libro) { track.insertBefore(libro, track.firstChild); });

		var indice = n;
		var moviendo = false;

		function paso() {
			var libro = track.querySelector('.er-libro');
			return libro ? libro.getBoundingClientRect().width : 300;
		}
		function irA(i, animado) {
			if (!animado) track.classList.add('is-saltando');
			track.style.transform = 'translateX(' + (-i * paso()) + 'px)';
			if (!animado) {
				track.offsetHeight;
				track.classList.remove('is-saltando');
			}
		}
		irA(indice, false);

		track.addEventListener('transitionend', function () {
			moviendo = false;
			if (indice >= 2 * n) { indice -= n; irA(indice, false); }
			else if (indice < n) { indice += n; irA(indice, false); }
		});

		if (izq) izq.addEventListener('click', function () {
			if (moviendo) return;
			moviendo = true;
			indice--;
			irA(indice, true);
		});
		if (der) der.addEventListener('click', function () {
			if (moviendo) return;
			moviendo = true;
			indice++;
			irA(indice, true);
		});
		window.addEventListener('resize', function () { irA(indice, false); });
	});
})();
