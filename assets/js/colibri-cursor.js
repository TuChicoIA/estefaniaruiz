(function () {
	if (window.matchMedia('(pointer: coarse)').matches) return;
	if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

	var el = document.querySelector('.er-colibri');
	if (!el) return;

	var mouseX = window.innerWidth / 2;
	var mouseY = window.innerHeight / 2;
	var x = mouseX;
	var y = mouseY;
	var lastX = x;
	var facing = 1;
	var started = false;
	var isFlying = false;
	var flyAmount = 0;

	document.addEventListener('mousemove', function (e) {
		mouseX = e.clientX;
		mouseY = e.clientY;
		if (!started) {
			x = mouseX;
			y = mouseY;
			lastX = x;
			started = true;
			el.classList.add('is-visible');
		}
	});

	document.addEventListener('mouseleave', function () {
		el.classList.remove('is-visible');
	});

	function tick() {
		x += (mouseX - x) * 0.1;
		y += (mouseY - y) * 0.1;

		var vx = x - lastX;
		var vyGap = mouseY - y;
		lastX = x;

		// el pico siempre mira hacia el lado donde está el cursor
		if (vx > 0.3) facing = -1;
		else if (vx < -0.3) facing = 1;

		var tilt = Math.max(-16, Math.min(16, vyGap * 0.2));

		var distToTarget = Math.hypot(mouseX - x, mouseY - y);
		var flying = distToTarget > 10;
		if (flying !== isFlying) {
			isFlying = flying;
			el.classList.toggle('is-flying', isFlying);
		}
		// 0 = posado/vertical, 1 = volando en horizontal (como bird4.svg)
		flyAmount += ((isFlying ? 1 : 0) - flyAmount) * 0.18;

		var bodyLean = flyAmount * -34;
		var stretch = 1 + flyAmount * 0.08;

		el.style.transform =
			'translate(' + (x - 23) + 'px,' + (y - 33) + 'px) scaleX(' + facing + ') scaleY(' + stretch + ') rotate(' + ((tilt + bodyLean) * facing) + 'deg)';

		requestAnimationFrame(tick);
	}

	requestAnimationFrame(tick);
})();
