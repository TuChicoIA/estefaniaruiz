(function () {
	var track = document.querySelector('[data-er-carrusel]');
	if (!track) return;

	var seccion = document.querySelector('.er-testimonios');
	var izq = document.querySelector('.er-testimonios__flecha--izq');
	var der = document.querySelector('.er-testimonios__flecha--der');
	var maestro = Array.prototype.slice.call(track.children);
	var n = maestro.length;
	var indice = n;
	var moviendo = false;
	var autoTimer = null;
	var reducido = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function paso() {
		var card = track.querySelector('.er-testimonios__card');
		if (!card) return 0;
		var r = card.getBoundingClientRect();
		var gap = parseFloat(getComputedStyle(track).gap) || 0;
		return r.width + gap;
	}
	function irA(i, animado) {
		if (!animado) track.classList.add('is-saltando');
		track.style.transform = 'translateX(' + (-i * paso()) + 'px)';
		if (!animado) {
			track.offsetHeight;
			track.classList.remove('is-saltando');
		}
	}
	function avanzar(dir) {
		if (moviendo || !n) return;
		moviendo = true;
		indice += dir;
		irA(indice, true);
	}
	function pararAuto() { clearInterval(autoTimer); autoTimer = null; }
	function iniciarAuto() {
		if (reducido || autoTimer || n <= 1) return;
		autoTimer = setInterval(function () { avanzar(1); }, 4000);
	}

	if (n > 1) {
		maestro.forEach(function (card) { track.appendChild(card.cloneNode(true)); });
		maestro.slice().reverse().forEach(function (card) { track.insertBefore(card.cloneNode(true), track.firstChild); });
	}
	irA(indice, false);

	track.addEventListener('transitionend', function () {
		moviendo = false;
		if (n <= 1) return;
		if (indice >= 2 * n) { indice -= n; irA(indice, false); }
		else if (indice < n) { indice += n; irA(indice, false); }
	});

	if (izq) izq.addEventListener('click', function () { pararAuto(); avanzar(-1); iniciarAuto(); });
	if (der) der.addEventListener('click', function () { pararAuto(); avanzar(1); iniciarAuto(); });
	window.addEventListener('resize', function () { irA(indice, false); });

	if (seccion && 'IntersectionObserver' in window) {
		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) iniciarAuto(); else pararAuto();
			});
		}, { threshold: .3 });
		observer.observe(seccion);
	} else {
		iniciarAuto();
	}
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
	document.querySelectorAll('.er-tienda-bloque').forEach(function (bloque) {
		var carrusel = bloque.querySelector('.er-tienda-carrusel');
		if (!carrusel) return;
		var track = carrusel.querySelector('.er-tienda-carrusel__track');
		var izq = carrusel.querySelector('.er-tienda-carrusel__flecha--izq');
		var der = carrusel.querySelector('.er-tienda-carrusel__flecha--der');
		var filtro = bloque.querySelector('.er-tienda-filtro');
		if (!track) return;

		var maestro = Array.prototype.slice.call(track.children);
		var n = 0, indice = 0, moviendo = false;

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
		function construir(items) {
			track.innerHTML = '';
			items.forEach(function (libro) { track.appendChild(libro.cloneNode(true)); });
			var originales = Array.prototype.slice.call(track.children);
			n = originales.length;
			moviendo = false;
			track.classList.toggle('er-tienda-carrusel__track--pocos', n <= 1);
			if (izq) izq.style.display = n <= 1 ? 'none' : '';
			if (der) der.style.display = n <= 1 ? 'none' : '';
			if (n <= 1) {
				indice = 0;
				irA(indice, false);
				return;
			}
			originales.forEach(function (libro) { track.appendChild(libro.cloneNode(true)); });
			var copiaAntes = originales.map(function (libro) { return libro.cloneNode(true); });
			copiaAntes.reverse().forEach(function (libro) { track.insertBefore(libro, track.firstChild); });
			indice = n;
			irA(indice, false);
		}

		track.addEventListener('transitionend', function () {
			moviendo = false;
			if (n <= 1) return;
			if (indice >= 2 * n) { indice -= n; irA(indice, false); }
			else if (indice < n) { indice += n; irA(indice, false); }
		});

		if (izq) izq.addEventListener('click', function () {
			if (moviendo || !n) return;
			moviendo = true;
			indice--;
			irA(indice, true);
		});
		if (der) der.addEventListener('click', function () {
			if (moviendo || !n) return;
			moviendo = true;
			indice++;
			irA(indice, true);
		});
		window.addEventListener('resize', function () { if (n) irA(indice, false); });

		construir(maestro);

		if (filtro) {
			var botones = Array.prototype.slice.call(filtro.querySelectorAll('button'));
			botones.forEach(function (btn) {
				btn.addEventListener('click', function () {
					botones.forEach(function (b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					var cat = btn.getAttribute('data-categoria');
					var items = (cat === 'todos') ? maestro : maestro.filter(function (libro) {
						var cs = (libro.getAttribute('data-categoria') || '').split(' ');
						return cs.indexOf(cat) !== -1;
					});
					construir(items);
				});
			});
		}
	});
})();

(function () {
	var header = document.querySelector('.er-header');
	var toggle = document.querySelector('.er-menu-toggle');
	if (!header || !toggle) return;

	toggle.addEventListener('click', function () {
		header.classList.toggle('is-menu-abierto');
	});
	header.querySelectorAll('.er-header__nav .er-cell').forEach(function (enlace) {
		enlace.addEventListener('click', function () {
			header.classList.remove('is-menu-abierto');
		});
	});
})();

(function () {
	var cuerpo = document.querySelector('.er-historia__cuerpo');
	if (!cuerpo) return;

	var mas = document.createElement('button');
	mas.type = 'button';
	mas.className = 'er-historia__mas';
	mas.setAttribute('aria-label', 'Leer más');
	mas.innerHTML = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 7l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	cuerpo.appendChild(mas);

	function actualizar() {
		if (!window.matchMedia('(max-width: 767px)').matches) {
			cuerpo.classList.remove('is-clamped');
			mas.classList.remove('is-visible');
			return;
		}
		cuerpo.classList.remove('is-clamped');
		if (cuerpo.scrollHeight > 170) {
			cuerpo.classList.add('is-clamped');
			mas.classList.add('is-visible');
		} else {
			mas.classList.remove('is-visible');
		}
	}

	mas.addEventListener('click', function () {
		cuerpo.classList.remove('is-clamped');
		mas.classList.remove('is-visible');
	});
	window.addEventListener('resize', actualizar);
	actualizar();
})();
