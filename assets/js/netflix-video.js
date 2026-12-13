(function () {
	var container = document.querySelector('.er-netflix__video');
	if (!container) return;

	var id = container.getAttribute('data-youtube-id');
	var holder = container.querySelector('.er-netflix__player');
	var playBtn = container.querySelector('.er-netflix__play');
	if (!id || !holder || !playBtn) return;

	var player = null;
	var cargado = false;

	function onStateChange(e) {
		if (e.data === YT.PlayerState.PLAYING) {
			container.classList.add('is-playing');
		} else if (e.data === YT.PlayerState.PAUSED || e.data === YT.PlayerState.ENDED) {
			container.classList.remove('is-playing');
		}
	}

	function initPlayer(iframe) {
		player = new YT.Player(iframe, {
			events: {
				onReady: function () { player.playVideo(); },
				onStateChange: onStateChange
			}
		});
	}

	function cargarYReproducir() {
		if (cargado) {
			if (player && player.playVideo) player.playVideo();
			return;
		}
		cargado = true;

		var iframe = document.createElement('iframe');
		iframe.src = 'https://www.youtube-nocookie.com/embed/' + id +
			'?enablejsapi=1&controls=0&rel=0&modestbranding=1&iv_load_policy=3&disablekb=1&playsinline=1&fs=0&autoplay=1';
		iframe.setAttribute('frameborder', '0');
		iframe.setAttribute('allow', 'autoplay; encrypted-media; picture-in-picture');
		iframe.setAttribute('allowfullscreen', '');
		holder.appendChild(iframe);

		if (window.YT && window.YT.Player) {
			initPlayer(iframe);
		} else {
			var tag = document.createElement('script');
			tag.src = 'https://www.youtube.com/iframe_api';
			document.head.appendChild(tag);
			var prev = window.onYouTubeIframeAPIReady;
			window.onYouTubeIframeAPIReady = function () {
				if (prev) prev();
				initPlayer(iframe);
			};
		}
	}

	playBtn.addEventListener('click', function () {
		container.classList.add('is-playing');
		cargarYReproducir();
	});
})();
