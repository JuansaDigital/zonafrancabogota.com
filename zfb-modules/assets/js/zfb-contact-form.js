/**
 * ZFB Sección Formulario — Selector de país de teléfono y envío AJAX seguro.
 */
(function () {
	'use strict';

	function initForm(root) {
		if (!root || root.dataset.zfbCfInit === '1') {
			return;
		}
		root.dataset.zfbCfInit = '1';

		// 1. Selector de país de teléfono
		var countryWrap = root.querySelector('.zfb-cf-country');
		var trigger = root.querySelector('.zfb-cf-country-trigger');
		var codeInput = root.querySelector('input[name="phone_code"]');
		var flagHolder = root.querySelector('.zfb-cf-country-trigger .zfb-cf-flag');
		var codeLabel = root.querySelector('.zfb-cf-country-code-label');

		if (countryWrap && trigger) {
			trigger.addEventListener('click', function (e) {
				e.preventDefault();
				e.stopPropagation();
				var isOpen = countryWrap.classList.toggle('is-open');
				trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
			});

			var opts = countryWrap.querySelectorAll('.zfb-cf-country-opt');
			opts.forEach(function (opt) {
				opt.addEventListener('click', function (e) {
					e.preventDefault();
					var code = opt.getAttribute('data-code') || '+57';
					var svgEl = opt.querySelector('.zfb-cf-flag');
					if (codeInput) {
						codeInput.value = code;
					}
					if (codeLabel) {
						codeLabel.textContent = code;
					}
					if (flagHolder && svgEl) {
						flagHolder.innerHTML = svgEl.innerHTML;
					}
					countryWrap.classList.remove('is-open');
					trigger.setAttribute('aria-expanded', 'false');
				});
			});

			document.addEventListener('click', function (e) {
				if (!countryWrap.contains(e.target)) {
					countryWrap.classList.remove('is-open');
					trigger.setAttribute('aria-expanded', 'false');
				}
			});

			document.addEventListener('keydown', function (e) {
				if (e.key === 'Escape') {
					countryWrap.classList.remove('is-open');
					trigger.setAttribute('aria-expanded', 'false');
				}
			});
		}

		// 2. Estado visual del <select>
		var topicSelect = root.querySelector('.zfb-cf-select');
		if (topicSelect) {
			topicSelect.addEventListener('change', function () {
				topicSelect.classList.toggle('has-value', topicSelect.value !== '');
			});
		}

		// 3. Envío AJAX
		var form = root.querySelector('.zfb-cf-form');
		var submitBtn = root.querySelector('.zfb-cf-submit');
		var feedback = root.querySelector('.zfb-cf-feedback');
		var ajaxUrl = root.getAttribute('data-ajax-url') || '';

		if (!form || !ajaxUrl) {
			return;
		}

		form.addEventListener('submit', function (e) {
			e.preventDefault();

			if (feedback) {
				feedback.className = 'zfb-cf-feedback';
				feedback.textContent = '';
			}

			if (submitBtn) {
				submitBtn.disabled = true;
			}

			var fd = new FormData(form);
			fd.append('action', 'zfb_submit_form');
			fd.append('page_url', window.location.href);

			fetch(ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: fd
			})
				.then(function (res) {
					return res.json();
				})
				.then(function (json) {
					if (json && json.success) {
						if (feedback) {
							feedback.className = 'zfb-cf-feedback is-success';
							feedback.textContent = (json.data && json.data.message) ? json.data.message : '¡Solicitud enviada con éxito!';
						}
						form.reset();
						if (topicSelect) {
							topicSelect.classList.remove('has-value');
						}
						if (json.data && json.data.redirect) {
							window.location.href = json.data.redirect;
						}
					} else {
						if (feedback) {
							feedback.className = 'zfb-cf-feedback is-error';
							feedback.textContent = (json && json.data && json.data.message) ? json.data.message : 'No pudimos enviar su solicitud. Intente de nuevo.';
						}
					}
				})
				.catch(function () {
					if (feedback) {
						feedback.className = 'zfb-cf-feedback is-error';
						feedback.textContent = 'Error de conexión. Por favor intente nuevamente.';
					}
				})
				.finally(function () {
					if (submitBtn) {
						submitBtn.disabled = false;
					}
				});
		});
	}

	function initAll(scope) {
		(scope || document).querySelectorAll('.zfb-cf').forEach(initForm);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			initAll(document);
		});
	} else {
		initAll(document);
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction('frontend/element_ready/zfb_contact_form.default', function ($scope) {
			initAll($scope[0]);
		});
	}
})();
