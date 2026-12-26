/**
 * ZFB Tecnología — Contador animado (count-up) con soporte de decimales (99,9% / 99.9%) y ratios (24/7).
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

		var hasCommaDecimal = numStr.indexOf(',') !== -1;
		var dotParts = numStr.split('.');
		var isThousandsDot = !hasCommaDecimal && dotParts.length > 1 && dotParts[dotParts.length - 1].length === 3;
		var hasDotDecimal = !hasCommaDecimal && dotParts.length === 2 && dotParts[1].length !== 3;

		var decimals = 0;
		var targetNum = 0;

		if (hasCommaDecimal) {
			var commaParts = numStr.split(',');
			decimals = commaParts[1] ? commaParts[1].length : 0;
			targetNum = parseFloat(commaParts[0].replace(/\./g, '') + '.' + (commaParts[1] || '0'));
		} else if (hasDotDecimal) {
			decimals = dotParts[1].length;
			targetNum = parseFloat(numStr);
		} else {
			targetNum = parseFloat(numStr.replace(/\./g, ''));
		}

		if (isNaN(targetNum) || targetNum <= 0) {
			return;
		}

		var start = null;

		function formatNumber(val) {
			if (decimals > 0) {
				var fixed = val.toFixed(decimals);
				return hasCommaDecimal ? fixed.replace('.', ',') : fixed;
			}
			var rounded = Math.round(val).toString();
			return isThousandsDot ? rounded.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : rounded;
		}

		function step(ts) {
			if (!start) start = ts;
			var progress = Math.min((ts - start) / duration, 1);
			var eased = 1 - Math.pow(1 - progress, 3);
			var current = targetNum * eased;

			el.textContent = prefix + formatNumber(current) + suffix;

			if (progress < 1) {
				window.requestAnimationFrame(step);
			} else {
				el.textContent = raw;
			}
		}

		window.requestAnimationFrame(step);
	}

	function initTech(root) {
		if (!root || root.dataset.zfbTechInit === '1') {
			return;
		}
		root.dataset.zfbTechInit = '1';

		if (root.getAttribute('data-countup') !== 'yes') {
			return;
		}
		if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			return;
		}

		var counters = root.querySelectorAll('.zfb-tech-stat-value');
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
				{ threshold: 0.2 }
			);
			io.observe(root);
		}
	}

	function initAll(scope) {
		(scope || document).querySelectorAll('.zfb-tech').forEach(initTech);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			initAll(document);
		});
	} else {
		initAll(document);
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction('frontend/element_ready/zfb_technology.default', function ($scope) {
			initAll($scope[0]);
		});
	}
})();
