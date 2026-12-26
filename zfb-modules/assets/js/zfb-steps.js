/**
 * ZFB Pasos — Controlador de pasos por Scroll (Sticky en PC) y por Clic (PC + Móvil)
 * con animación vertical slide-up de fotografías.
 */
(function () {
	'use strict';

	function initSteps(root) {
		if (!root || root.dataset.zfbStepsInit === '1') {
			return;
		}
		root.dataset.zfbStepsInit = '1';

		var rows = Array.prototype.slice.call(root.querySelectorAll('.zfb-steps-row'));
		var slides = Array.prototype.slice.call(root.querySelectorAll('.zfb-steps-slide'));
		var mobileItems = Array.prototype.slice.call(root.querySelectorAll('.zfb-steps-mobile-item'));
		var mobileDots = Array.prototype.slice.call(root.querySelectorAll('.zfb-steps-mobile-dot'));
		var trackFill = root.querySelector('.zfb-steps-track-fill');
		var mobileFill = root.querySelector('.zfb-steps-mobile-fill');
		var total = slides.length;

		if (total === 0) {
			return;
		}

		var current = -1;
		var scrollEnabled = root.classList.contains('has-scroll-pin');
		var rafPending = false;

		function setActive(index) {
			if (index < 0) index = 0;
			if (index >= total) index = total - 1;
			if (index === current) return;
			current = index;

			var pct = total > 1 ? (index / (total - 1)) * 100 : 100;
			if (trackFill) {
				trackFill.style.height = pct + '%';
			}
			if (mobileFill) {
				mobileFill.style.width = pct + '%';
			}

			rows.forEach(function (row, i) {
				row.classList.toggle('is-active', i === index);
				row.classList.toggle('is-done', i < index);
				var btn = row.querySelector('.zfb-steps-item');
				if (btn) {
					btn.setAttribute('aria-current', i === index ? 'step' : 'false');
				}
			});

			mobileItems.forEach(function (item, i) {
				item.classList.toggle('is-active', i === index);
			});

			mobileDots.forEach(function (dot, i) {
				dot.classList.toggle('is-active', i === index);
				dot.classList.toggle('is-done', i < index);
				dot.setAttribute('aria-current', i === index ? 'step' : 'false');
			});

			slides.forEach(function (slide, i) {
				slide.classList.remove('is-past', 'is-active', 'is-future');
				if (i < index) {
					slide.classList.add('is-past');
				} else if (i === index) {
					slide.classList.add('is-active');
				} else {
					slide.classList.add('is-future');
				}
			});
		}

		// Inicializar en paso 0
		setActive(0);

		// Clic en pasos (Desktop)
		rows.forEach(function (row, idx) {
			var btn = row.querySelector('.zfb-steps-item');
			if (!btn) return;
			btn.addEventListener('click', function () {
				if (scrollEnabled && window.innerWidth >= 1025) {
					var rect = root.getBoundingClientRect();
					var rootTop = window.pageYOffset + rect.top;
					var scrollable = root.offsetHeight - window.innerHeight;
					if (scrollable > 0 && total > 1) {
						var targetY = rootTop + (idx / (total - 1)) * scrollable;
						window.scrollTo({ top: targetY, behavior: 'smooth' });
					}
				}
				setActive(idx);
			});
		});

		// Clic en stepper móvil
		mobileDots.forEach(function (dot, idx) {
			dot.addEventListener('click', function () {
				setActive(idx);
			});
		});

		// Scroll interactivo en Desktop (>= 1025px)
		if (scrollEnabled) {
			function updateFromScroll() {
				rafPending = false;
				if (window.innerWidth < 1025) {
					return;
				}
				var rect = root.getBoundingClientRect();
				var scrollable = root.offsetHeight - window.innerHeight;
				if (scrollable <= 0) {
					return;
				}
				var raw = -rect.top / scrollable;
				// Pequeño margen inicial/final (8%) para que la sección quede centrada antes de pasar del paso 1 al 2.
				var progress = Math.max(0, Math.min(1, (raw - 0.08) / 0.84));
				var idx = Math.round(progress * (total - 1));
				setActive(idx);
			}

			window.addEventListener(
				'scroll',
				function () {
					if (!rafPending) {
						rafPending = true;
						window.requestAnimationFrame(updateFromScroll);
					}
				},
				{ passive: true }
			);
		}
	}

	function initAll(scope) {
		(scope || document).querySelectorAll('.zfb-steps').forEach(initSteps);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			initAll(document);
		});
	} else {
		initAll(document);
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction('frontend/element_ready/zfb_steps.default', function ($scope) {
			initAll($scope[0]);
		});
	}
})();
