/**
 * ZFB Internacionalización — Pan & zoom suave al país seleccionado + panel Glassmorphism.
 */
(function () {
	'use strict';

	function initInternational(root) {
		if (!root || root.dataset.zfbIntlBound === '1') {
			return;
		}
		root.dataset.zfbIntlBound = '1';

		const stage = root.querySelector('[data-intl-stage]');
		const canvas = root.querySelector('[data-intl-canvas]');
		const pins = Array.from(root.querySelectorAll('[data-intl-pin]'));
		const card = root.querySelector('[data-intl-card]');
		const imgEl = root.querySelector('[data-intl-img]');
		const placeholderEl = root.querySelector('[data-intl-placeholder]');
		const titleEl = root.querySelector('[data-intl-title]');
		const descEl = root.querySelector('[data-intl-desc]');
		const backBtn = root.querySelector('[data-intl-back]');

		if (!stage || !canvas || pins.length === 0) {
			return;
		}

		function closeCard() {
			stage.classList.remove('is-zoomed');
			canvas.style.transform = 'translate(0%, 0%) scale(1)';
			pins.forEach((p) => p.classList.remove('is-active'));
			if (card) {
				card.setAttribute('aria-hidden', 'true');
			}
		}

		function openCountry(pin) {
			const name = pin.dataset.name || '';
			const desc = pin.dataset.desc || '';
			const img = pin.dataset.img || '';
			const x = parseFloat(pin.dataset.x || '50');
			const y = parseFloat(pin.dataset.y || '50');
			const zoom = Math.max(1.4, Math.min(3.0, parseFloat(pin.dataset.zoom || '2.1')));

			if (titleEl) {
				titleEl.textContent = name;
			}
			if (descEl) {
				descEl.textContent = desc;
			}
			if (imgEl && placeholderEl) {
				if (img) {
					imgEl.src = img;
					imgEl.alt = name;
					imgEl.style.display = 'block';
					placeholderEl.style.display = 'none';
				} else {
					imgEl.style.display = 'none';
					placeholderEl.style.display = 'block';
				}
			}

			pins.forEach((p) => p.classList.toggle('is-active', p === pin));

			// En desktop enfocamos el país hacia el tercio izquierdo (36%) para dejar libre la tarjeta derecha
			const isDesktop = window.matchMedia('(min-width: 1025px)').matches;
			const targetX = isDesktop ? 36 : 50;
			const targetY = 54;
			const tx = targetX - x * zoom;
			const ty = targetY - y * zoom;

			canvas.style.transform = 'translate(' + tx.toFixed(2) + '%, ' + ty.toFixed(2) + '%) scale(' + zoom + ')';
			stage.classList.add('is-zoomed');
			if (card) {
				card.setAttribute('aria-hidden', 'false');
			}
		}

		pins.forEach((pin) => {
			pin.addEventListener('click', () => openCountry(pin));
		});

		if (backBtn) {
			backBtn.addEventListener('click', closeCard);
		}

		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape' && stage.classList.contains('is-zoomed')) {
				closeCard();
			}
		});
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
