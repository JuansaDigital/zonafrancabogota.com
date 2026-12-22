(function () {
	'use strict';

	function initHero(card) {
		if (!card || card.dataset.zfbHeroReady === '1') {
			return;
		}
		card.dataset.zfbHeroReady = '1';

		if (card.classList.contains('is-visible')) {
			return;
		}

		window.requestAnimationFrame(function () {
			window.requestAnimationFrame(function () {
				card.classList.add('is-visible');
			});
		});
	}

	function initAll() {
		document.querySelectorAll('[data-zfb-hero-reveal]').forEach(initHero);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initAll);
	} else {
		initAll();
	}

	if (window.jQuery) {
		window.jQuery(window).on('elementor/frontend/init', function () {
			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction('frontend/element_ready/zfb_hero.default', function ($scope) {
					initHero($scope[0].querySelector('[data-zfb-hero-reveal]'));
				});
			}
		});
	}
})();
