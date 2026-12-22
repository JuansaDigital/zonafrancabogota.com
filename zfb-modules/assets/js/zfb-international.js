/**
 * ZFB Internacionalización — Mapa real Leaflet + OpenStreetMap (CartoDB Positron minimalista)
 * con flyTo suave (700ms), tarjeta Glassmorphism y cierre al hacer clic afuera o Esc.
 */
(function () {
	'use strict';

	const PIN_SVG =
		'<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">' +
		'<path d="M12 17.5C12 17.5 17 13.1 17 9.25C17 6.35 14.76 4 12 4C9.24 4 7 6.35 7 9.25C7 13.1 12 17.5 12 17.5Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>' +
		'<circle cx="12" cy="9.25" r="1.9" fill="currentColor"/>' +
		'<line x1="7.5" y1="20.25" x2="16.5" y2="20.25" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
		'</svg>';

	function initInternational(root) {
		if (!root || root.dataset.zfbIntlBound === '1' || typeof window.L === 'undefined') {
			return;
		}
		root.dataset.zfbIntlBound = '1';

		const stage = root.querySelector('[data-intl-stage]');
		const mapEl = root.querySelector('[data-intl-map]');
		const card = root.querySelector('[data-intl-card]');
		const imgEl = root.querySelector('[data-intl-img]');
		const placeholderEl = root.querySelector('[data-intl-placeholder]');
		const titleEl = root.querySelector('[data-intl-title]');
		const descEl = root.querySelector('[data-intl-desc]');
		const backBtn = root.querySelector('[data-intl-back]');

		let countries = [];
		try {
			countries = JSON.parse(root.dataset.countries || '[]');
		} catch (e) {
			countries = [];
		}

		if (!stage || !mapEl || countries.length === 0) {
			return;
		}

		const isDesktop = () => window.matchMedia('(min-width: 1025px)').matches;
		const defaultCenter = isDesktop() ? [20.5, -86.0] : [20.0, -86.5];
		const defaultZoom = isDesktop() ? 4 : 3;

		const map = window.L.map(mapEl, {
			center: defaultCenter,
			zoom: defaultZoom,
			zoomControl: false,
			scrollWheelZoom: false,
			doubleClickZoom: false,
			dragging: true,
			attributionControl: false,
		});

		const activeISO = ['USA', 'MEX', 'GTM', 'JAM', 'PAN', 'COL'];
		const geoUrl = root.dataset.geojson || '';
		if (geoUrl) {
			fetch(geoUrl)
				.then((r) => r.json())
				.then((geojson) => {
					window.L.geoJSON(geojson, {
						interactive: false,
						style: (feature) => {
							const p = (feature && feature.properties) || {};
							const iso = p.ISO_A3 || p['ISO3166-1-Alpha-3'] || '';
							const isZfb = activeISO.indexOf(iso) !== -1;
							return {
								fillColor: isZfb ? '#FFFFFF' : '#E5E7E6',
								fillOpacity: 1,
								color: '#B5C2C7',
								weight: isZfb ? 1.2 : 0.9,
							};
						},
					}).addTo(map);
				})
				.catch(() => {});
		}

		const pinButtons = [];

		function closeCard() {
			if (!stage.classList.contains('is-zoomed')) {
				return;
			}
			stage.classList.remove('is-zoomed');
			pinButtons.forEach((b) => b.classList.remove('is-active'));
			if (card) {
				card.setAttribute('aria-hidden', 'true');
			}
			map.flyTo(defaultCenter, defaultZoom, { duration: 0.7 });
		}

		function openCountry(country, btn) {
			if (titleEl) {
				titleEl.textContent = country.name || '';
			}
			if (descEl) {
				descEl.textContent = country.desc || '';
			}
			if (imgEl && placeholderEl) {
				if (country.img) {
					imgEl.src = country.img;
					imgEl.alt = country.name || '';
					imgEl.style.display = 'block';
					placeholderEl.style.display = 'none';
				} else {
					imgEl.style.display = 'none';
					placeholderEl.style.display = 'block';
				}
			}

			pinButtons.forEach((b) => b.classList.toggle('is-active', b === btn));

			const targetZoom = Math.max(4, Math.min(9, parseInt(country.zoom || 6, 10)));
			// En desktop desplazamos ligeramente el centro hacia el este para que el país quede a la izquierda de la tarjeta
			const lngOffset = isDesktop() ? 3.2 : 0;
			map.flyTo([country.lat, country.lng + lngOffset], targetZoom, { duration: 0.7 });

			stage.classList.add('is-zoomed');
			if (card) {
				card.setAttribute('aria-hidden', 'false');
			}
		}

		countries.forEach((country) => {
			const icon = window.L.divIcon({
				className: 'zfb-intl-pin-wrap',
				html:
					'<button type="button" class="zfb-intl-pin" aria-label="' +
					String(country.name || '').replace(/"/g, '&quot;') +
					'">' +
					PIN_SVG +
					'</button>',
				iconSize: [44, 44],
				iconAnchor: [22, 22],
			});

			const marker = window.L.marker([country.lat, country.lng], { icon }).addTo(map);
			const el = marker.getElement();
			const btn = el ? el.querySelector('.zfb-intl-pin') : null;
			if (btn) {
				pinButtons.push(btn);
				btn.addEventListener('click', (e) => {
					e.stopPropagation();
					openCountry(country, btn);
				});
			}
		});

		// Clic en cualquier parte del mapa (afuera de la tarjeta) cierra y regresa
		map.on('click', () => {
			closeCard();
		});

		if (backBtn) {
			backBtn.addEventListener('click', (e) => {
				e.stopPropagation();
				closeCard();
			});
		}

		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape') {
				closeCard();
			}
		});

		window.setTimeout(() => map.invalidateSize(), 250);
	}

	function boot(scope) {
		const container = scope || document;
		container.querySelectorAll('[data-zfb-international]').forEach(initInternational);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', () => boot(document));
	} else {
		boot(document);
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction(
			'frontend/element_ready/zfb_international.default',
			($scope) => boot($scope[0])
		);
	} else {
		window.addEventListener('elementor/frontend/init', () => {
			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction(
					'frontend/element_ready/zfb_international.default',
					($scope) => boot($scope[0])
				);
			}
		});
	}
})();
