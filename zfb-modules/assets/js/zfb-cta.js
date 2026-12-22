(function () {
	'use strict';

	function initCTA(card) {
		if (!card || card.dataset.zfbCtaReady === '1') {
			return;
		}
		card.dataset.zfbCtaReady = '1';

		if (
			card.classList.contains('is-visible') ||
			typeof window.IntersectionObserver === 'undefined'
		) {
			card.classList.add('is-visible');
			return;
		}

		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						card.classList.add('is-visible');
						observer.unobserve(card);
					}
				});
			},
			{ threshold: 0.22 }
		);

		observer.observe(card);
	}

	function initAll() {
		document.querySelectorAll('[data-zfb-cta-reveal]').forEach(initCTA);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initAll);
	} else {
		initAll();
	}

	if (window.jQuery) {
		window.jQuery(window).on('elementor/frontend/init', function () {
			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction('frontend/element_ready/zfb_cta.default', function ($scope) {
					initCTA($scope[0].querySelector('[data-zfb-cta-reveal]'));
				});
			}
		});
	}
})();
