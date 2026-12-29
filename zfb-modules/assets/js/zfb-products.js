/**
 * ZFB Productos — Acordeón interactivo sincronizado con foto, flechas ← → y barra segmentada 01/03.
 */
(function () {
	'use strict';

	function pad2(n) {
		return n < 10 ? '0' + n : String(n);
	}

	function initProducts(root) {
		if (!root || root.dataset.zfbProdInit === '1') {
			return;
		}
		root.dataset.zfbProdInit = '1';

		var items = Array.prototype.slice.call(root.querySelectorAll('.zfb-prod-item'));
		var imgs = Array.prototype.slice.call(root.querySelectorAll('.zfb-prod-img'));
		var segs = Array.prototype.slice.call(root.querySelectorAll('.zfb-prod-seg'));
		var counterEl = root.querySelector('.zfb-prod-counter');
		var prevBtns = Array.prototype.slice.call(root.querySelectorAll('[data-prod-prev]'));
		var nextBtns = Array.prototype.slice.call(root.querySelectorAll('[data-prod-next]'));

		if (!items.length) {
			return;
		}

		var total = items.length;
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

			items.forEach(function (item, i) {
				var active = i === current;
				item.classList.toggle('is-active', active);
				var btn = item.querySelector('.zfb-prod-row');
				if (btn) {
					btn.setAttribute('aria-expanded', active ? 'true' : 'false');
				}
			});

			imgs.forEach(function (img, i) {
				img.classList.toggle('is-active', i === current);
			});

			segs.forEach(function (seg, i) {
				seg.classList.remove('is-active');
				if (i === current) {
					void seg.offsetWidth;
					seg.classList.add('is-active');
				}
			});

			if (counterEl) {
				counterEl.textContent = pad2(current + 1) + ' / ' + pad2(total);
			}

			remaining = delay;
			scheduleNext(delay);
		}

		if (autoplay && pauseOnHover) {
			var cardEl = root.querySelector('.zfb-prod-card');
			if (cardEl) {
				cardEl.addEventListener('mouseenter', function () {
					if (paused) return;
					paused = true;
					root.classList.add('is-paused');
					clearTimer();
					var elapsed = Date.now() - startedAt;
					remaining = Math.max(200, remaining - elapsed);
				});

				cardEl.addEventListener('mouseleave', function () {
					if (!paused) return;
					paused = false;
					root.classList.remove('is-paused');
					scheduleNext(remaining);
				});
			}
		}

		items.forEach(function (item, i) {
			var rowBtn = item.querySelector('.zfb-prod-row');
			if (rowBtn) {
				rowBtn.addEventListener('click', function () {
					this.blur();
					setActive(i);
				});
			}
		});

		segs.forEach(function (seg, i) {
			seg.addEventListener('click', function () {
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
		(scope || document).querySelectorAll('.zfb-prod').forEach(initProducts);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			initAll(document);
		});
	} else {
		initAll(document);
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction('frontend/element_ready/zfb_products.default', function ($scope) {
			initAll($scope[0]);
		});
	}
})();
