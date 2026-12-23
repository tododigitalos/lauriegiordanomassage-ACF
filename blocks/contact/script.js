/* Carte du bloc « Coordonnées et carte » : Leaflet auto-hébergé (inc/map.php), fond CARTO (prod) ou Esri (démo), repère orange.
   La carte est décorative pour les lecteurs d'écran (aria-hidden) : l'adresse est donnée en texte à côté. */
(function () {
	'use strict';
	var nodes = document.querySelectorAll('[data-map]');
	if (!nodes.length || !window.L) { return; }
	Array.prototype.forEach.call(nodes, function (el) {
		var pt = [parseFloat(el.dataset.lat), parseFloat(el.dataset.lng)];
		var map = window.L.map(el, { scrollWheelZoom: false, keyboard: false, attributionControl: true }).setView(pt, 16);
		// Fond CARTO « light_all », comme la prod. CARTO refuse les domaines qu'il ne connaît pas
		// (tuiles « API KEY REQUIRED » sur la démo) : hors domaine de prod, fond Esri sans clé.
		var prod = /(^|\.)lauriegiordanomassage\.com$/.test(location.hostname) && !/^demo\./.test(location.hostname);
		var tiles = prod
			? ['https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', { maxZoom: 19, subdomains: 'abcd', attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> &copy; <a href="https://carto.com/attributions">CARTO</a>' }]
			: ['https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Light_Gray_Base/MapServer/tile/{z}/{y}/{x}', { maxZoom: 16, attribution: 'Tiles &copy; <a href="https://www.esri.com">Esri</a> &mdash; &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>' }];
		window.L.tileLayer(tiles[0], tiles[1]).addTo(map);
		var icon = window.L.divIcon({ className: '', html: '<div class="map-pin"></div>', iconSize: [24, 24], iconAnchor: [12, 24] });
		window.L.marker(pt, { icon: icon, keyboard: false, interactive: false }).addTo(map);
		// Liens de la carte hors de l'ordre de tabulation : la carte est masquée aux technologies d'assistance.
		Array.prototype.forEach.call(el.querySelectorAll('a, button'), function (a) { a.setAttribute('tabindex', '-1'); });
	});
})();
