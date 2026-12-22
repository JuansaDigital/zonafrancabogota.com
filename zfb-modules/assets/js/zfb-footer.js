(function () {
	'use strict';

	function initFooter(root) {
		if (!root || root.dataset.zfbFooterReady === '1') {
			return;
		}
		root.dataset.zfbFooterReady = '1';

		root.querySelectorAll('[data-zfb-acc]').forEach(function (acc) {
			var trigger = acc.querySelector('[data-zfb-acc-trigger]');
			if (!trigger) {
				return;
			}

			trigger.addEventListener('click', function () {
				var isOpen = acc.classList.toggle('is-open');
				trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
			});
		});
	}

	function initAll() {
		document.querySelectorAll('[data-zfb-footer]').forEach(initFooter);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initAll);
	} else {
		initAll();
	}

	if (window.jQuery) {
		window.jQuery(window).on('elementor/frontend/init', function () {
			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction('frontend/element_ready/zfb_footer.default', function ($scope) {
					initFooter($scope[0].querySelector('[data-zfb-footer]'));
				});
			}
		});
	}
})();
