/**
 * ZFB Aliados — Carrusel horizontal con flechas, barra segmentada móvil, contador 01/06 y tap para bio.
 */
(function () {
	'use strict';

	function pad2(n) {
		return n < 10 ? '0' + n : String(n);
	}

	function initAllies(root) {
		if (!root || root.dataset.zfbAlliesInit === '1') {
			return;
		}
		root.dataset.zfbAlliesInit = '1';

		var viewport = root.querySelector('.zfb-allies-viewport');
		var cards = Array.prototype.slice.call(root.querySelectorAll('.zfb-allies-card'));
		var prevBtns = Array.prototype.slice.call(root.querySelectorAll('[data-allies-prev]'));
		var nextBtns = Array.prototype.slice.call(root.querySelectorAll('[data-allies-next]'));
		var segs = Array.prototype.slice.call(root.querySelectorAll('.zfb-allies-seg'));
		var counterEl = root.querySelector('.zfb-allies-counter');

		if (!viewport || !cards.length) {
			return;
		}

		var total = cards.length;
		var currentIndex = 0;

		function getStepWidth() {
			if (!cards[0]) return 320;
			var style = window.getComputedStyle(cards[0].parentElement);
			var gap = parseFloat(style.columnGap || style.gap || '20') || 20;
			return cards[0].getBoundingClientRect().width + gap;
		}

		function updateUI() {
			var step = getStepWidth();
			var idx = Math.round(viewport.scrollLeft / step);
			idx = Math.max(0, Math.min(total - 1, idx));
			currentIndex = idx;

			if (counterEl) {
				counterEl.textContent = pad2(idx + 1) + ' / ' + pad2(total);
			}

			segs.forEach(function (seg, i) {
				seg.classList.toggle('is-active', i === idx);
			});

			var atStart = viewport.scrollLeft <= 4;
			var atEnd = viewport.scrollLeft + viewport.clientWidth >= viewport.scrollWidth - 8;

			prevBtns.forEach(function (btn) {
				btn.disabled = atStart;
			});
			nextBtns.forEach(function (btn) {
				btn.disabled = atEnd;
			});
		}

		function scrollToIndex(idx) {
			idx = Math.max(0, Math.min(total - 1, idx));
			var step = getStepWidth();
			viewport.scrollTo({
				left: idx * step,
				behavior: 'smooth'
			});
		}

		prevBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				scrollToIndex(currentIndex - 1);
			});
		});

		nextBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				scrollToIndex(currentIndex + 1);
			});
		});

		segs.forEach(function (seg, i) {
			seg.addEventListener('click', function () {
				scrollToIndex(i);
			});
		});

		// En móvil/tablet, tocar la tarjeta despliega/oculta la biografía
		cards.forEach(function (card) {
			card.addEventListener('click', function () {
				if (window.innerWidth < 1025) {
					card.classList.toggle('is-open');
				}
			});
		});

		var scrollTimer = null;
		viewport.addEventListener('scroll', function () {
			if (scrollTimer) window.clearTimeout(scrollTimer);
			scrollTimer = window.setTimeout(updateUI, 40);
		}, { passive: true });

		window.addEventListener('resize', updateUI);
		updateUI();
	}

	function initAll(scope) {
		(scope || document).querySelectorAll('.zfb-allies').forEach(initAllies);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			initAll(document);
		});
	} else {
		initAll(document);
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction('frontend/element_ready/zfb_allies.default', function ($scope) {
			initAll($scope[0]);
		});
	}
})();
