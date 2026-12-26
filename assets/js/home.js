(function () {
	var track = document.querySelector('[data-er-carrusel]');
	if (!track) return;

	var viewport = track.closest('.er-testimonios__viewport') || track.parentElement;
	var izq = document.querySelector('.er-testimonios__flecha--izq');
	var der = document.querySelector('.er-testimonios__flecha--der');
	var hovering = false;
	var manualPausa = null;
	var nudgeFin = null;

	function paso() {
		var card = track.querySelector('.er-testimonios__card');
		if (!card) return 0;
		var r = card.getBoundingClientRect();
		var gap = parseFloat(getComputedStyle(track).gap) || 0;
		return r.width + gap;
	}
	function actualizarPausa() {
		track.classList.toggle('is-paused', hovering || !!manualPausa);
	}
	/* Las flechas ANTES movían su propia variable ("offset"), sin límite, con la propiedad CSS
	   "translate" — aparte del bucle automático, que usa "marqueeOffset"/"transform". Al no
	   compartir ni la variable ni el límite del módulo, cada clic se sumaba sin tope: tras
	   varios clics la vista se salía del contenido real (quedaba fuera de las 16 tarjetas) y
	   aparecía un hueco enorme, justo lo que se veía "de vez en cuando". Ahora las flechas
	   mueven la MISMA variable que el automático ("marqueeOffset") y con el MISMO límite, así
	   que nunca puede desincronizarse ni salirse de rango, se pulsen las veces que se pulsen. */
	function nudge(dir) {
		marqueeOffset -= dir * paso();
		if (marqueeOffset <= -marqueeMitad) marqueeOffset += marqueeMitad;
		if (marqueeOffset > 0) marqueeOffset -= marqueeMitad;
		track.classList.add('is-nudging');
		track.style.transform = 'translateX(' + marqueeOffset + 'px)';
		clearTimeout(nudgeFin);
		nudgeFin = setTimeout(function () { track.classList.remove('is-nudging'); }, 420);
		clearTimeout(manualPausa);
		manualPausa = setTimeout(function () { manualPausa = null; actualizarPausa(); }, 3000);
		actualizarPausa();
	}

	if (izq) izq.addEventListener('click', function () { nudge(-1); });
	if (der) der.addEventListener('click', function () { nudge(1); });
	/* Solo para raton de verdad ("pointerType==='mouse'", no una media query que puede fallar
	   en Safari de iPad): en tactil, un toque puede disparar un "mouseenter" sintetico sin su
	   "mouseleave" correspondiente, dejando el carrusel pausado ("is-paused") para siempre a
	   mitad de camino entre 2 tarjetas (se ve como un hueco vacio que no se mueve hasta que,
	   mucho despues, otro toque en la pagina dispara el "mouseleave" que faltaba). */
	viewport.addEventListener('pointerenter', function (e) {
		if (e.pointerType !== 'mouse') return;
		hovering = true;
		actualizarPausa();
	});
	viewport.addEventListener('pointerleave', function (e) {
		if (e.pointerType !== 'mouse') return;
		hovering = false;
		actualizarPausa();
	});

	/* El movimiento automático lo lleva este rAF, no la animación CSS por keyframes (se quitó
	   del CSS): con keyframes, el "to" tenía que adivinar de antemano el ancho exacto de la
	   mitad del track (duplicada para que el bucle sea infinito), y cualquier desajuste —
	   fuentes que tardan en cargar, un resize a medio camino, redondeos— hacía que el final no
	   encajara exactamente con el principio: se veía un hueco vacío antes de saltar de golpe al
	   principio. Aquí el propio bucle usa el módulo del ancho real en cada fotograma, así que
	   SIEMPRE encaja, sea cual sea ese ancho y aunque cambie sobre la marcha. */
	var marqueeMitad = 0;
	var marqueeOffset = 0;
	var marqueeUltimo = null;
	var VELOCIDAD = 40; // px por segundo, igual en cualquier pantalla
	var sinMovimiento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function medirMarquee() {
		/* "scrollWidth / 2" incluía el padding del track (que no se duplica) en la mitad, así
		   que la distancia de bucle no coincidía exactamente con el ancho real de un juego de
		   tarjetas: al llegar al final se notaba un salto/hueco antes de reiniciar (más visible
		   cuanto más tiempo se mira, como en tablet). Midiendo la distancia real entre una
		   tarjeta y su copia (misma tarjeta repetida a mitad de la lista) el encaje es exacto. */
		var cards = track.querySelectorAll('.er-testimonios__card');
		if (cards.length >= 2 && cards.length % 2 === 0) {
			var mitadIdx = cards.length / 2;
			marqueeMitad = cards[mitadIdx].offsetLeft - cards[0].offsetLeft;
		} else {
			marqueeMitad = track.scrollWidth / 2;
		}
	}
	/* Las pestañas en segundo plano (o el móvil/tablet bloqueado) pausan requestAnimationFrame;
	   al volver, el primer fotograma trae un "dt" enorme (todo el tiempo que estuvo en pausa) y,
	   sin limitarlo, el marquee pegaría un salto brusco hacia adelante (se ve como si "al cabo
	   de un rato apareciesen todas las tarjetas de golpe"). Limitando dt a como mucho un
	   fotograma normal, simplemente se reanuda desde donde iba, sin salto. */
	document.addEventListener('visibilitychange', function () { marqueeUltimo = null; });
	function tickMarquee(t) {
		if (marqueeUltimo === null) marqueeUltimo = t;
		var dt = Math.min((t - marqueeUltimo) / 1000, 0.05);
		marqueeUltimo = t;
		if (marqueeMitad > 0 && !track.classList.contains('is-paused')) {
			marqueeOffset -= VELOCIDAD * dt;
			if (marqueeOffset <= -marqueeMitad) marqueeOffset += marqueeMitad;
			track.style.transform = 'translateX(' + marqueeOffset + 'px)';
		}
		requestAnimationFrame(tickMarquee);
	}
	medirMarquee();
	window.addEventListener('resize', medirMarquee);
	if (document.fonts && document.fonts.ready) document.fonts.ready.then(medirMarquee);
	if (!sinMovimiento) requestAnimationFrame(tickMarquee);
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

		/* Mover el carrusel con el ratón (arrastre en tiempo real) o con el dedo (deslizar).
		   Antes se decidía UNA sola vez, al cargar, con "matchMedia('(hover:hover) and
		   (pointer:fine)')" para elegir entre un camino u otro — pero esa deteccion estatica
		   no es fiable en Safari de iPad (a veces sigue diciendo que hay raton/puntero fino
		   aunque el dispositivo sea solo tactil), asi que el carrusel se quedaba enganchado al
		   camino de raton y el dedo no hacia nada. Ahora se decide EN CADA TOQUE mirando
		   "e.pointerType" (que el navegador rellena siempre bien, "touch"/"mouse"/"pen"): el
		   arrastre en vivo por puntero se ignora a si mismo si el toque es tactil, y el gesto de
		   deslizar simple (touchstart/touchend) solo actua con el dedo. Asi nunca dependemos de
		   adivinar el dispositivo de antemano, solo de lo que de verdad disparo el navegador. */
		track.style.touchAction = 'none';

		var arrastrando = false, arrastreInicioX = 0, arrastreBase = 0, arrastreDelta = 0;
		track.addEventListener('pointerdown', function (e) {
			if (e.pointerType === 'touch' || moviendo || !n) return;
			arrastrando = true;
			arrastreInicioX = e.clientX;
			arrastreBase = -indice * paso();
			track.classList.add('is-saltando');
			track.setPointerCapture(e.pointerId);
		});
		track.addEventListener('pointermove', function (e) {
			if (!arrastrando) return;
			arrastreDelta = e.clientX - arrastreInicioX;
			track.style.transform = 'translateX(' + (arrastreBase + arrastreDelta) + 'px)';
		});
		function soltarArrastre() {
			if (!arrastrando) return;
			arrastrando = false;
			track.classList.remove('is-saltando');
			var umbral = paso() * 0.2;
			if (arrastreDelta < -umbral) indice++;
			else if (arrastreDelta > umbral) indice--;
			arrastreDelta = 0;
			moviendo = true;
			irA(indice, true);
		}
		track.addEventListener('pointerup', soltarArrastre);
		track.addEventListener('pointercancel', soltarArrastre);

		/* El 2º intento (touchmove + preventDefault una vez el gesto se define como horizontal,
		   dejando "touch-action: pan-y" para que el navegador se encargue el solo de lo vertical)
		   seguia sin responder EN ALGUNAS PAGINAS (home, mis-libros) aunque SI funcionaba en
		   otras (carrito) con el MISMO codigo. La explicacion: con "pan-y" declarado, el propio
		   navegador puede decidir POR SU CUENTA, nada mas notar algo de componente vertical en el
		   primerisimo touchmove, que esto es un scroll de pagina — y ahi gana el la carrera
		   contra nuestro "preventDefault()" (que llega un pelin tarde). Cuanto mas larga la
		   pagina (home/mis-libros) mas facil que el dedo real tenga ese pelin de vertical y el
		   navegador se adelante; en una pagina corta (carrito) es mas raro que pase, por eso
		   "parecia" que solo fallaba ahi. Arreglo de raiz: en vez de dejarle al navegador el eje
		   vertical "de regalo" (con pan-y), le quitamos los DOS ejes ("touch-action: none" en el
		   CSS) para que nunca pueda decidir nada el solo — el gesto entero pasa siempre por nuestro
		   JS desde el primer instante, sin carrera que perder. Si resulta ser vertical, scrolleamos
		   la pagina nosotros mismos a mano (mismo efecto para quien lo usa, pero decidido aqui). */
		var tactilX = 0, tactilY = 0, tactilBase = 0, tactilEje = null, tactilScrollY = 0;
		track.addEventListener('touchstart', function (e) {
			if (moviendo || !n) return;
			var t = e.touches[0];
			tactilX = t.clientX;
			tactilY = t.clientY;
			tactilBase = -indice * paso();
			tactilScrollY = window.scrollY;
			tactilEje = null;
		}, { passive: true });
		track.addEventListener('touchmove', function (e) {
			if (moviendo || !n || !e.touches.length) return;
			var t = e.touches[0];
			var dx = t.clientX - tactilX;
			var dy = t.clientY - tactilY;
			if (tactilEje === null) {
				if (Math.abs(dx) < 8 && Math.abs(dy) < 8) return;
				tactilEje = Math.abs(dx) > Math.abs(dy) ? 'x' : 'y';
				if (tactilEje === 'x') track.classList.add('is-saltando');
			}
			e.preventDefault();
			if (tactilEje === 'x') {
				track.style.transform = 'translateX(' + (tactilBase + dx) + 'px)';
			} else {
				window.scrollTo(window.scrollX, tactilScrollY - dy);
			}
		}, { passive: false });
		function soltarTactil(e) {
			if (tactilEje !== 'x') { tactilEje = null; return; }
			track.classList.remove('is-saltando');
			var t = e.changedTouches && e.changedTouches[0];
			var dx = t ? t.clientX - tactilX : 0;
			var umbral = paso() * 0.2;
			if (dx < -umbral) indice++;
			else if (dx > umbral) indice--;
			tactilEje = null;
			moviendo = true;
			irA(indice, true);
		}
		track.addEventListener('touchend', soltarTactil);
		track.addEventListener('touchcancel', soltarTactil);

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

/* Confirmado con el propio iPad: el carrusel SOLO respondia al dedo mientras el panel de
   diagnostico de abajo estaba activo, y dejaba de responder en cuanto se quitaba "?er-debug-touch"
   de la URL — pese a que ese panel no toca el carrusel para nada, solo "escucha" eventos touch a
   nivel de documento. Eso delata una optimizacion del propio navegador (Safari/Chrome en iPad
   comparten motor WebKit): si NO detecta NINGUN listener de touch "no pasivo" en la pagina,
   puede decidir resolver el scroll el solo, en otro hilo, SIN pasar nunca por nuestro JavaScript
   — de ah que un "touch-action:none" y un "preventDefault()" bien puestos no sirvan de nada si el
   navegador ni siquiera llega a consultarlos. Este listener (vacio, no hace nada el mismo) fuerza
   al navegador a consultar siempre a nuestro JS antes de decidir, para TODA la pagina — por eso
   se deja puesto de forma permanente, no solo en modo diagnostico. */
document.addEventListener('touchmove', function () {}, { passive: false });

/* Panel de diagnóstico TEMPORAL para el problema del dedo en el carrusel de libros en tablet.
   Solo se activa con "?er-debug-touch" en la URL (no afecta a nadie más). Muestra en pantalla,
   en texto grande, cada evento touch/pointer que de verdad dispara el navegador y en qué
   elemento, para ver desde el propio iPad qué está pasando sin necesitar herramientas de
   desarrollador. Quitar este bloque entero cuando el problema esté resuelto y confirmado. */
(function () {
	if (window.location.search.indexOf('er-debug-touch') === -1) return;

	var caja = document.createElement('div');
	caja.style.cssText = 'position:fixed;left:0;right:0;bottom:0;max-height:55vh;overflow:auto;' +
		'background:rgba(0,0,0,.88);color:#0f0;font:12px/1.4 monospace;padding:8px;z-index:999999;' +
		'white-space:pre-wrap;pointer-events:none;';
	document.body.appendChild(caja);

	var lineas = [];
	function log(msg) {
		lineas.push(msg);
		if (lineas.length > 40) lineas.shift();
		caja.textContent = lineas.join('\n');
		caja.scrollTop = caja.scrollHeight;
	}

	function describirBlanco(t) {
		if (!t) return '?';
		var c = (t.className && typeof t.className === 'string') ? '.' + t.className.trim().split(/\s+/).join('.') : '';
		return t.tagName + c;
	}

	['touchstart', 'touchmove', 'touchend', 'touchcancel'].forEach(function (tipo) {
		document.addEventListener(tipo, function (e) {
			var n = e.touches ? e.touches.length : 0;
			var t0 = e.touches && e.touches[0];
			log(tipo + ' toques=' + n + ' en ' + describirBlanco(e.target) +
				(t0 ? ' x=' + Math.round(t0.clientX) + ' y=' + Math.round(t0.clientY) : '') +
				' defaultPrevented=' + e.defaultPrevented);
		}, { capture: true, passive: true });
	});
	['pointerdown', 'pointermove', 'pointerup', 'pointercancel'].forEach(function (tipo) {
		document.addEventListener(tipo, function (e) {
			log(tipo + ' tipo=' + e.pointerType + ' en ' + describirBlanco(e.target) +
				' x=' + Math.round(e.clientX) + ' y=' + Math.round(e.clientY));
		}, { capture: true });
	});

	log('Panel de diagnostico activo. Desliza el dedo sobre el carrusel de libros.');
})();
