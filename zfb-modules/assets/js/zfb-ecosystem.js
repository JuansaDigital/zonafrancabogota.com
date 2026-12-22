/**
 * ZFB Ecosistema — Acordeón interactivo con temporizador configurable y pausa al hover.
 */
(function () {
	'use strict';

	function initEcosystem(stage) {
		if (!stage || stage.dataset.zfbEcoBound === '1') {
			return;
		}
		stage.dataset.zfbEcoBound = '1';

		const cards = Array.from(stage.querySelectorAll('.zfb-eco-card'));
		if (cards.length < 2) {
			return;
		}

		const autoplayDesktop = stage.dataset.autoplay === '1';
		const autoplayMobile = stage.dataset.autoplayMobile === '1';
		const duration = Math.max(2000, parseInt(stage.dataset.duration || '6000', 10));
		const pauseOnHover = stage.dataset.pauseHover === '1';
		const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		const mobileMq = window.matchMedia('(max-width: 1024px)');

		let activeIndex = Math.max(0, cards.findIndex((c) => c.classList.contains('is-active')));
		let timerId = null;
		let startedAt = 0;
		let remaining = duration;
		let isPaused = false;

		function shouldAutoplay() {
			if (reduceMotion || !autoplayDesktop) {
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

		function restartProgressBar(card) {
			cards.forEach((c) => {
				const bar = c.querySelector('.zfb-eco-progress-bar');
				if (bar) {
					bar.classList.remove('is-running');
				}
			});
			if (!shouldAutoplay()) {
				return;
			}
			const activeBar = card.querySelector('.zfb-eco-progress-bar');
			if (activeBar) {
				void activeBar.offsetWidth;
				activeBar.classList.add('is-running');
			}
		}

		function scheduleNext(ms) {
			clearTimer();
			if (!shouldAutoplay()) {
				return;
			}
			startedAt = Date.now();
			remaining = ms;
			timerId = window.setTimeout(() => {
				setActive((activeIndex + 1) % cards.length);
			}, ms);
		}

		function setActive(index) {
			if (index < 0 || index >= cards.length) {
				return;
			}
			activeIndex = index;
			cards.forEach((card, i) => {
				const active = i === activeIndex;
				card.classList.toggle('is-active', active);
				const trigger = card.querySelector('.zfb-eco-trigger');
				if (trigger) {
					trigger.setAttribute('aria-expanded', active ? 'true' : 'false');
				}
			});
			stage.classList.remove('is-paused');
			isPaused = false;
			restartProgressBar(cards[activeIndex]);
			scheduleNext(duration);
		}

		cards.forEach((card, index) => {
			const trigger = card.querySelector('.zfb-eco-trigger');
			if (trigger) {
				trigger.addEventListener('click', () => {
					setActive(index);
				});
			}
		});

		if (pauseOnHover) {
			stage.addEventListener('mouseenter', () => {
				if (!shouldAutoplay() || isPaused) {
					return;
				}
				isPaused = true;
				stage.classList.add('is-paused');
				const elapsed = Date.now() - startedAt;
				remaining = Math.max(250, remaining - elapsed);
				clearTimer();
			});

			stage.addEventListener('mouseleave', () => {
				if (!shouldAutoplay() || !isPaused) {
					return;
				}
				isPaused = false;
				stage.classList.remove('is-paused');
				scheduleNext(remaining);
			});
		}

		const onViewportChange = () => {
			if (shouldAutoplay()) {
				restartProgressBar(cards[activeIndex]);
				scheduleNext(duration);
			} else {
				clearTimer();
				restartProgressBar(cards[activeIndex]);
			}
		};

		if (mobileMq.addEventListener) {
			mobileMq.addEventListener('change', onViewportChange);
		}

		restartProgressBar(cards[activeIndex]);
		scheduleNext(duration);
	}

	function boot(scope) {
		const root = scope || document;
		root.querySelectorAll('[data-zfb-ecosystem]').forEach(initEcosystem);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', () => boot(document));
	} else {
		boot(document);
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction(
			'frontend/element_ready/zfb_ecosystem.default',
			($scope) => boot($scope[0])
		);
	} else {
		window.addEventListener('elementor/frontend/init', () => {
			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction(
					'frontend/element_ready/zfb_ecosystem.default',
					($scope) => boot($scope[0])
				);
			}
		});
	}
})();
