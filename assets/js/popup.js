/**
 * Poplienzo - lógica del popup.
 *
 * Config (inyectada por wp_add_inline_script):
 *   var poplienzoConfig = { autoclose: bool, seconds: int };
 */
(function () {
	'use strict';

	var overlay = document.getElementById('ppOverlay');
	var closeBtn = document.getElementById('ppClose');
	if (!overlay || !closeBtn) {
		return;
	}

	var config = window.poplienzoConfig || {};
	var autoclose = config.autoclose === true;
	var seconds = Math.max(1, parseInt(config.seconds, 10) || 20);

	var autoCloseTimer = null;
	var isClosed = false;
	var previouslyFocused = null;

	function openPopup() {
		if (isClosed) {
			return;
		}
		previouslyFocused = document.activeElement;
		overlay.style.display = 'flex';
		overlay.setAttribute('aria-hidden', 'false');
		overlay.classList.add('pp-open');
		closeBtn.focus();
		if (autoclose) {
			autoCloseTimer = window.setTimeout(closePopup, seconds * 1000);
		}
	}

	function closePopup() {
		if (isClosed) {
			return;
		}
		isClosed = true;
		if (autoCloseTimer) {
			window.clearTimeout(autoCloseTimer);
			autoCloseTimer = null;
		}
		overlay.classList.remove('pp-open');
		overlay.setAttribute('aria-hidden', 'true');
		window.setTimeout(function () {
			overlay.style.display = 'none';
		}, 250);
		if (previouslyFocused && typeof previouslyFocused.focus === 'function') {
			previouslyFocused.focus();
		}
	}

	closeBtn.addEventListener('click', closePopup);

	// Cerrar con clic en el fondo (solo si el clic es directamente en el overlay).
	overlay.addEventListener('click', function (e) {
		if (e.target === overlay) {
			closePopup();
		}
	});

	// Cerrar con tecla Escape.
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && overlay.classList.contains('pp-open')) {
			closePopup();
		}
	});

	// Cerrar con rueda o gesto de trackpad hacia abajo (como en Proquicesa).
	// Solo se cierra si el movimiento es netamente vertical hacia abajo;
	// arriba, horizontal o zoom no cierran.
	window.addEventListener('wheel', function (e) {
		if (!overlay.classList.contains('pp-open')) {
			return;
		}
		var deltaY = e.deltaY;
		var deltaX = e.deltaX;
		// Ignorar zoom (ctrl + rueda) y movimientos horizontales.
		if (e.ctrlKey) {
			return;
		}
		if (Math.abs(deltaX) > Math.abs(deltaY)) {
			return;
		}
		if (deltaY > 0) {
			closePopup();
		}
	}, { passive: true });

	// Apertura: 250 ms tras cargar la página.
	window.addEventListener('load', function () {
		window.setTimeout(openPopup, 250);
	});
})();
