/**
 * Todo ACF — modale de choix des sections (Flexible Content) avec aperçus.
 *
 * Intercepte les boutons « Ajouter » des champs déclarés (sections des pages,
 * blocs des news…) avant ACF, ouvre une
 * <dialog> en grille, puis ajoute la section choisie via l'API ACF
 * (field.add), au même endroit que l'aurait fait la liste native.
 */
(function () {
	'use strict';

	var cfg = window.todoAcfSectionsModal;
	if (!cfg || !window.acf || !window.jQuery) {
		return;
	}
	var $ = window.jQuery;
	var t = cfg.i18n || {};
	var blocks = cfg.blocks || {};
	var dialog, titleEl, grid, search, emptyMsg, current = null;

	function el(tag, attrs, children) {
		var node = document.createElement(tag);
		Object.keys(attrs || {}).forEach(function (k) {
			if (k === 'text') {
				node.textContent = attrs[k];
			} else {
				node.setAttribute(k, attrs[k]);
			}
		});
		(children || []).forEach(function (c) { if (c) { node.appendChild(c); } });
		return node;
	}

	function build() {
		if (dialog) {
			return;
		}
		var title = titleEl = el('h2', { id: 'todo-sections-modal-title', text: t.title || 'Ajouter une section' });
		var close = el('button', { type: 'button', 'class': 'todo-sections-modal__close', 'aria-label': t.close || 'Fermer' });
		close.innerHTML = '<span aria-hidden="true">&times;</span>';
		close.addEventListener('click', function () { dialog.close(); });

		search = el('input', { type: 'search', 'class': 'todo-sections-modal__search', placeholder: t.search || '', 'aria-label': t.search || '' });
		search.addEventListener('input', filter);

		grid = el('ul', { 'class': 'todo-sections-modal__grid', role: 'list' });
		emptyMsg = el('p', { 'class': 'todo-sections-modal__empty', hidden: '', text: t.empty || '' });

		dialog = el('dialog', { 'class': 'todo-sections-modal', 'aria-labelledby': 'todo-sections-modal-title' }, [
			el('div', { 'class': 'todo-sections-modal__head' }, [title, search, close]),
			el('div', { 'class': 'todo-sections-modal__body' }, [grid, emptyMsg])
		]);

		// Clic sur le fond (hors du contenu) = fermer.
		dialog.addEventListener('click', function (e) {
			if (e.target === dialog) {
				dialog.close();
			}
		});
		dialog.addEventListener('close', function () {
			if (current && current.trigger) {
				current.trigger.focus();
			}
			current = null;
		});
		document.body.appendChild(dialog);
	}

	/**
	 * Catalogue d'un champ : cfg.catalogs[clé] (blocks + i18n), ou catalogue des sections
	 * pour les clés de cfg.fieldKeys. null : champ non géré, liste native d'ACF.
	 */
	function catalogFor(key) {
		if (cfg.catalogs && cfg.catalogs[key]) {
			return cfg.catalogs[key];
		}
		if ((cfg.fieldKeys || []).indexOf(key) !== -1) {
			return { blocks: cfg.blocks || {}, i18n: cfg.i18n || {} };
		}
		return null;
	}

	function filter() {
		var q = search.value.trim().toLowerCase();
		var visible = 0;
		Array.prototype.forEach.call(grid.children, function (li) {
			var match = !q || li.getAttribute('data-search').indexOf(q) !== -1;
			li.hidden = !match;
			visible += match ? 1 : 0;
		});
		emptyMsg.hidden = visible > 0;
	}

	/**
	 * Layouts proposés par ACF pour ce champ, dans l'ordre et avec leur état
	 * (désactivé si le maximum est atteint). Repli : catalogue du thème.
	 */
	function getLayouts(field) {
		var list = [];
		if (typeof field.getPopupHTML === 'function') {
			var wrap = document.createElement('div');
			wrap.innerHTML = field.getPopupHTML();
			Array.prototype.forEach.call(wrap.querySelectorAll('[data-layout]'), function (a) {
				var badge = a.querySelector('.badge, .status');
				if (badge) {
					badge.remove();
				}
				list.push({
					name: a.getAttribute('data-layout'),
					label: a.textContent.trim(),
					disabled: a.classList.contains('disabled')
				});
			});
		}
		if (!list.length) {
			list = Object.keys(blocks).map(function (name) {
				return { name: name, label: blocks[name].label, disabled: false };
			});
		}
		return list;
	}

	function render(field) {
		grid.textContent = '';
		getLayouts(field).forEach(function (layout) {
			var info = blocks[layout.name] || {};
			var label = info.label || layout.label || layout.name;
			var thumb;
			if (info.thumbnail) {
				thumb = el('img', { src: info.thumbnail, alt: '', loading: 'lazy', decoding: 'async' });
			} else {
				thumb = el('span', { 'class': 'todo-sections-modal__placeholder', text: layout.name });
			}
			var btn = el('button', { type: 'button', 'class': 'todo-sections-modal__item' }, [
				el('span', { 'class': 'todo-sections-modal__thumb' }, [thumb]),
				el('span', { 'class': 'todo-sections-modal__label', text: label }),
				info.description ? el('span', { 'class': 'todo-sections-modal__desc', text: info.description }) : null,
				layout.disabled ? el('span', { 'class': 'todo-sections-modal__desc', text: t.unavailable || '' }) : null
			]);
			if (layout.disabled) {
				btn.disabled = true;
			}
			btn.addEventListener('click', function () { choose(layout.name); });
			grid.appendChild(el('li', {
				'data-search': (label + ' ' + (info.description || '') + ' ' + layout.name).toLowerCase()
			}, [btn]));
		});
	}

	function choose(name) {
		var ctx = current;
		dialog.close();
		if (!ctx) {
			return;
		}
		var $added = ctx.field.add({ layout: name, before: ctx.before });
		var added = $added && $added.get ? $added.get(0) : null;
		if (added) {
			added.scrollIntoView({ behavior: 'smooth', block: 'start' });
			var first = added.querySelector('.acf-fields input:not([type=hidden]), .acf-fields textarea, .acf-fields select');
			if (first) {
				first.focus({ preventScroll: true });
			}
		}
	}

	function open(field, before, trigger, catalog) {
		t = Object.assign({}, cfg.i18n || {}, catalog.i18n || {});
		blocks = catalog.blocks || {};
		build();
		titleEl.textContent = t.title || '';
		search.setAttribute('placeholder', t.search || '');
		search.setAttribute('aria-label', t.search || '');
		emptyMsg.textContent = t.empty || '';
		current = { field: field, before: before, trigger: trigger };
		render(field);
		search.value = '';
		filter();
		dialog.showModal();
		search.focus();
	}

	// Phase de capture : on passe avant les gestionnaires d'ACF (et d'ACF Extended).
	document.addEventListener('click', function (e) {
		var trigger = e.target.closest && e.target.closest('[data-name="add-layout"]');
		if (!trigger) {
			return;
		}
		var fieldEl = trigger.closest('.acf-field-flexible-content');
		var catalog = fieldEl ? catalogFor(fieldEl.getAttribute('data-key')) : null;
		if (!catalog) {
			return;
		}
		e.preventDefault();
		e.stopPropagation();
		e.stopImmediatePropagation();

		var field = window.acf.getField($(fieldEl));
		if (!field || typeof field.add !== 'function') {
			return;
		}
		if (typeof field.validateAdd === 'function' && !field.validateAdd()) {
			return; // ACF affiche lui-même l'avertissement « maximum atteint ».
		}
		// Bouton « + » d'une section existante : insertion avant celle-ci, comme ACF.
		var layoutEl = trigger.closest('.layout');
		var before = layoutEl && layoutEl.closest('.acf-field-flexible-content') === fieldEl ? $(layoutEl) : null;
		open(field, before, trigger, catalog);
	}, true);
})();
