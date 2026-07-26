/* Haftpa Magazine — minimal front-end JS (nav toggle, copy link). */
(function () {
	'use strict';

	// Mobile nav toggle.
	var toggle = document.querySelector('.js-nav-toggle');
	var nav = document.getElementById('site-nav');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && nav.classList.contains('is-open')) {
				nav.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
				toggle.focus();
			}
		});
	}

	// Copy-link button on single posts.
	document.querySelectorAll('.js-copy').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var url = btn.getAttribute('data-url');
			var done = function () {
				var old = btn.textContent;
				btn.textContent = 'کپی شد ✓';
				setTimeout(function () { btn.textContent = old; }, 2000);
			};
			if (navigator.clipboard && navigator.clipboard.writeText) {
				navigator.clipboard.writeText(url).then(done);
			} else {
				var input = document.createElement('input');
				input.value = url;
				document.body.appendChild(input);
				input.select();
				try { document.execCommand('copy'); done(); } catch (err) {}
				document.body.removeChild(input);
			}
		});
	});
})();
