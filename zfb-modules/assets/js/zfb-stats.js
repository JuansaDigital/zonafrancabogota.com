/**
 * ZFB Estadísticas — Revelado de cápsulas + contador animado (count-up) al hacer scroll.
 */
(function () {
	'use strict';

	function formatNumber(value, useDotSeparator) {
		const rounded = Math.round(value);
		if (!useDotSeparator) {
			return String(rounded);
		}
		return String(rounded).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
	}

	function animateCounter(el, duration) {
		if (!el || el.dataset.zfbCounted === '1') {
			return;
		}
		el.dataset.zfbCounted = '1';

		const raw = (el.textContent || '').trim();
		const match = raw.match(/^(.*?)(\d{1,3}(?:\.\d{3})+|\d+)(.*)$/);
		if (!match) {
			return;
		}

		const prefix = match[1];
		const numStr = match[2];
		const suffix = match[3];
		const useDot = numStr.indexOf('.') !== -1;
		const target = parseInt(numStr.replace(/\./g, ''), 10);

		if (isNaN(target) || target <= 0) {
			return;
		}

		const startTime = performance.now();

		function tick(now) {
			const progress = Math.min(1, (now - startTime) / duration);
			const eased = 1 - Math.pow(1 - progress, 3);
			const current = target * eased;
			el.textContent = prefix + formatNumber(current, useDot) + suffix;
			if (progress < 1) {
				window.requestAnimationFrame(tick);
			} else {
				el.textContent = raw;
			}
		}

		el.textContent = prefix + '0' + suffix;
		window.requestAnimationFrame(tick);
	}

	function runCounters(grid) {
		if (grid.dataset.counter !== '1') {
			return;
		}
		const duration = Math.max(400, parseInt(grid.dataset.counterDuration || '1400', 10));
		grid.querySelectorAll('.zfb-stats-value').forEach((el) => animateCounter(el, duration));
	}

	function initStats(grid) {
		if (!grid || grid.dataset.zfbStatsBound === '1') {
			return;
		}
		grid.dataset.zfbStatsBound = '1';

		if (
			(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) ||
			!('IntersectionObserver' in window)
		) {
			grid.classList.add('is-visible');
			return;
		}

		const observer = new IntersectionObserver(
			(entries) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						grid.classList.add('is-visible');
						runCounters(grid);
						observer.unobserve(grid);
					}
				});
			},
			{ threshold: 0.2 }
		);

		observer.observe(grid);
	}

	function boot(scope) {
		const root = scope || document;
		root.querySelectorAll('[data-zfb-stats-reveal]').forEach(initStats);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', () => boot(document));
	} else {
		boot(document);
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction(
			'frontend/element_ready/zfb_stats.default',
			($scope) => boot($scope[0])
		);
	} else {
		window.addEventListener('elementor/frontend/init', () => {
			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction(
					'frontend/element_ready/zfb_stats.default',
					($scope) => boot($scope[0])
				);
			}
		});
	}
})();
