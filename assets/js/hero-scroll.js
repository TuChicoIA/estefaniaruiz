(function () {
	var stage = document.getElementById('hero-stage');
	var track = document.getElementById('hero-track');
	if (!stage || !track) return;
	var h1 = document.querySelector('.er-hero-scroll h1');

	var els = [].map.call(document.querySelectorAll('.er-hero-scroll [data-a]'), function (e) {
		return { e: e, a: JSON.parse(e.getAttribute('data-a')) };
	});
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var c = function (v) { return Math.max(0, Math.min(1, v)); };
	var out = function (t) { return 1 - Math.pow(1 - t, 3); };
	var inn = function (t) { return t * t * t; };

	function fit() {
		var sc = Math.min(innerWidth / 1920, innerHeight / 1080);
		stage.style.transform = 'translate(' + (-960 * sc) + 'px,' + (-540 * sc) + 'px) scale(' + sc + ')';
	}

	function fitH1() {
		h1.style.fontSize = '150px';
		var sc = Math.min(innerWidth / 1920, innerHeight / 1080);
		var w = h1.getBoundingClientRect().width / sc;
		if (w > 0) h1.style.fontSize = (150 * 888 / w) + 'px';
	}

	function draw() {
		var r = track.getBoundingClientRect();
		var p = reduce ? 0.7 : c(-r.top / (r.height - innerHeight));
		var q = c((p - 0.84) / 0.16);
		var ex = inn(q);
		els.forEach(function (o) {
			var a = o.a;
			var t = c((p - a.s) / (a.e - a.s));
			var k = 1 - out(t);
			var dx = a.dx * k + a.x.dx * ex;
			var dy = a.dy * k + a.x.dy * ex;
			var rot = a.r * k + a.x.r * ex;
			o.e.style.transform = 'translate(' + dx + 'px,' + dy + 'px) rotate(' + rot + 'deg)';
			var fl = o.e.classList.contains('tx') ? 0 : 0.55;
			o.e.style.opacity = (fl + (1 - fl) * Math.min(1, t * 1.6)) * (1 - ex);
		});
	}

	var tick = false;
	function on() {
		if (!tick) {
			tick = true;
			requestAnimationFrame(function () { tick = false; draw(); });
		}
	}

	addEventListener('scroll', on, { passive: true });
	addEventListener('resize', function () { fit(); fitH1(); on(); });
	fit();
	draw();
	if (document.fonts && document.fonts.ready) {
		document.fonts.ready.then(function () { fitH1(); draw(); });
	}
})();
