(function () {
	'use strict';

	function initNavigation(root) {
		if (!root || root.dataset.zfbNavReady === '1') {
			return;
		}
		root.dataset.zfbNavReady = '1';

		var megaTrigger = root.querySelector('[data-zfb-mega-trigger]');
		var megaPanel = root.querySelector('[data-zfb-mega-panel]');
		var drawerToggle = root.querySelector('[data-zfb-drawer-toggle]');
		var drawer = root.querySelector('[data-zfb-drawer]');
		var panels = root.querySelectorAll('[data-zfb-panel]');

		function setMegaOpen(open) {
			if (!megaTrigger || !megaPanel) {
				return;
			}
			megaTrigger.setAttribute('aria-expanded', open ? 'true' : 'false');
			megaPanel.hidden = !open;
		}

		function showPanel(name) {
			panels.forEach(function (panel) {
				var match = panel.getAttribute('data-zfb-panel') === name;
				panel.hidden = !match;
				panel.classList.toggle('is-active', match);
			});
		}

		function setDrawerOpen(open) {
			if (!drawerToggle || !drawer) {
				return;
			}
			if (open) {
				var rect = root.getBoundingClientRect();
				root.style.setProperty('--zfb-nav-offset', Math.round(rect.bottom) + 'px');
				showPanel('root');
			}
			root.classList.toggle('is-drawer-open', open);
			drawerToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			drawer.hidden = !open;
			document.body.style.overflow = open ? 'hidden' : '';
		}

		if (megaTrigger && megaPanel) {
			megaTrigger.addEventListener('click', function (e) {
				e.preventDefault();
				var isOpen = megaTrigger.getAttribute('aria-expanded') === 'true';
				setMegaOpen(!isOpen);
			});
		}

		if (drawerToggle && drawer) {
			drawerToggle.addEventListener('click', function () {
				var isOpen = drawerToggle.getAttribute('aria-expanded') === 'true';
				setDrawerOpen(!isOpen);
			});

			root.querySelectorAll('[data-zfb-goto]').forEach(function (btn) {
				btn.addEventListener('click', function () {
					showPanel(btn.getAttribute('data-zfb-goto'));
				});
			});
		}

		document.addEventListener('click', function (e) {
			if (megaPanel && !megaPanel.hidden && !root.contains(e.target)) {
				setMegaOpen(false);
			}
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') {
				setMegaOpen(false);
				if (drawer && !drawer.hidden) {
					setDrawerOpen(false);
				}
			}
		});
	}

	function initAll() {
		document.querySelectorAll('[data-zfb-nav]').forEach(initNavigation);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initAll);
	} else {
		initAll();
	}

	if (window.jQuery) {
		window.jQuery(window).on('elementor/frontend/init', function () {
			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction('frontend/element_ready/zfb_navigation.default', function ($scope) {
					initNavigation($scope[0].querySelector('[data-zfb-nav]'));
				});
			}
		});
	}
})();
