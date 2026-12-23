/*
 * Animations d'apparition au défilement — GSAP 3 + ScrollTrigger (inspiré de xavierleber.com).
 *
 * Actif seulement si <html> porte la classe « js-motion » (posée dans le <head> par inc/motion.php,
 * jamais quand le visiteur demande à réduire les animations). Sans JS, tout reste visible.
 *
 * Les effets s'appliquent automatiquement aux éléments communs des sections (surtitre, titre, chapô,
 * boutons, listes, cartes, images, chiffres clés). Une section réglée « Sans animation » dans le
 * back-office porte data-motion="off" et n'est pas animée.
 * Un template peut imposer un effet : data-m="fade|up|words|rows|stagger|grid|buttons|image|slide".
 * Les états de départ (contenu masqué avant le script) sont dans assets/css/motion.css : garder les
 * sélecteurs des deux fichiers alignés.
 */
(function () {
	'use strict';
	var d = document;
	var html = d.documentElement;
	var gsap = window.gsap;
	var ScrollTrigger = window.ScrollTrigger;

	if (!html.classList.contains('js-motion') || !gsap || !ScrollTrigger || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		html.classList.remove('js-motion');
		return;
	}
	gsap.registerPlugin(ScrollTrigger);
	window.TodoMotion = true;

	var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
	var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || d).querySelectorAll(sel)); };

	/* Recettes : sélecteur → effet, pour tout le contenu de <main> (sections de blocs, articles, fiches bureau,
	   annuaire, 404…). L'ordre compte : le premier effet trouvé l'emporte et un élément dont un parent est déjà
	   animé n'est pas repris. Les longues listes (annuaire, actualités, publications) sont animées élément par
	   élément, au fil du défilement, plutôt qu'en une seule cascade.
	   Garder la liste HIDDEN ci-dessous alignée avec assets/css/motion.css. */
	var RECIPES = [
		[ '.hero__media, .split-text__media, .soin-detail__media', 'image' ],
		[ '.prose > *', 'up' ],
		[ '.eyebrow, .hero__note', 'fade' ],
		[ 'h1:not(.sr-only), h2:not(.sr-only)', 'words' ],
		[ '.contact__list, .milestones__list, .pricing__list, .dot-list, .value-list', 'rows' ],
		[ '.soins-cards__grid, .steps__list', 'stagger' ],
		[ '.post-list > *', 'up' ],
		[ '.actions', 'buttons' ],
		[ '.lead, .hero__text, .lead-muted, .contact__text, .contact__note, .contact__map, .cta-banner__lead, .highlight__box, .soins-detail__note, .text-muted', 'up' ]
	];
	/* Éléments masqués par motion.css avant leur apparition (mêmes sélecteurs). */
	var HIDDEN = '.prose > *, .eyebrow, .hero__note, h1:not(.sr-only), h2:not(.sr-only), ' +
		'.contact__list, .milestones__list, .pricing__list, .dot-list, .value-list, ' +
		'.soins-cards__grid > *, .steps__list > *, .post-list > *, .actions, ' +
		'.lead, .hero__text, .lead-muted, .contact__text, .contact__note, .contact__map, .cta-banner__lead, .highlight__box, .soins-detail__note, .text-muted';

	/* Découpe un titre en mots (em, strong et br conservés). Le titre garde son texte via aria-label. */
	function split(el) {
		var words = [];
		var label = el.textContent.replace(/\s+/g, ' ').trim();
		(function walk(node) {
			Array.prototype.slice.call(node.childNodes).forEach(function (n) {
				if (n.nodeType === 3) {
					var frag = d.createDocumentFragment();
					n.textContent.split(/(\s+)/).forEach(function (part) {
						if (!part) { return; }
						if (/^\s+$/.test(part)) { frag.appendChild(d.createTextNode(' ')); return; }
						var outer = d.createElement('span');
						var inner = d.createElement('span');
						outer.className = 'm-w';
						outer.setAttribute('aria-hidden', 'true');
						inner.className = 'm-wi';
						inner.textContent = part;
						outer.appendChild(inner);
						frag.appendChild(outer);
						words.push(inner);
					});
					n.parentNode.replaceChild(frag, n);
				} else if (n.nodeType === 1 && n.tagName !== 'BR') {
					walk(n);
				}
			});
		})(el);
		el.setAttribute('aria-label', label);
		return words;
	}

	/* Chiffres clés : « 45+ », « 1 200 », « 30 % »… Les valeurs non entières restent telles quelles. */
	function counter(el) {
		var text = el.textContent;
		var m = text.trim().match(/^(\D*?)(\d{1,3}(?:([ ,.  ])\d{3})+|\d+)(\D*)$/);
		if (!m) { return null; }
		var target = parseInt(m[2].replace(/\D/g, ''), 10);
		var sep = m[3] || '';
		var o = { v: 0 };
		return gsap.to(o, {
			v: target, duration: 1.6, ease: 'power2.out',
			onUpdate: function () {
				var s = String(Math.round(o.v));
				el.textContent = m[1] + (sep ? s.replace(/\B(?=(\d{3})+(?!\d))/g, sep) : s) + m[4];
			},
			onComplete: function () { el.textContent = text; }
		});
	}

	/* Vitesse de lecture des effets : 1 = durées ci-dessous, 0.7 = 30 % plus lent (réglage du 10 déc. 2026). */
	var SPEED = 0.7;

	/* Effets : chacun renvoie une animation en pause, lancée à l'entrée dans l'écran. */
	var EFFECTS = {
		fade: function (el) {
			return gsap.fromTo(el, { opacity: 0 }, { opacity: 1, duration: 0.9, ease: 'power1.out', paused: true });
		},
		up: function (el) {
			return gsap.fromTo(el, { opacity: 0, y: 24 }, { opacity: 1, y: 0, duration: 0.9, ease: 'power2.out', paused: true, clearProps: 'transform' });
		},
		/* Boutons d'une même zone : l'un après l'autre. */
		buttons: function (el) {
			gsap.set(el, { opacity: 1 });
			return gsap.fromTo(el.children,
				{ opacity: 0, y: 20 },
				{ opacity: 1, y: 0, duration: 0.7, ease: 'power2.out', stagger: 0.18, paused: true, clearProps: 'transform' }
			);
		},
		words: function (el) {
			var w = split(el);
			gsap.set(el, { opacity: 1 });
			gsap.set(w, { yPercent: 115 });
			return gsap.to(w, { yPercent: 0, duration: 0.9, ease: 'power3.out', stagger: 0.045, paused: true });
		},
		rows: function (el) {
			gsap.set(el, { opacity: 1 });
			return gsap.fromTo(el.children,
				{ clipPath: 'inset(0 100% 0 0)', x: -12, opacity: 1 },
				{ clipPath: 'inset(0 0% 0 0)', x: 0, duration: 0.9, ease: 'power3.out', stagger: 0.08, paused: true, clearProps: 'clipPath,transform' }
			);
		},
		// Grille de nombreuses cartes : cascade courte pour que tout soit vite affiché.
		grid: function (el) {
			gsap.set(el, { opacity: 1 });
			return gsap.fromTo(el.children, { opacity: 0, y: 24 }, { opacity: 1, y: 0, duration: 0.5, ease: 'power2.out', stagger: 0.04, paused: true, clearProps: 'transform' });
		},
		stagger: function (el) {
			gsap.set(el, { opacity: 1 });
			var tl = gsap.timeline({ paused: true });
			tl.fromTo(el.children, { opacity: 0, y: 48 }, { opacity: 1, y: 0, duration: 1, ease: 'power3.out', stagger: 0.12, clearProps: 'transform' });
			$$('.figures__value', el).forEach(function (v, i) {
				var c = counter(v);
				if (c) { tl.add(c, 0.2 + i * 0.12); }
			});
			return tl;
		},
		/* Visuel qui arrive depuis le bord extérieur de l'écran (gauche si l'image est à gauche, droite sinon) :
		   le cadre se dévoile depuis ce bord pendant que l'image glisse vers sa place et s'éclaircit.
		   Pas de débordement horizontal : tout se passe dans le cadre (clip-path). */
		slide: function (el) {
			var fromRight = !!el.closest('.media-split--image-right');
			var img = el.querySelector('img');
			var tl = gsap.timeline({ paused: true });
			tl.fromTo(el,
				{ clipPath: fromRight ? 'inset(0% 0% 0% 100%)' : 'inset(0% 100% 0% 0%)' },
				{ clipPath: 'inset(0% 0% 0% 0%)', duration: 1.3, ease: 'expo.out', clearProps: 'clipPath' }, 0);
			if (img) {
				tl.fromTo(img,
					{ xPercent: fromRight ? 25 : -25, scale: 1.15, opacity: 0.2 },
					{ xPercent: 0, scale: 1, opacity: 1, duration: 1.6, ease: 'expo.out', clearProps: 'transform,opacity' }, 0);
			}
			return tl;
		},
		image: function (el) {
			var img = el.querySelector('img');
			var tl = gsap.timeline({ paused: true });
			tl.fromTo(el, { clipPath: 'inset(6% 6% 6% 6%)' }, { clipPath: 'inset(0% 0% 0% 0%)', duration: 1.4, ease: 'expo.out', clearProps: 'clipPath' }, 0);
			if (img) { tl.fromTo(img, { scale: 1.12 }, { scale: 1, duration: 1.8, ease: 'expo.out', clearProps: 'transform' }, 0); }
			return tl;
		}
	};

	/* Repérage des éléments à animer */
	var targets = [];
	var main = d.querySelector('main') || d.body;
	var off = function (el) { return !!el.closest('[data-motion="off"]'); };
	var found = $$('[data-m]', main).filter(function (el) { return !off(el); }).map(function (el) { return [ el, el.getAttribute('data-m') ]; });
	RECIPES.forEach(function (r) {
		$$(r[0], main).forEach(function (el) {
			if (off(el) || el.hasAttribute('data-m') || (el.parentElement && el.parentElement.closest('[data-m]'))) { return; }
			el.setAttribute('data-m', r[1]);
			found.push([ el, r[1] ]);
		});
	});
	found.forEach(function (f) {
		if (!EFFECTS[f[1]]) { gsap.set(f[0], { opacity: 1 }); return; }
		f[0]._motion = EFFECTS[f[1]](f[0]);
		targets.push(f[0]);
	});
	/* Filet de sécurité : tout élément masqué par motion.css qui n'est pas animé lui-même (ni comme enfant
	   d'une cascade, d'une liste ou d'un groupe de boutons) redevient visible. */
	$$(HIDDEN, main).forEach(function (el) {
		var p = el.parentElement;
		if (el._motion || (p && p._motion && /^(stagger|grid|rows|buttons)$/.test(p.getAttribute('data-m')))) { return; }
		el.style.opacity = 1;
	});

	/* Apparition : un élément ne démarre qu'une fois bien entré dans l'écran (son haut à 80 % de la hauteur),
	   après un court temps de pause ; ceux qui entrent ensemble se suivent à 90 ms d'écart.
	   Rembobinage : quand on remonte et que l'élément repasse sous ce seuil, l'effet se rejoue à l'envers
	   (deux fois plus vite), prêt à se rejouer à la prochaine descente. */
	targets.sort(function (a, b) { return a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1; });
	ScrollTrigger.batch(targets, {
		start: 'top 80%',
		interval: 0.1,
		onEnter: function (batch) {
			batch.forEach(function (el, i) {
				if (el._wait) { el._wait.kill(); }
				el._wait = gsap.delayedCall(0.2 + i * 0.12, function () { el._motion.timeScale(SPEED).play(); });
			});
		},
	});
	/* Rembobinage seulement quand l'élément est entièrement ressorti par le bas de l'écran : on ne le voit pas
	   disparaître en remontant de quelques lignes. */
	ScrollTrigger.batch(targets, {
		start: 'top bottom',
		onLeaveBack: function (batch) {
			batch.forEach(function (el) {
				if (el._wait) { el._wait.kill(); el._wait = null; }
				el._motion.timeScale(1).reverse();
			});
		}
	});

	/* Bas de page : un élément trop bas pour que son haut atteigne jamais 80 % de l'écran (page courte, dernier
	   paragraphe) apparaît quand on arrive en bas, ou dès le chargement si la page ne défile pas. */
	function flushBottom() {
		if (window.scrollY + window.innerHeight < d.documentElement.scrollHeight - 2) { return; }
		targets.forEach(function (el, i) {
			if (el._motion.progress() === 0 && !el._motion.isActive() && !(el._wait && el._wait.isActive())) {
				el._wait = gsap.delayedCall(0.15 + i * 0.03, function () { el._motion.timeScale(SPEED).play(); });
			}
		});
	}
	window.addEventListener('scroll', flushBottom, { passive: true });
	ScrollTrigger.addEventListener('refresh', flushBottom);

	/* Boutons magnétiques : souris uniquement */
	if (fine) {
		$$('.btn').forEach(function (btn) {
			var qx = gsap.quickTo(btn, 'x', { duration: 0.4, ease: 'power3' });
			var qy = gsap.quickTo(btn, 'y', { duration: 0.4, ease: 'power3' });
			btn.addEventListener('mousemove', function (e) {
				var r = btn.getBoundingClientRect();
				qx((e.clientX - r.left - r.width / 2) * 0.25);
				qy((e.clientY - r.top - r.height / 2) * 0.35);
			});
			btn.addEventListener('mouseleave', function () {
				gsap.to(btn, { x: 0, y: 0, duration: 0.7, ease: 'elastic.out(1, 0.4)', overwrite: 'auto' });
			});
		});
	}

	/* Recalcule les déclencheurs une fois les images et les polices chargées */
	window.addEventListener('load', function () { ScrollTrigger.refresh(); });
	if (d.fonts && d.fonts.ready) { d.fonts.ready.then(function () { ScrollTrigger.refresh(); }); }
})();
