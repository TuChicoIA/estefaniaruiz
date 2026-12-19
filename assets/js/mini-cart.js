(function () {
	if (typeof erMiniCart === 'undefined') return;

	var panel = document.getElementById('er-mini-cart');
	var cartLink = document.getElementById('er-cart-link');
	if (!panel || !cartLink) return;

	var cerrar = panel.querySelector('.er-mini-cart__cerrar');
	var seguir = panel.querySelector('.er-mini-cart__seguir');
	var itemImg = panel.querySelector('.er-mini-cart__item img');
	var itemTitulo = panel.querySelector('.er-mini-cart__titulo');
	var verBtn = document.getElementById('er-mini-cart-ver');
	var pagarBtn = document.getElementById('er-mini-cart-pagar');
	var contador = document.getElementById('er-cart-count');

	verBtn.href = erMiniCart.cartUrl;
	pagarBtn.href = erMiniCart.checkoutUrl;

	function cerrarPanel() { panel.classList.remove('is-abierto'); }
	function abrirPanel() { panel.classList.add('is-abierto'); }

	cerrar.addEventListener('click', cerrarPanel);
	seguir.addEventListener('click', cerrarPanel);
	document.addEventListener('click', function (ev) {
		if (panel.classList.contains('is-abierto') && !panel.contains(ev.target) && ev.target !== cartLink && !cartLink.contains(ev.target)) {
			cerrarPanel();
		}
	});
	document.addEventListener('keydown', function (ev) {
		if (ev.key === 'Escape') cerrarPanel();
	});

	function datosDesde(enlace) {
		var contenedor = enlace.closest('.er-libro, .er-ficha, .er-tienda-slider__slide') || document;
		var img = contenedor.querySelector('.er-libro__portada, .er-ficha__portada img, .er-tienda-slider__portada img') || contenedor.querySelector('img');
		var titulo = contenedor.querySelector('h1, h2, h3');
		return {
			imgSrc: img ? img.currentSrc || img.src : '',
			imgAlt: img ? img.alt : '',
			titulo: titulo ? titulo.textContent.trim() : ''
		};
	}

	function idDesdeHref(href) {
		var m = href.match(/[?&]add-to-cart=(\d+)/);
		return m ? m[1] : null;
	}

	document.addEventListener('click', function (ev) {
		var enlace = ev.target.closest('a[href*="add-to-cart="]');
		if (!enlace) return;
		var productId = idDesdeHref(enlace.getAttribute('href'));
		if (!productId) return;
		ev.preventDefault();

		var datos = datosDesde(enlace);
		var form = new FormData();
		form.append('product_id', productId);
		form.append('quantity', '1');

		fetch(erMiniCart.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: form })
			.then(function (r) { return r.json(); })
			.then(function (data) {
				if (!data || data.error) {
					window.location.href = enlace.href;
					return;
				}
				if (contador) {
					contador.textContent = String((parseInt(contador.textContent, 10) || 0) + 1);
				}
				itemImg.src = datos.imgSrc;
				itemImg.alt = datos.imgAlt;
				itemTitulo.textContent = datos.titulo;
				abrirPanel();
			})
			.catch(function () { window.location.href = enlace.href; });
	});
})();
