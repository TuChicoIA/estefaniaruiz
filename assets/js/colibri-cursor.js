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
		var vy = mouseY - y;
		lastX = x;

		if (vx > 0.3) facing = 1;
		else if (vx < -0.3) facing = -1;

		var tilt = Math.max(-16, Math.min(16, vy * 0.2));

		el.style.transform =
			'translate(' + (x - 36) + 'px,' + (y - 40) + 'px) scaleX(' + facing + ') rotate(' + (tilt * facing) + 'deg)';

		requestAnimationFrame(tick);
	}

	requestAnimationFrame(tick);
})();
