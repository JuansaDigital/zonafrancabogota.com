/**
 * ZFB Oferta Mantenimiento — Animación de entrada de píldoras al hacer scroll (IntersectionObserver).
 */
(function () {
	'use strict';

	function initMaintenance(root) {
		if (!root || root.dataset.zfbMoInit === '1') {
			return;
		}
		root.dataset.zfbMoInit = '1';

		var box = root.querySelector('[data-zfb-mo-reveal]');
		if (!box) {
			return;
		}

		if (!('IntersectionObserver' in window)) {
			box.classList.add('is-visible');
			return;
		}

		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						box.classList.add('is-visible');
						observer.unobserve(box);
					}
				});
			},
			{ threshold: 0.18 }
		);

		observer.observe(box);
	}

	function initAll(scope) {
		(scope || document).querySelectorAll('.zfb-mo').forEach(initMaintenance);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			initAll(document);
		});
	} else {
		initAll(document);
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction('frontend/element_ready/zfb_maintenance_offer.default', function ($scope) {
			initAll($scope[0]);
		});
	}
})();
