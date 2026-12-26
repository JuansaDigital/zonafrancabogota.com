/**
 * ZFB PICIZ — Contador animado (count-up) opcional al entrar en pantalla.
 */
(function () {
	'use strict';

	function animateCounter(el, duration) {
		var raw = (el.getAttribute('data-target') || el.textContent || '').trim();
		var match = raw.match(/^([^0-9]*)([0-9][0-9.,]*)(.*)$/);
		if (!match) {
			return;
		}
		var prefix = match[1];
		var numStr = match[2];
		var suffix = match[3];
		var cleanNum = parseFloat(numStr.replace(/\./g, '').replace(/,/g, '.'));
		if (isNaN(cleanNum) || cleanNum <= 0) {
			return;
		}
		var useDotSep = numStr.indexOf('.') !== -1 && numStr.split('.').pop().length === 3;
		var start = null;

		function step(ts) {
			if (!start) start = ts;
			var progress = Math.min((ts - start) / duration, 1);
			var eased = 1 - Math.pow(1 - progress, 3);
			var current = Math.round(cleanNum * eased);
			var formatted = useDotSep
				? current.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')
				: current.toString();
			el.textContent = prefix + formatted + suffix;
			if (progress < 1) {
				window.requestAnimationFrame(step);
			} else {
				el.textContent = raw;
			}
		}

		window.requestAnimationFrame(step);
	}

	function initPiciz(root) {
		if (!root || root.dataset.zfbPicizInit === '1') {
			return;
		}
		root.dataset.zfbPicizInit = '1';

		if (root.getAttribute('data-countup') !== 'yes') {
			return;
		}
		if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			return;
		}

		var counters = root.querySelectorAll('.zfb-piciz-stat-value');
		if (!counters.length) {
			return;
		}
		var duration = parseInt(root.getAttribute('data-countup-duration') || '1400', 10) || 1400;

		if ('IntersectionObserver' in window) {
			var io = new IntersectionObserver(
				function (entries) {
					entries.forEach(function (entry) {
						if (entry.isIntersecting) {
							counters.forEach(function (c) {
								animateCounter(c, duration);
							});
							io.unobserve(root);
						}
					});
				},
				{ threshold: 0.25 }
			);
			io.observe(root);
		}
	}

	function initAll(scope) {
		(scope || document).querySelectorAll('.zfb-piciz').forEach(initPiciz);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			initAll(document);
		});
	} else {
		initAll(document);
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction('frontend/element_ready/zfb_piciz.default', function ($scope) {
			initAll($scope[0]);
		});
	}
})();
