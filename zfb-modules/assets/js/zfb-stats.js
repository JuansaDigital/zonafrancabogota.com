/**
 * ZFB Estadísticas — Revelado de cápsulas al hacer scroll con IntersectionObserver.
 */
(function () {
	'use strict';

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
