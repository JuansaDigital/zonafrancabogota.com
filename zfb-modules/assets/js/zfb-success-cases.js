/**
 * ZFB Casos de Éxito — Cambio interactivo entre tarjeta destacada y lista inferior + autoplay opcional.
 */
(function () {
	'use strict';

	function initSuccessCases(root) {
		if (!root || root.dataset.zfbScInit === '1') {
			return;
		}
		root.dataset.zfbScInit = '1';

		var cards = Array.prototype.slice.call(root.querySelectorAll('.zfb-sc-card'));
		var rows = Array.prototype.slice.call(root.querySelectorAll('.zfb-sc-row'));
		var prevBtns = Array.prototype.slice.call(root.querySelectorAll('[data-sc-prev]'));
		var nextBtns = Array.prototype.slice.call(root.querySelectorAll('[data-sc-next]'));

		if (!cards.length) {
			return;
		}

		var total = cards.length;
		var current = 0;
		var autoplay = root.dataset.autoplay === '1' && total > 1;
		var pauseOnHover = root.dataset.pauseHover !== '0';
		var delay = parseInt(root.dataset.autoplayDelay, 10) || 6000;
		var timerId = null;
		var remaining = delay;
		var startedAt = 0;
		var paused = false;

		function clearTimer() {
			if (timerId) {
				clearTimeout(timerId);
				timerId = null;
			}
		}

		function scheduleNext(ms) {
			clearTimer();
			if (!autoplay || paused) {
				return;
			}
			remaining = typeof ms === 'number' ? ms : delay;
			startedAt = Date.now();
			timerId = setTimeout(function () {
				setActive(current + 1);
			}, remaining);
		}

		function setActive(idx) {
			current = ((idx % total) + total) % total;

			cards.forEach(function (card, i) {
				if (i === current) {
					card.classList.add('is-active');
					requestAnimationFrame(function () {
						card.classList.add('is-visible');
					});
				} else {
					card.classList.remove('is-visible');
					card.classList.remove('is-active');
				}
			});

			rows.forEach(function (row, i) {
				var active = i === current;
				row.classList.toggle('is-active', active);
				row.setAttribute('aria-pressed', active ? 'true' : 'false');
			});

			remaining = delay;
			scheduleNext(delay);
		}

		if (autoplay && pauseOnHover) {
			var stageEl = root.querySelector('.zfb-sc-stage');
			if (stageEl) {
				stageEl.addEventListener('mouseenter', function () {
					if (paused) return;
					paused = true;
					clearTimer();
					var elapsed = Date.now() - startedAt;
					remaining = Math.max(200, remaining - elapsed);
				});

				stageEl.addEventListener('mouseleave', function () {
					if (!paused) return;
					paused = false;
					scheduleNext(remaining);
				});
			}
		}

		rows.forEach(function (row, i) {
			row.addEventListener('click', function () {
				this.blur();
				setActive(i);
			});
		});

		prevBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				this.blur();
				setActive(current - 1);
			});
		});

		nextBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				this.blur();
				setActive(current + 1);
			});
		});

		setActive(0);
	}

	function initAll(scope) {
		(scope || document).querySelectorAll('.zfb-sc').forEach(initSuccessCases);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			initAll(document);
		});
	} else {
		initAll(document);
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction('frontend/element_ready/zfb_success_cases.default', function ($scope) {
			initAll($scope[0]);
		});
	}
})();
