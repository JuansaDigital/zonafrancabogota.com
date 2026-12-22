(function () {
	'use strict';

	function initNavigation(root) {
		if (!root || root.dataset.zfbNavReady === '1') {
			return;
		}
		root.dataset.zfbNavReady = '1';

		var megaTriggers = root.querySelectorAll('[data-zfb-mega-trigger]');
		var megaPanels = root.querySelectorAll('[data-zfb-mega-panel]');
		var drawerToggle = root.querySelector('[data-zfb-drawer-toggle]');
		var drawer = root.querySelector('[data-zfb-drawer]');
		var panels = root.querySelectorAll('[data-zfb-panel]');
		var closeTimer = null;

		function cancelClose() {
			if (closeTimer) {
				clearTimeout(closeTimer);
				closeTimer = null;
			}
		}

		function closeAllMegas() {
			cancelClose();
			megaTriggers.forEach(function (trigger) {
				trigger.setAttribute('aria-expanded', 'false');
			});
			megaPanels.forEach(function (panel) {
				panel.classList.remove('is-open');
				panel.setAttribute('aria-hidden', 'true');
			});
		}

		function openMega(trigger, targetPanel) {
			cancelClose();
			closeAllMegas();
			if (trigger && targetPanel) {
				trigger.setAttribute('aria-expanded', 'true');
				targetPanel.classList.add('is-open');
				targetPanel.setAttribute('aria-hidden', 'false');
			}
		}

		function scheduleClose() {
			cancelClose();
			closeTimer = setTimeout(closeAllMegas, 120);
		}

		function showPanel(name) {
			var targetDepth = 0;
			panels.forEach(function (panel) {
				if (panel.getAttribute('data-zfb-panel') === name) {
					targetDepth = parseInt(panel.getAttribute('data-zfb-depth') || '0', 10);
				}
			});

			panels.forEach(function (panel) {
				var isMatch = panel.getAttribute('data-zfb-panel') === name;
				var depth = parseInt(panel.getAttribute('data-zfb-depth') || '0', 10);
				panel.classList.toggle('is-active', isMatch);
				panel.classList.toggle('is-prev', !isMatch && depth < targetDepth);
				panel.setAttribute('aria-hidden', isMatch ? 'false' : 'true');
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
			drawer.classList.toggle('is-open', open);
			drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
			document.body.style.overflow = open ? 'hidden' : '';
		}

		megaTriggers.forEach(function (trigger) {
			var targetId = trigger.getAttribute('aria-controls');
			var targetPanel = targetId ? document.getElementById(targetId) : null;

			trigger.addEventListener('mouseenter', function () {
				openMega(trigger, targetPanel);
			});

			trigger.addEventListener('mouseleave', scheduleClose);

			trigger.addEventListener('click', function (e) {
				e.preventDefault();
				var isOpen = trigger.getAttribute('aria-expanded') === 'true';
				if (isOpen) {
					closeAllMegas();
				} else {
					openMega(trigger, targetPanel);
				}
			});

			if (targetPanel) {
				targetPanel.addEventListener('mouseenter', cancelClose);
				targetPanel.addEventListener('mouseleave', scheduleClose);
			}
		});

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
			if (!root.contains(e.target)) {
				closeAllMegas();
			}
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') {
				closeAllMegas();
				if (drawer && drawer.classList.contains('is-open')) {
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
