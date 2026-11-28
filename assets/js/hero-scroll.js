(function () {
	var stage = document.getElementById('hero-stage');
	if (!stage) return;
	var h1 = document.querySelector('.er-hero-scroll h1');

	var els = document.querySelectorAll('.er-hero-scroll .w, .er-hero-scroll .ph, .er-hero-scroll .tx, .er-hero-scroll h1 span');
	els.forEach(function (e) {
		e.style.transform = 'none';
		e.style.opacity = 1;
	});

	var HEADER_H = 76;

	function scaleFactor() {
		return Math.min(innerWidth / 1920, (innerHeight - HEADER_H) / 1080);
	}

	function fit() {
		var sc = scaleFactor();
		stage.style.transform = 'translate(' + (-960 * sc) + 'px,' + (-460 * sc) + 'px) scale(' + sc + ')';
	}

	function fitH1() {
		h1.style.fontSize = '150px';
		var sc = scaleFactor();
		var w = h1.getBoundingClientRect().width / sc;
		if (w > 0) h1.style.fontSize = (150 * 888 / w) + 'px';
	}

	addEventListener('resize', function () { fit(); fitH1(); });
	fit();
	fitH1();
	if (document.fonts && document.fonts.ready) {
		document.fonts.ready.then(fitH1);
	}
})();
