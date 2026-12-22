/**
 * ZFB Gobierno — Activa el botón Descargar PDF según el año seleccionado.
 */
(function () {
	'use strict';

	function initGovernance(root) {
		if (!root || root.dataset.zfbGovBound === '1') {
			return;
		}
		root.dataset.zfbGovBound = '1';

		const select = root.querySelector('[data-gov-select]');
		const btn = root.querySelector('[data-gov-btn]');
		if (!select || !btn) {
			return;
		}

		function sync() {
			const url = (select.value || '').trim();
			if (url) {
				btn.href = url;
				btn.classList.remove('is-disabled');
				btn.setAttribute('aria-disabled', 'false');
			} else {
				btn.href = '#';
				btn.classList.add('is-disabled');
				btn.setAttribute('aria-disabled', 'true');
			}
		}

		select.addEventListener('change', sync);
		sync();
	}

	function boot(scope) {
		const container = scope || document;
		container.querySelectorAll('[data-zfb-governance]').forEach(initGovernance);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', () => boot(document));
	} else {
		boot(document);
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction(
			'frontend/element_ready/zfb_governance.default',
			($scope) => boot($scope[0])
		);
	} else {
		window.addEventListener('elementor/frontend/init', () => {
			if (window.elementorFrontend && window.elementorFrontend.hooks) {
				window.elementorFrontend.hooks.addAction(
					'frontend/element_ready/zfb_governance.default',
					($scope) => boot($scope[0])
				);
			}
		});
	}
})();
