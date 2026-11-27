/* Sylvie Sorrow theme: age gate, phone menu and the Zelle copy button. */
(function () {
	'use strict';

	var html = document.documentElement;
	var KEY = 'ss_age_ok';
	var THIRTY_DAYS = 30 * 24 * 60 * 60; // seconds

	/* ---- Age gate ---- */
	var gate = document.getElementById('ss-gate');
	var site = document.getElementById('ss-site');

	function lockSite(locked) {
		if (!site) {
			return;
		}
		if (locked) {
			site.setAttribute('inert', '');
			site.setAttribute('aria-hidden', 'true');
		} else {
			site.removeAttribute('inert');
			site.removeAttribute('aria-hidden');
		}
	}

	function remember() {
		try {
			document.cookie = KEY + '=1; max-age=' + THIRTY_DAYS + '; path=/; SameSite=Lax';
		} catch (e) {}
		try {
			window.localStorage.setItem(KEY, String(Date.now()));
		} catch (e) {}
	}

	if (gate && !html.classList.contains('ss-age-ok')) {
		lockSite(true);
		var enter = gate.querySelector('[data-age-enter]');
		if (enter) {
			try {
				enter.focus({ preventScroll: true });
			} catch (e) {
				enter.focus();
			}
			enter.addEventListener('click', function () {
				remember();
				html.classList.add('ss-age-ok');
				lockSite(false);
			});
		}
	}

	/* ---- Phone menu ---- */
	var toggle = document.querySelector('.ss-navtoggle');
	var nav = document.getElementById('ss-nav');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = toggle.getAttribute('aria-expanded') === 'true';
			toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
			nav.classList.toggle('is-open', !open);
		});
	}

	/* ---- Copy buttons (Zelle) ---- */
	var live = document.getElementById('ss-live');

	function copyFallback(text) {
		var area = document.createElement('textarea');
		area.value = text;
		area.setAttribute('readonly', '');
		area.style.position = 'fixed';
		area.style.opacity = '0';
		document.body.appendChild(area);
		area.select();
		try {
			document.execCommand('copy');
		} catch (e) {}
		document.body.removeChild(area);
	}

	Array.prototype.forEach.call(document.querySelectorAll('[data-copy]'), function (button) {
		var label = button.textContent;
		button.addEventListener('click', function () {
			var text = button.getAttribute('data-copy');
			var done = function () {
				button.textContent = 'Copied';
				if (live) {
					live.textContent = 'Copied ' + text;
				}
				window.setTimeout(function () {
					button.textContent = label;
				}, 2000);
			};
			if (navigator.clipboard && window.isSecureContext) {
				navigator.clipboard.writeText(text).then(done, function () {
					copyFallback(text);
					done();
				});
			} else {
				copyFallback(text);
				done();
			}
		});
	});
})();
