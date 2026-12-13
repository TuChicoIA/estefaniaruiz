(function () {
	document.querySelectorAll('[data-er-tabs]').forEach(function (grupo) {
		var btns = grupo.querySelectorAll('.er-ficha-tabs__btn');
		var paneles = grupo.querySelectorAll('.er-ficha-tabs__panel');
		btns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var tab = btn.getAttribute('data-tab');
				btns.forEach(function (b) {
					b.classList.toggle('is-active', b === btn);
					b.setAttribute('aria-selected', b === btn ? 'true' : 'false');
				});
				paneles.forEach(function (p) { p.classList.toggle('is-active', p.getAttribute('data-panel') === tab); });
			});
		});
	});
})();
