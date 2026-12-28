/**
 * ZFB Portafolio — Mapa interactivo de Colombia (GeoJSON departamentos + clusters -> pines individuales)
 * y filtros sincronizados (Ciudad y Tipo de operación).
 */
(function () {
	'use strict';

	var PIN_SVG =
		'<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">' +
		'<path d="M12 17.5C12 17.5 17 13.1 17 9.25C17 6.35 14.76 4 12 4C9.24 4 7 6.35 7 9.25C7 13.1 12 17.5 12 17.5Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>' +
		'<circle cx="12" cy="9.25" r="1.9" fill="currentColor"/>' +
		'<line x1="7.5" y1="20.25" x2="16.5" y2="20.25" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
		'</svg>';

	function parseLatLng(str) {
		if (!str) return null;
		var parts = str.split(',');
		if (parts.length !== 2) return null;
		var lat = parseFloat(parts[0].trim());
		var lng = parseFloat(parts[1].trim());
		if (isNaN(lat) || isNaN(lng)) return null;
		return { lat: lat, lng: lng };
	}

	function initPortfolio(root) {
		if (!root || root.dataset.zfbPortInit === '1') {
			return;
		}
		root.dataset.zfbPortInit = '1';

		var filtersBox = root.querySelector('.zfb-port-filters');
		var filterToggle = root.querySelector('.zfb-port-filter-toggle');
		var citySelect = root.querySelector('[data-filter="city"]');
		var modSelect = root.querySelector('[data-filter="modality"]');
		var resetBtn = root.querySelector('[data-map-reset]');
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

			if (resetBtn) {
				resetBtn.classList.toggle('is-visible', Boolean(activeCity));
			}

			// Si hay una ciudad seleccionada: mostrar pines individuales de cada bodega visible en esa ciudad
			if (activeCity && coordsMap[activeCity]) {
				var base = coordsMap[activeCity];
				var cityCards = cards.filter(function (card) {
					var cCity = card.getAttribute('data-city') || '';
					var cMod = card.getAttribute('data-modality') || '';
					return cCity === activeCity && (!activeMod || cMod === activeMod);
				});

				var total = cityCards.length;
				cityCards.forEach(function (card, idx) {
					var custom = parseLatLng(card.getAttribute('data-latlng') || '');
					var lat = base.lat;
					var lng = base.lng;

					if (custom) {
						lat = custom.lat;
						lng = custom.lng;
					} else if (total > 1) {
						var angle = (idx / total) * Math.PI * 2 - Math.PI / 4;
						var radius = 0.085;
						lat = base.lat + Math.sin(angle) * radius;
						lng = base.lng + Math.cos(angle) * radius * 1.15;
					}

					var title = card.getAttribute('data-title') || activeCity;
					var cardId = card.getAttribute('data-card-id') || '';
					var html = '<div class="zfb-port-pin is-active" title="' + title.replace(/"/g, '&quot;') + '">' + PIN_SVG + '</div>';

					var icon = window.L.divIcon({
						className: 'zfb-port-pin-wrap',
						html: html,
						iconSize: [40, 40],
						iconAnchor: [20, 20]
					});

					var marker = window.L.marker([lat, lng], { icon: icon });
					marker.bindTooltip(title, {
						direction: 'top',
						offset: [0, -18],
						className: 'zfb-port-tooltip'
					});
					marker.on('click', function () {
						var targetCard = cardId ? document.getElementById(cardId) : card;
						if (targetCard) {
							targetCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
							targetCard.classList.remove('is-highlighted');
							void targetCard.offsetWidth;
							targetCard.classList.add('is-highlighted');
							window.setTimeout(function () {
								targetCard.classList.remove('is-highlighted');
							}, 2200);
						}
					});
					marker.addTo(markersLayer);
				});
				return;
			}

			// Vista general (Colombia completa): agrupar por sede con número o pin si es 1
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
				var inner = count > 1 ? String(count) : PIN_SVG;
				var html = '<div class="zfb-port-pin" title="' + cityName.replace(/"/g, '&quot;') + '">' + inner + '</div>';

				var icon = window.L.divIcon({
					className: 'zfb-port-pin-wrap',
					html: html,
					iconSize: [40, 40],
					iconAnchor: [20, 20]
				});

				var marker = window.L.marker([coord.lat, coord.lng], { icon: icon });
				marker.bindTooltip(cityName + ' (' + count + ')', {
					direction: 'top',
					offset: [0, -18],
					className: 'zfb-port-tooltip'
				});
				marker.on('click', function () {
					if (!citySelect) return;
					citySelect.value = cityName;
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
				map.flyTo([target.lat, target.lng], 8, { duration: 0.7 });
			} else if (map && !selectedCity) {
				var isMobile = window.innerWidth < 768;
				map.flyTo([5.6, -74.3], isMobile ? 5 : 6, { duration: 0.7 });
			}
		}

		if (citySelect) {
			citySelect.addEventListener('change', applyFilters);
		}
		if (modSelect) {
			modSelect.addEventListener('change', applyFilters);
		}
		if (resetBtn) {
			resetBtn.addEventListener('click', function () {
				if (citySelect) {
					citySelect.value = '';
				}
				applyFilters();
			});
		}

		if (mapEl && typeof window.L !== 'undefined') {
			var isMobile = window.innerWidth < 768;
			map = window.L.map(mapEl, {
				center: [5.6, -74.3],
				zoom: isMobile ? 5 : 6,
				minZoom: 4,
				maxZoom: 10,
				zoomControl: false,
				scrollWheelZoom: false,
				attributionControl: false
			});

			var geoUrl = root.getAttribute('data-geojson') || '';
			var geoColUrl = root.getAttribute('data-geojson-col') || '';
			var geoMunUrl = root.getAttribute('data-geojson-mun') || '';
			var munLayer = null;
			var munLoading = false;

			function ensureMunicipalitiesLayer() {
				if (!geoMunUrl || !map) return;
				var showMun = map.getZoom() >= 7;
				if (munLayer) {
					if (showMun && !map.hasLayer(munLayer)) {
						munLayer.addTo(map);
					} else if (!showMun && map.hasLayer(munLayer)) {
						map.removeLayer(munLayer);
					}
					return;
				}
				if (!showMun || munLoading) return;
				munLoading = true;
				fetch(geoMunUrl)
					.then(function (r) { return r.json(); })
					.then(function (munGeo) {
						munLayer = window.L.geoJSON(munGeo, {
							interactive: false,
							style: {
								fillColor: 'transparent',
								fillOpacity: 0,
								color: '#CBD5D9',
								weight: 0.75
							}
						});
						if (map.getZoom() >= 7) {
							munLayer.addTo(map);
						}
					})
					.catch(function () { munLoading = false; });
			}

			map.on('zoomend', ensureMunicipalitiesLayer);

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
									color: isCol ? '#8E9FA6' : '#C5D0D4',
									weight: isCol ? 1.5 : 0.9
								};
							}
						}).addTo(map);
					})
					.catch(function () {});
			}

			if (geoColUrl) {
				fetch(geoColUrl)
					.then(function (r) { return r.json(); })
					.then(function (colGeo) {
						window.L.geoJSON(colGeo, {
							interactive: false,
							style: {
								fillColor: '#FFFFFF',
								fillOpacity: 0.96,
								color: '#D4DCE0',
								weight: 0.95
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
