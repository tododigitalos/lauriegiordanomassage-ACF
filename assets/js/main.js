/* Todo ACF — JS natif, sans dépendance. Header réduit au scroll ; menu mobile accessible (aria-expanded, Échap). */
(function () {
	'use strict';
	// Header rétractable : classe is-shrunk dès que la page a défilé de quelques pixels.
	var header = document.querySelector('.site-header');
	if (!header) { return; }
	var ticking = false;
	function update() {
		header.classList.toggle('is-shrunk', window.scrollY > 40);
		ticking = false;
	}
	window.addEventListener('scroll', function () {
		if (!ticking) { ticking = true; requestAnimationFrame(update); }
	}, { passive: true });
	update();
})();

(function () {
	'use strict';
	// Sections épinglées (recouvrement au scroll) : une section plus haute que l'écran
	// s'arrête quand son bas atteint le bas de l'écran (top négatif), pas quand son haut touche le haut.
	var pinned = document.querySelectorAll('.block.is-pinned');
	if (!pinned.length) { return; }
	function measure() {
		Array.prototype.forEach.call(pinned, function (el) {
			var gap = window.innerHeight - el.offsetHeight;
			// Section plus basse que l'écran posée sur une autre section épinglée : elle s'arrête quand elle est
			// entièrement visible (son bas sur le bas de l'écran), la section du dessous restant visible au-dessus.
			var prev = el.previousElementSibling;
			var onPinned = prev && prev.classList.contains('is-pinned');
			el.style.setProperty('--pin-top', (onPinned ? gap : Math.min(0, gap)) + 'px');
		});
	}
	measure();
	window.addEventListener('resize', measure);
	window.addEventListener('load', measure);
	if ('ResizeObserver' in window) {
		var ro = new ResizeObserver(measure);
		Array.prototype.forEach.call(pinned, function (el) { ro.observe(el); });
	}
})();

(function () {
	'use strict';
	var toggle = document.querySelector('.menu-toggle');
	var nav = document.getElementById(toggle ? toggle.getAttribute('aria-controls') : '') || document.querySelector('.site-nav');
	if (!toggle || !nav) { return; }

	function setOpen(open) {
		nav.classList.toggle('is-open', open);
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
	}
	toggle.addEventListener('click', function () {
		setOpen(toggle.getAttribute('aria-expanded') !== 'true');
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && nav.classList.contains('is-open')) {
			setOpen(false);
			toggle.focus();
		}
	});
})();


/*
 * Bouton « Back to top » : visible après un écran de défilement. Au clavier, le focus revient au lien d'évitement.
 */
(function () {
	'use strict';
	var button = document.querySelector('.back-to-top');
	if (!button) { return; }
	button.hidden = false;
	var ticking = false;
	function update() {
		ticking = false;
		var show = window.scrollY > window.innerHeight;
		button.classList.toggle('is-visible', show);
		if (!show && document.activeElement === button) { button.blur(); }
	}
	window.addEventListener('scroll', function () {
		if (!ticking) { ticking = true; window.requestAnimationFrame(update); }
	}, { passive: true });
	button.addEventListener('click', function (e) {
		var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
		if (e.detail === 0) { // activé au clavier
			var target = document.querySelector('.skip-link') || document.querySelector('.site-logo');
			if (target) { target.focus({ preventScroll: true }); }
		}
	});
	update();
})();
