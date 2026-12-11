/* Carte du bloc « Coordonnées et carte » : Leaflet auto-hébergé (inc/map.php), fond CARTO Voyager, repère orange.
   La carte est décorative pour les lecteurs d'écran (aria-hidden) : l'adresse est donnée en texte à côté. */
(function () {
	'use strict';
	var nodes = document.querySelectorAll('[data-map]');
	if (!nodes.length || !window.L) { return; }
	Array.prototype.forEach.call(nodes, function (el) {
		var pt = [parseFloat(el.dataset.lat), parseFloat(el.dataset.lng)];
		var map = window.L.map(el, { scrollWheelZoom: false, keyboard: false, attributionControl: true }).setView(pt, 16);
		window.L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
			maxZoom: 19,
			subdomains: 'abcd',
			attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> &copy; <a href="https://carto.com/attributions">CARTO</a>'
		}).addTo(map);
		var icon = window.L.divIcon({ className: '', html: '<div class="map-pin"></div>', iconSize: [24, 24], iconAnchor: [12, 24] });
		window.L.marker(pt, { icon: icon, keyboard: false, interactive: false }).addTo(map);
		// Liens de la carte hors de l'ordre de tabulation : la carte est masquée aux technologies d'assistance.
		Array.prototype.forEach.call(el.querySelectorAll('a, button'), function (a) { a.setAttribute('tabindex', '-1'); });
	});
})();
