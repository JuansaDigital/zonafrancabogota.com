/**
 * ZFB Timeline — Navegación interactiva por etapas con stepper progresivo.
 */
(function () {
	'use strict';

	function initTimeline(root) {
		if (!root || root.dataset.zfbTlBound === '1') {
			return;
		}
		root.dataset.zfbTlBound = '1';

		const steps = Array.from(root.querySelectorAll('[data-tl-step]'));
		const panels = Array.from(root.querySelectorAll('[data-tl-panel]'));
		const fill = root.querySelector('[data-tl-fill]');
		const mobileRange = root.querySelector('[data-tl-mobile-range]');
		const prevBtns = Array.from(root.querySelectorAll('[data-tl-prev]'));
		const nextBtns = Array.from(root.querySelectorAll('[data-tl-next]'));

		if (steps.length === 0 || panels.length === 0) {
			return;
		}

		let activeIndex = 0;

		function update(index) {
			activeIndex = Math.max(0, Math.min(steps.length - 1, index));
			const pct = steps.length > 1 ? (activeIndex / (steps.length - 1)) * 100 : 0;

			if (fill) {
				fill.style.setProperty('--zfb-tl-progress', pct + '%');
			}

			steps.forEach((step, i) => {
				const isActive = i === activeIndex;
				const isCompleted = i <= activeIndex;
				step.classList.toggle('is-active', isActive);
				step.classList.toggle('is-completed', isCompleted);
				const btn = step.querySelector('.zfb-tl-step-btn');
				if (btn) {
					btn.setAttribute('aria-current', isActive ? 'step' : 'false');
				}
			});

			panels.forEach((panel, i) => {
				const isActive = i === activeIndex;
				panel.classList.toggle('is-active', isActive);
				panel.hidden = !isActive;
				if (isActive && mobileRange) {
					mobileRange.textContent = panel.dataset.eraRange || '';
				}
			});

			prevBtns.forEach((b) => {
				b.disabled = activeIndex === 0;
			});
			nextBtns.forEach((b) => {
				b.disabled = activeIndex === steps.length - 1;
			});
		}

		steps.forEach((step, i) => {
			const btn = step.querySelector('.zfb-tl-step-btn');
			if (btn) {
				btn.addEventListener('click', () => update(i));
			}
		});

		prevBtns.forEach((b) => {
			b.addEventListener('click', () => update(activeIndex - 1));
		});
		nextBtns.forEach((b) => {
			b.addEventListener('click', () => update(activeIndex + 1));
		});

		update(0);
	}

	function boot(scope) {
		const container = scope || document;
		container.querySelectorAll('[data-zfb-timeline]').forEach(initTimeline);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', () => boot(document));
	} else {
		boot(document);
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction(
			'frontend/element_ready/zfb_timeline.default',
			($scope) => boot($scope[0])
		);
	} else {
		window.addEventListener('elementor/frontend/init', () => {
			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction(
					'frontend/element_ready/zfb_timeline.default',
					($scope) => boot($scope[0])
				);
			}
		});
	}
})();
