/**
 * ZFB Timeline — Carrusel horizontal continuo + stepper progresivo + temporizador configurable (6s).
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
		const track = root.querySelector('[data-tl-track]');
		const fill = root.querySelector('[data-tl-fill]');
		const mobileRange = root.querySelector('[data-tl-mobile-range]');
		const prevBtns = Array.from(root.querySelectorAll('[data-tl-prev]'));
		const nextBtns = Array.from(root.querySelectorAll('[data-tl-next]'));

		if (steps.length === 0 || panels.length === 0) {
			return;
		}

		const autoplayDesktop = root.dataset.autoplay === '1';
		const autoplayMobile = root.dataset.autoplayMobile === '1';
		const duration = Math.max(2000, parseInt(root.dataset.duration || '6000', 10));
		const pauseOnHover = root.dataset.pauseHover === '1';
		const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		const mobileMq = window.matchMedia('(max-width: 1024px)');

		let activeIndex = 0;
		let timerId = null;
		let isPaused = false;

		function shouldAutoplay() {
			if (reduceMotion || !autoplayDesktop || steps.length < 2) {
				return false;
			}
			return mobileMq.matches ? autoplayMobile : true;
		}

		function clearTimer() {
			if (timerId !== null) {
				window.clearTimeout(timerId);
				timerId = null;
			}
		}

		function scheduleNext() {
			clearTimer();
			if (!shouldAutoplay() || isPaused) {
				return;
			}
			timerId = window.setTimeout(() => {
				update((activeIndex + 1) % steps.length);
			}, duration);
		}

		function update(index) {
			activeIndex = (index + steps.length) % steps.length;
			const pct = steps.length > 1 ? (activeIndex / (steps.length - 1)) * 100 : 0;

			if (fill) {
				fill.style.setProperty('--zfb-tl-progress', pct + '%');
			}

			if (track) {
				track.style.transform = 'translateX(-' + activeIndex * 100 + '%)';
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
				panel.setAttribute('aria-hidden', isActive ? 'false' : 'true');
				if (isActive && mobileRange) {
					mobileRange.textContent = panel.dataset.eraRange || '';
				}
			});

			scheduleNext();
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

		if (pauseOnHover) {
			root.addEventListener('mouseenter', () => {
				isPaused = true;
				clearTimer();
			});
			root.addEventListener('mouseleave', () => {
				isPaused = false;
				scheduleNext();
			});
		}

		if (mobileMq.addEventListener) {
			mobileMq.addEventListener('change', () => scheduleNext());
		}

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
