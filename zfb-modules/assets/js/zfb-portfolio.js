/**
 * ZFB Portafolio — Mapa interactivo de Colombia (Leaflet) + filtros sincronizados (Ciudad y Tipo de operación).
 */
(function () {
	'use strict';

	var PIN_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>';

	function initPortfolio(root) {
		if (!root || root.dataset.zfbPortInit === '1') {
			return;
		}
		root.dataset.zfbPortInit = '1';

		var filtersBox = root.querySelector('.zfb-port-filters');
		var filterToggle = root.querySelector('.zfb-port-filter-toggle');
		var citySelect = root.querySelector('[data-filter="city"]');
		var modSelect = root.querySelector('[data-filter="modality"]');
		var cards = Array.prototype.slice.call(root.querySelectorAll('.zfb-port-card'));
		var emptyEl = root.querySelector('.zfb-port-empty');

		if (filterToggle && filtersBox) {
			filterToggle.addEventListener('click', function () {
				var open = filtersBox.classList.toggle('is-open');
				filterToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
		}

		var mapEl = root.querySelector('.zfb-port-map');
		var coordsRaw = root.getAttribute('data-coords') || '{}';
		var coordsMap = {};
		try {
			coordsMap = JSON.parse(coordsRaw) || {};
		} catch (e) {
			coordsMap = {};
		}

		var map = null;
		var markersLayer = null;

		function renderMarkers(activeCity, activeMod) {
			if (!map || !markersLayer || typeof window.L === 'undefined') {
				return;
			}
			markersLayer.clearLayers();

			var counts = {};
			cards.forEach(function (card) {
				var cCity = card.getAttribute('data-city') || '';
				var cMod = card.getAttribute('data-modality') || '';
				if (activeMod && cMod !== activeMod) {
					return;
				}
				if (!cCity) {
					return;
				}
				counts[cCity] = (counts[cCity] || 0) + 1;
			});

			Object.keys(counts).forEach(function (cityName) {
				var coord = coordsMap[cityName];
				if (!coord || typeof coord.lat !== 'number' || typeof coord.lng !== 'number') {
					return;
				}
				var count = counts[cityName];
				var isActive = activeCity === cityName;
				var inner = count > 1 ? String(count) : PIN_SVG;
				var html = '<div class="zfb-port-pin' + (isActive ? ' is-active' : '') + '" title="' + cityName.replace(/"/g, '&quot;') + '">' + inner + '</div>';

				var icon = window.L.divIcon({
					className: 'zfb-port-pin-wrap',
					html: html,
					iconSize: [40, 40],
					iconAnchor: [20, 20]
				});

				var marker = window.L.marker([coord.lat, coord.lng], { icon: icon });
				marker.on('click', function () {
					if (!citySelect) return;
					citySelect.value = (citySelect.value === cityName) ? '' : cityName;
					applyFilters();
				});
				marker.addTo(markersLayer);
			});
		}

		function applyFilters() {
			var selectedCity = citySelect ? citySelect.value : '';
			var selectedMod = modSelect ? modSelect.value : '';
			var visibleCount = 0;

			cards.forEach(function (card) {
				var cCity = card.getAttribute('data-city') || '';
				var cMod = card.getAttribute('data-modality') || '';
				var matchCity = !selectedCity || cCity === selectedCity;
				var matchMod = !selectedMod || cMod === selectedMod;

				if (matchCity && matchMod) {
					card.classList.remove('is-hidden');
					visibleCount++;
				} else {
					card.classList.add('is-hidden');
				}
			});

			if (emptyEl) {
				emptyEl.classList.toggle('is-visible', visibleCount === 0);
			}

			renderMarkers(selectedCity, selectedMod);

			if (map && selectedCity && coordsMap[selectedCity]) {
				var target = coordsMap[selectedCity];
				map.flyTo([target.lat, target.lng], 7, { duration: 0.7 });
			} else if (map && !selectedCity) {
				var isMobile = window.innerWidth < 768;
				map.flyTo([6.2, -74.3], isMobile ? 5 : 6, { duration: 0.7 });
			}
		}

		if (citySelect) {
			citySelect.addEventListener('change', applyFilters);
		}
		if (modSelect) {
			modSelect.addEventListener('change', applyFilters);
		}

		if (mapEl && typeof window.L !== 'undefined') {
			var isMobile = window.innerWidth < 768;
			map = window.L.map(mapEl, {
				center: [5.6, -74.3],
				zoom: isMobile ? 5 : 6,
				minZoom: 4,
				maxZoom: 9,
				zoomControl: false,
				scrollWheelZoom: false,
				attributionControl: false
			});

			var geoUrl = root.getAttribute('data-geojson') || '';
			if (geoUrl) {
				fetch(geoUrl)
					.then(function (r) { return r.json(); })
					.then(function (geojson) {
						window.L.geoJSON(geojson, {
							interactive: false,
							style: function (feature) {
								var p = (feature && feature.properties) || {};
								var iso = p.ISO_A3 || p['ISO3166-1-Alpha-3'] || '';
								var isCol = iso === 'COL';
								return {
									fillColor: isCol ? '#FFFFFF' : '#E8ECEE',
									fillOpacity: 1,
									color: isCol ? '#9EB0B6' : '#C5D0D4',
									weight: isCol ? 1.35 : 0.9
								};
							}
						}).addTo(map);
					})
					.catch(function () {});
			}

			markersLayer = window.L.layerGroup().addTo(map);
			renderMarkers('', '');

			var zoomInBtn = root.querySelector('[data-zoom="in"]');
			var zoomOutBtn = root.querySelector('[data-zoom="out"]');
			if (zoomInBtn) {
				zoomInBtn.addEventListener('click', function () {
					map.zoomIn();
				});
			}
			if (zoomOutBtn) {
				zoomOutBtn.addEventListener('click', function () {
					map.zoomOut();
				});
			}
		}
	}

	function initAll(scope) {
		(scope || document).querySelectorAll('.zfb-port').forEach(initPortfolio);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			initAll(document);
		});
	} else {
		initAll(document);
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction('frontend/element_ready/zfb_portfolio.default', function ($scope) {
			initAll($scope[0]);
		});
	}
})();
