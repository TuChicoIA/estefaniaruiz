/* Herramienta temporal de ajuste visual para los elementos flotantes posicionados a mano
   ("Mi historia" y el árbol de fondo de testimonios). Se activa solo con ?er-ajustar en la
   URL. Arrastra para mover; usa los botones del panel (o las flechas / "," "." / "[" "]" con
   un elemento seleccionado) para tamaño, rotación y orden de capas (adelante/atrás).

   Importante: nunca se mide con getBoundingClientRect() sobre estos elementos, porque están
   rotados (--r) y esa medida devuelve la caja englobante rotada (más grande que el ancho
   real), no el ancho/posición CSS real. Para eso se usan offsetLeft/offsetTop/offsetWidth,
   que reflejan el box CSS sin el efecto del transform.

   Cada grupo define un "wrap" (contenedor position:relative/absolute que sirve de base para
   los porcentajes) y, si aplica, un "reveal" (elemento al que hay que añadirle is-in para que
   los elementos con scroll-reveal se vean mientras se ajustan). */
(function () {
	if (window.location.search.indexOf('er-ajustar') === -1) return;

	/* La cabecera (position:sticky, z-index:100) y envoltorios como .er-hero2__nubes (z-index
	   alto, pensado para quedar encima de la foto) tapan el clic de elementos que quedan
	   detrás suyo (p.ej. el rótulo "Estefanía"/"Ruiz" sangra por encima del hero, bajo la
	   cabecera). Mientras el ajustador está activo bajamos la cabecera al fondo para que nada
	   quede inalcanzable con el ratón. */
	var cabecera = document.querySelector('.er-header');
	if (cabecera) cabecera.style.zIndex = 0;

	var GRUPOS = [
		{ reveal: '.er-conectamos__cuerpo', wrap: '.er-historia__flotantes' },
		{ reveal: null, wrap: '.er-testimonios__fondo' },
		{ reveal: null, wrap: '.er-contacto-cita' },
		{ reveal: null, wrap: '.er-tienda-slider__slide' },
		{ reveal: null, wrap: '.er-hero2__nubes' }
	];

	var items = [];
	var wrapOf = new Map();
	var rot = new Map();
	var z = new Map();

	GRUPOS.forEach(function (g) {
		var wrap = document.querySelector(g.wrap);
		if (!wrap) return;
		if (g.reveal) {
			var reveal = document.querySelector(g.reveal);
			if (reveal) reveal.classList.add('is-in');
		}
		/* Ojo: NO se pone wrap.style.pointerEvents = 'auto' aquí. Si el wrap (p.ej.
		   .er-hero2__nubes, con pointer-events:none pero z-index alto para ir sobre la foto)
		   pasara a 'auto' entero, su área completa (inset:0) taparía el clic de cualquier
		   cosa con menos z-index debajo suyo. Basta con poner 'auto' en cada <img> hijo: un
		   descendiente con pointer-events:auto recibe clics aunque su padre tenga 'none'. */
		Array.prototype.forEach.call(wrap.children, function (img) {
			if (img.tagName !== 'IMG') return;
			items.push(img);
			wrapOf.set(img, wrap);
			img.style.pointerEvents = 'auto';
			img.style.cursor = 'move';
			img.style.maxWidth = 'none'; /* si no, el "max-width:100%" global de <img> frena el crecimiento al pasar del ancho del wrap */
			img.style.outline = '1px dashed rgba(200,30,30,.65)';
			var cs = getComputedStyle(img);
			rot.set(img, parseFloat(cs.getPropertyValue('--r')) || 0);
			var zi = parseInt(cs.zIndex, 10);
			z.set(img, isNaN(zi) ? 0 : zi);
		});
	});

	var fotoEl = document.querySelector('.er-tienda-slider__portada--foto');
	if (!items.length && !fotoEl) return;

	function cls(img) {
		return Array.prototype.find.call(img.classList, function (c) { return c.indexOf('--') !== -1; });
	}

	// ---- medidas (inmunes a la rotación: offset*, no getBoundingClientRect) ----
	function widthPct(img) { var w = wrapOf.get(img); return img.offsetWidth / w.clientWidth * 100; }
	function leftPct(img) { var w = wrapOf.get(img); return img.offsetLeft / w.clientWidth * 100; }
	function topPct(img) { var w = wrapOf.get(img); return img.offsetTop / w.clientHeight * 100; }

	// ---- HUD ----
	// Envoltorio fijo con un botón de ocultar/mostrar siempre visible, para poder ver el
	// diseño debajo del panel (sobre todo en anchos de móvil, donde el panel tapa casi todo).
	var hudOuter = document.createElement('div');
	hudOuter.style.cssText = 'position:fixed;top:8px;right:8px;z-index:99999;display:flex;' +
		'flex-direction:column;align-items:flex-end;gap:6px;max-width:calc(100vw - 16px);';

	var toggleBtn = document.createElement('button');
	toggleBtn.style.cssText = 'font:12px/1 monospace;padding:8px 12px;cursor:pointer;background:#1c1c1c;' +
		'color:#eee;border:1px solid #555;border-radius:6px;box-shadow:0 4px 18px rgba(0,0,0,.4);';
	hudOuter.appendChild(toggleBtn);

	var hud = document.createElement('div');
	hud.style.cssText = 'background:#1c1c1c;color:#eee;' +
		'font:11px/1.5 monospace;padding:10px 12px;width:min(300px, calc(100vw - 16px));max-height:80vh;overflow:auto;' +
		'border-radius:6px;box-shadow:0 4px 18px rgba(0,0,0,.4)';
	hudOuter.appendChild(hud);

	var panelOculto = window.innerWidth <= 480;
	function pintarToggle() { toggleBtn.textContent = panelOculto ? 'Mostrar panel ▸' : 'Ocultar panel ▾'; }
	function aplicarToggle() { hud.style.display = panelOculto ? 'none' : 'block'; pintarToggle(); }
	toggleBtn.addEventListener('click', function () { panelOculto = !panelOculto; aplicarToggle(); });
	aplicarToggle();

	var selLabel = document.createElement('div');
	selLabel.style.cssText = 'margin-bottom:2px;font-weight:bold;color:#9ad;';
	var selStats = document.createElement('div');
	selStats.style.cssText = 'margin-bottom:6px;color:#bbb;';

	function mkBtn(label) {
		var b = document.createElement('button');
		b.textContent = label;
		b.style.cssText = 'font:12px/1 monospace;padding:6px 8px;cursor:pointer;margin:2px 3px 2px 0;';
		return b;
	}

	var selectRow = document.createElement('select');
	selectRow.style.cssText = 'width:100%;margin-bottom:8px;font:12px/1.4 monospace;padding:4px;';
	items.forEach(function (img, n) {
		var opt = document.createElement('option');
		opt.value = n;
		opt.textContent = cls(img);
		selectRow.appendChild(opt);
	});
	selectRow.addEventListener('change', function () { select(items[parseInt(selectRow.value, 10)]); });

	var row1 = document.createElement('div');
	var btnMinus = mkBtn('− tamaño');
	var btnPlus = mkBtn('+ tamaño');
	row1.appendChild(btnMinus);
	row1.appendChild(btnPlus);

	var row2 = document.createElement('div');
	var btnRotL = mkBtn('⟲ rotar');
	var btnRotR = mkBtn('rotar ⟳');
	row2.appendChild(btnRotL);
	row2.appendChild(btnRotR);

	var row3 = document.createElement('div');
	var btnBack = mkBtn('⬇ atrás');
	var btnFront = mkBtn('adelante ⬆');
	row3.appendChild(btnBack);
	row3.appendChild(btnFront);

	/* Botones de mover: en tablet/móvil no hay flechas de teclado ni se puede arrastrar bien
	   con el dedo sobre un elemento pequeño, así que esto es la forma fiable de reposicionar. */
	var row4 = document.createElement('div');
	var btnUp = mkBtn('↑');
	var btnDown = mkBtn('↓');
	var btnLeft = mkBtn('←');
	var btnRight = mkBtn('→');
	row4.appendChild(btnUp);
	row4.appendChild(btnDown);
	row4.appendChild(btnLeft);
	row4.appendChild(btnRight);

	var hint = document.createElement('div');
	hint.style.cssText = 'margin-top:8px;color:#999;';
	hint.textContent = 'Si "Copiar" no funciona: haz clic en el texto (se selecciona solo) y Ctrl+C.';

	var pre = document.createElement('textarea');
	pre.readOnly = true;
	pre.style.cssText = 'margin:10px 0 8px;width:100%;height:150px;white-space:pre;border-top:1px solid #444;' +
		'padding-top:8px;background:transparent;color:#eee;font:11px/1.5 monospace;border:0;border-top:1px solid #444;resize:vertical;';
	pre.addEventListener('click', function () { pre.select(); });
	pre.addEventListener('focus', function () { pre.select(); });

	var btnCopy = mkBtn('Copiar CSS');
	btnCopy.addEventListener('click', function () {
		pre.select();
		var ok = false;
		try { ok = document.execCommand('copy'); } catch (e) {}
		if (!ok && navigator.clipboard) {
			navigator.clipboard.writeText(pre.value).then(function () {
				btnCopy.textContent = 'Copiado ✓';
				setTimeout(function () { btnCopy.textContent = 'Copiar CSS'; }, 1200);
			}).catch(function () {
				btnCopy.textContent = 'No se pudo, selecciona y Ctrl+C';
				setTimeout(function () { btnCopy.textContent = 'Copiar CSS'; }, 2000);
			});
			return;
		}
		btnCopy.textContent = ok ? 'Copiado ✓' : 'Selecciona y Ctrl+C';
		setTimeout(function () { btnCopy.textContent = 'Copiar CSS'; }, 1500);
	});

	hud.appendChild(selLabel);
	hud.appendChild(selStats);
	hud.appendChild(selectRow);
	hud.appendChild(row1);
	hud.appendChild(row2);
	hud.appendChild(row3);
	hud.appendChild(row4);
	hud.appendChild(pre);
	hud.appendChild(btnCopy);
	hud.appendChild(hint);

	if (fotoEl) {
		var fotoWrap = document.createElement('div');
		fotoWrap.style.cssText = 'margin-top:10px;padding-top:8px;border-top:1px solid #444;';
		var fotoLabel = document.createElement('div');
		fotoLabel.style.cssText = 'margin-bottom:2px;font-weight:bold;color:#9ad;';
		fotoLabel.textContent = 'Foto del pack';
		var fotoStats = document.createElement('div');
		fotoStats.style.cssText = 'margin-bottom:6px;color:#bbb;';

		var fRow1 = document.createElement('div');
		var fMinus = mkBtn('− tamaño');
		var fPlus = mkBtn('+ tamaño');
		fRow1.appendChild(fMinus);
		fRow1.appendChild(fPlus);

		var fRow2 = document.createElement('div');
		var fRotL = mkBtn('⟲ rotar');
		var fRotR = mkBtn('rotar ⟳');
		fRow2.appendChild(fRotL);
		fRow2.appendChild(fRotR);

		var fRow3 = document.createElement('div');
		var fBack = mkBtn('⬇ atrás');
		var fFront = mkBtn('adelante ⬆');
		fRow3.appendChild(fBack);
		fRow3.appendChild(fFront);

		var fRow4 = document.createElement('div');
		var fLeft = mkBtn('← mover');
		var fRight = mkBtn('mover →');
		fRow4.appendChild(fLeft);
		fRow4.appendChild(fRight);

		var fHint = document.createElement('div');
		fHint.style.cssText = 'margin-top:6px;color:#999;';
		fHint.textContent = 'Arrastra la foto para moverla.';

		var fCss = document.createElement('textarea');
		fCss.readOnly = true;
		fCss.style.cssText = 'margin-top:8px;width:100%;height:80px;background:transparent;color:#eee;' +
			'font:11px/1.5 monospace;border:0;border-top:1px solid #444;padding-top:6px;resize:vertical;';
		fCss.addEventListener('click', function () { fCss.select(); });
		fCss.addEventListener('focus', function () { fCss.select(); });

		// El tamaño base (flex-basis) nunca cambia: así la caja que reserva la foto en la
		// fila nunca empuja el bloque de texto. El tamaño visual se controla con "scale",
		// que es puramente visual y no afecta al layout de los hermanos.
		var FOTO_BASE_PX = 320;

		function parseFotoTransform() {
			var m = getComputedStyle(fotoEl).transform;
			if (!m || m === 'none') return { x: 0, y: 0, rot: 0, scale: 1 };
			var match = m.match(/matrix\(([^)]+)\)/);
			if (!match) return { x: 0, y: 0, rot: 0, scale: 1 };
			var p = match[1].split(',').map(parseFloat);
			return {
				x: p[4], y: p[5],
				rot: Math.atan2(p[1], p[0]) * 180 / Math.PI,
				scale: Math.sqrt(p[0] * p[0] + p[1] * p[1])
			};
		}

		var fInit = parseFotoTransform();
		var fX = fInit.x, fY = fInit.y, fRot = fInit.rot, fScale = fInit.scale;
		var fZ = parseInt(getComputedStyle(fotoEl).zIndex, 10);
		if (isNaN(fZ)) fZ = 1;

		function renderFotoFull() {
			fotoEl.style.transform = 'translate(' + fX.toFixed(0) + 'px, ' + fY.toFixed(0) + 'px) rotate(' +
				fRot.toFixed(1) + 'deg) scale(' + fScale.toFixed(3) + ')';
			fotoEl.style.zIndex = fZ;
			fotoStats.textContent = 'ancho: ' + Math.round(FOTO_BASE_PX * fScale) + 'px · rot: ' + fRot.toFixed(1) +
				'° · z: ' + fZ + ' · x: ' + fX.toFixed(0) + 'px · y: ' + fY.toFixed(0) + 'px';
			fCss.value = '.er-tienda-slider__portada--foto {\n  flex-basis: ' + FOTO_BASE_PX +
				'px;\n  transform: translate(' + fX.toFixed(0) + 'px, ' + fY.toFixed(0) + 'px) rotate(' +
				fRot.toFixed(1) + 'deg) scale(' + fScale.toFixed(3) + ');\n  z-index: ' + fZ + ';\n}';
		}
		function resizeFotoFull(deltaPx) {
			var widthPx = Math.max(60, FOTO_BASE_PX * fScale + deltaPx);
			fScale = widthPx / FOTO_BASE_PX;
			renderFotoFull();
		}
		function rotateFotoFull(delta) { fRot += delta; renderFotoFull(); }
		function moveFotoFull(dx, dy) { fX += dx; fY += dy; renderFotoFull(); }
		function zFotoFull(front) { fZ += front ? 1 : -1; renderFotoFull(); }

		fMinus.addEventListener('click', function () { resizeFotoFull(-10); });
		fPlus.addEventListener('click', function () { resizeFotoFull(10); });
		fRotL.addEventListener('click', function () { rotateFotoFull(-3); });
		fRotR.addEventListener('click', function () { rotateFotoFull(3); });
		fBack.addEventListener('click', function () { zFotoFull(false); });
		fFront.addEventListener('click', function () { zFotoFull(true); });
		fLeft.addEventListener('click', function () { moveFotoFull(-10, 0); });
		fRight.addEventListener('click', function () { moveFotoFull(10, 0); });

		fotoEl.style.cursor = 'move';
		fotoEl.addEventListener('click', function (ev) { ev.preventDefault(); });
		fotoEl.addEventListener('mousedown', function (startEv) {
			startEv.preventDefault();
			var startX = startEv.clientX, startY = startEv.clientY;
			var baseX = fX, baseY = fY;
			function onMove(ev) {
				fX = baseX + (ev.clientX - startX);
				fY = baseY + (ev.clientY - startY);
				renderFotoFull();
			}
			function onUp() {
				document.removeEventListener('mousemove', onMove);
				document.removeEventListener('mouseup', onUp);
			}
			document.addEventListener('mousemove', onMove);
			document.addEventListener('mouseup', onUp);
		});

		fotoWrap.appendChild(fotoLabel);
		fotoWrap.appendChild(fotoStats);
		fotoWrap.appendChild(fRow1);
		fotoWrap.appendChild(fRow2);
		fotoWrap.appendChild(fRow3);
		fotoWrap.appendChild(fRow4);
		fotoWrap.appendChild(fHint);
		fotoWrap.appendChild(fCss);
		hud.appendChild(fotoWrap);
		renderFotoFull();
	}

	/* ---- Hero móvil (titulo-movil, foto, bloque de texto): cajas sueltas, sin rotación,
	   posicionadas con left/top/width(/height) en % de .er-hero2. Pensado para ajustar con
	   el navegador en anchos de móvil (<=767px), que es donde esta disposición se usa. ---- */
	var HERO_MOVIL = [
		{ sel: '.er-hero2__titulo-movil--estefania', nombre: '"Estefanía" (fondo)', alto: false, z: 1 },
		{ sel: '.er-hero2__titulo-movil--ruiz', nombre: '"Ruiz" (fondo)', alto: false, z: 1 },
		{ sel: '.er-hero2__foto', nombre: 'Foto', alto: true, z: 3 },
		{ sel: '.er-hero2__guion', nombre: '"Mostradora de historias"', alto: false, z: 4 },
		{ sel: '.er-hero2__parrafo', nombre: 'Párrafo', alto: false, z: 4 },
		{ sel: '.er-hero2__botones', nombre: 'Botones (Mis libros / Contacto)', alto: false, z: 10 }
	];
	var heroWrap = document.querySelector('.er-hero2');
	if (heroWrap) {
		var heroBoxWrap = document.createElement('div');
		heroBoxWrap.style.cssText = 'margin-top:10px;padding-top:8px;border-top:1px solid #444;';
		var heroBoxTitle = document.createElement('div');
		heroBoxTitle.style.cssText = 'margin-bottom:6px;font-weight:bold;color:#9ad;';
		heroBoxTitle.textContent = 'Hero móvil (abre con el ancho de un móvil)';
		heroBoxWrap.appendChild(heroBoxTitle);

		var todasLasCss = [];

		HERO_MOVIL.forEach(function (def) {
			var el = document.querySelector(def.sel);
			if (!el) return;
			el.style.pointerEvents = 'auto';
			el.style.cursor = 'move';
			el.style.outline = '1px dashed rgba(30,100,200,.65)';
			el.style.maxWidth = 'none';
			var zVal = def.z;
			/* Se sube muy por encima de todo (cabecera incluida) solo mientras se ajusta, para
			   poder hacer clic en piezas que de normal quedan tapadas (p.ej. el rótulo que
			   sangra por encima del hero, bajo la cabecera sticky). El orden ENTRE estas cajas
			   se mantiene (99999 + zVal), así "adelante/atrás" se ve en vivo; el CSS final que se
			   copia lleva el zVal real, no el 99999. */
			el.style.zIndex = 99999 + zVal;

			var box = document.createElement('div');
			box.style.cssText = 'margin-bottom:10px;';
			var label = document.createElement('div');
			label.style.cssText = 'color:#ddd;margin-bottom:2px;';
			label.textContent = def.nombre;
			var stats = document.createElement('div');
			stats.style.cssText = 'margin-bottom:4px;color:#bbb;';

			var r1 = document.createElement('div');
			var wMinus = mkBtn('− ancho');
			var wPlus = mkBtn('+ ancho');
			r1.appendChild(wMinus);
			r1.appendChild(wPlus);
			if (def.alto) {
				var hMinus = mkBtn('− alto');
				var hPlus = mkBtn('+ alto');
				r1.appendChild(hMinus);
				r1.appendChild(hPlus);
			}

			var r2 = document.createElement('div');
			var btnBack = mkBtn('⬇ atrás');
			var btnFront = mkBtn('adelante ⬆');
			r2.appendChild(btnBack);
			r2.appendChild(btnFront);

			var css = document.createElement('textarea');
			css.readOnly = true;
			css.style.cssText = 'margin-top:6px;width:100%;height:' + (def.alto ? '60px' : '48px') +
				';background:transparent;color:#eee;font:11px/1.5 monospace;border:0;resize:vertical;';
			css.addEventListener('click', function () { css.select(); });
			css.addEventListener('focus', function () { css.select(); });
			todasLasCss.push(css);

			function lp() { return el.offsetLeft / heroWrap.clientWidth * 100; }
			function tp() { return el.offsetTop / heroWrap.clientHeight * 100; }
			function wp() { return el.offsetWidth / heroWrap.clientWidth * 100; }
			function hp() { return el.offsetHeight / heroWrap.clientHeight * 100; }

			function render() {
				var l = lp().toFixed(2), t = tp().toFixed(2), w = wp().toFixed(2);
				stats.textContent = 'left: ' + l + '%  top: ' + t + '%  ancho: ' + w + '%' +
					(def.alto ? '  alto: ' + hp().toFixed(2) + '%' : '') + '  z: ' + zVal;
				css.value = def.sel + ' {\n  left: ' + l + '%;\n  top: ' + t + '%;\n  width: ' + w + '%;' +
					(def.alto ? '\n  height: ' + hp().toFixed(2) + '%;' : '') + '\n  z-index: ' + zVal + ';\n}';
			}

			wMinus.addEventListener('click', function () { el.style.width = Math.max(1, wp() - 2).toFixed(2) + '%'; render(); });
			wPlus.addEventListener('click', function () { el.style.width = (wp() + 2).toFixed(2) + '%'; render(); });
			if (def.alto) {
				hMinus.addEventListener('click', function () { el.style.height = Math.max(1, hp() - 2).toFixed(2) + '%'; render(); });
				hPlus.addEventListener('click', function () { el.style.height = (hp() + 2).toFixed(2) + '%'; render(); });
			}
			btnBack.addEventListener('click', function () { zVal -= 1; el.style.zIndex = 99999 + zVal; render(); });
			btnFront.addEventListener('click', function () { zVal += 1; el.style.zIndex = 99999 + zVal; render(); });

			el.addEventListener('mousedown', function (startEv) {
				startEv.preventDefault();
				var startLeftPct = lp(), startTopPct = tp();
				var startX = startEv.clientX, startY = startEv.clientY;
				var cw = heroWrap.clientWidth, ch = heroWrap.clientHeight;
				function onMove(ev) {
					var dxPct = (ev.clientX - startX) / cw * 100;
					var dyPct = (ev.clientY - startY) / ch * 100;
					el.style.left = (startLeftPct + dxPct).toFixed(2) + '%';
					el.style.top = (startTopPct + dyPct).toFixed(2) + '%';
					render();
				}
				function onUp() {
					document.removeEventListener('mousemove', onMove);
					document.removeEventListener('mouseup', onUp);
				}
				document.addEventListener('mousemove', onMove);
				document.addEventListener('mouseup', onUp);
			});

			box.appendChild(label);
			box.appendChild(stats);
			box.appendChild(r1);
			box.appendChild(r2);
			box.appendChild(css);
			heroBoxWrap.appendChild(box);
			render();
		});

		var btnCopyHero = mkBtn('Copiar CSS del hero móvil');
		btnCopyHero.style.marginTop = '6px';
		btnCopyHero.addEventListener('click', function () {
			var texto = todasLasCss.map(function (ta) { return ta.value; }).join('\n\n');
			var tmp = document.createElement('textarea');
			tmp.value = texto;
			tmp.style.position = 'fixed';
			tmp.style.opacity = '0';
			document.body.appendChild(tmp);
			tmp.select();
			var ok = false;
			try { ok = document.execCommand('copy'); } catch (e) {}
			document.body.removeChild(tmp);
			if (!ok && navigator.clipboard) {
				navigator.clipboard.writeText(texto).then(function () {
					btnCopyHero.textContent = 'Copiado ✓';
					setTimeout(function () { btnCopyHero.textContent = 'Copiar CSS del hero móvil'; }, 1200);
				}).catch(function () {
					btnCopyHero.textContent = 'No se pudo, copia a mano';
					setTimeout(function () { btnCopyHero.textContent = 'Copiar CSS del hero móvil'; }, 2000);
				});
				return;
			}
			btnCopyHero.textContent = ok ? 'Copiado ✓' : 'No se pudo, copia a mano';
			setTimeout(function () { btnCopyHero.textContent = 'Copiar CSS del hero móvil'; }, 1500);
		});
		heroBoxWrap.appendChild(btnCopyHero);

		hud.appendChild(heroBoxWrap);
	}

	document.body.appendChild(hudOuter);

	var selected = null;

	function updateStats() {
		if (!selected) return;
		selStats.textContent = 'ancho: ' + widthPct(selected).toFixed(2) + '%  ·  rot: ' +
			(rot.get(selected) || 0).toFixed(1) + '°  ·  z: ' + z.get(selected);
	}

	function select(img) {
		items.forEach(function (i) { i.style.outlineColor = 'rgba(200,30,30,.65)'; });
		selected = img;
		img.style.outlineColor = 'rgba(30,160,30,.9)';
		selLabel.textContent = cls(img);
		selectRow.value = items.indexOf(img);
		updateStats();
	}

	function setWidthPct(img, pct) {
		img.style.width = Math.max(1, pct).toFixed(2) + '%';
	}

	function resize(img, deltaPct) {
		setWidthPct(img, widthPct(img) + deltaPct);
		updateStats();
		render();
	}

	function rotate(img, deltaDeg) {
		var r = (rot.get(img) || 0) + deltaDeg;
		rot.set(img, r);
		img.style.setProperty('--r', r + 'deg');
		updateStats();
		render();
	}

	function sendZ(img, front) {
		var vals = Array.prototype.map.call(items, function (i) { return z.get(i); });
		var target = front ? Math.max.apply(null, vals) + 1 : Math.min.apply(null, vals) - 1;
		z.set(img, target);
		img.style.zIndex = target;
		updateStats();
		render();
	}

	function move(img, dxPct, dyPct) {
		var l = leftPct(img) + dxPct, t = topPct(img) + dyPct;
		img.style.bottom = '';
		img.style.left = l.toFixed(2) + '%';
		img.style.top = t.toFixed(2) + '%';
		render();
	}

	btnMinus.addEventListener('click', function () { if (selected) resize(selected, -2); });
	btnPlus.addEventListener('click', function () { if (selected) resize(selected, 2); });
	btnRotL.addEventListener('click', function () { if (selected) rotate(selected, -3); });
	btnRotR.addEventListener('click', function () { if (selected) rotate(selected, 3); });
	btnBack.addEventListener('click', function () { if (selected) sendZ(selected, false); });
	btnFront.addEventListener('click', function () { if (selected) sendZ(selected, true); });
	btnUp.addEventListener('click', function () { if (selected) move(selected, 0, -1); });
	btnDown.addEventListener('click', function () { if (selected) move(selected, 0, 1); });
	btnLeft.addEventListener('click', function () { if (selected) move(selected, -1, 0); });
	btnRight.addEventListener('click', function () { if (selected) move(selected, 1, 0); });

	function render() {
		var lastWrap = null;
		var lines = [];
		items.forEach(function (img) {
			var w = wrapOf.get(img);
			if (w !== lastWrap) {
				lines.push('/* ' + (w.className || w.tagName) + ' */');
				lastWrap = w;
			}
			lines.push('.' + cls(img) + ' { left: ' + leftPct(img).toFixed(2) + '%; top: ' + topPct(img).toFixed(2) +
				'%; width: ' + widthPct(img).toFixed(2) + '%; --r: ' + (rot.get(img) || 0).toFixed(1) +
				'deg; z-index: ' + z.get(img) + '; }');
		});
		pre.value = lines.join('\n');
	}

	items.forEach(function (img) {
		img.style.touchAction = 'none'; /* si no, el navegador intercepta el toque para hacer scroll y no llega pointermove */
		img.addEventListener('pointerdown', function (startEv) {
			startEv.preventDefault();
			select(img);
			var wrap = wrapOf.get(img);
			var cRect = wrap.getBoundingClientRect();
			var startLeftPct = leftPct(img);
			var startTopPct = topPct(img);
			var startX = startEv.clientX, startY = startEv.clientY;
			img.style.bottom = '';
			img.setPointerCapture(startEv.pointerId);

			function onMove(ev) {
				var dxPct = (ev.clientX - startX) / cRect.width * 100;
				var dyPct = (ev.clientY - startY) / cRect.height * 100;
				img.style.left = (startLeftPct + dxPct).toFixed(2) + '%';
				img.style.top = (startTopPct + dyPct).toFixed(2) + '%';
				render();
			}
			function onUp() {
				img.removeEventListener('pointermove', onMove);
				img.removeEventListener('pointerup', onUp);
				img.removeEventListener('pointercancel', onUp);
			}
			img.addEventListener('pointermove', onMove);
			img.addEventListener('pointerup', onUp);
			img.addEventListener('pointercancel', onUp);
		});
	});

	document.addEventListener('keydown', function (ev) {
		if (!selected) return;
		var step = ev.shiftKey ? 1 : .1;
		if (ev.key === 'ArrowLeft' || ev.key === 'ArrowRight' || ev.key === 'ArrowUp' || ev.key === 'ArrowDown') {
			ev.preventDefault();
			var lp = leftPct(selected), tp = topPct(selected);
			if (ev.key === 'ArrowLeft') lp -= step;
			if (ev.key === 'ArrowRight') lp += step;
			if (ev.key === 'ArrowUp') tp -= step;
			if (ev.key === 'ArrowDown') tp += step;
			selected.style.bottom = '';
			selected.style.left = lp.toFixed(2) + '%';
			selected.style.top = tp.toFixed(2) + '%';
			render();
		} else if (ev.key === ',') {
			resize(selected, -step * 2);
		} else if (ev.key === '.') {
			resize(selected, step * 2);
		} else if (ev.key === '[') {
			rotate(selected, ev.shiftKey ? -5 : -1);
		} else if (ev.key === ']') {
			rotate(selected, ev.shiftKey ? 5 : 1);
		}
	});

	if (items.length) {
		select(items[0]);
		render();
	}
})();
