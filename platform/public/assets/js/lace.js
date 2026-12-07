/* Just U and I: the envelope, drawings that sketch themselves in, the countdown and the lace bands. */
(function () {
	'use strict';
	var d = document, root = d.documentElement;
	var still = matchMedia('(prefers-reduced-motion: reduce)').matches;

	function heroIn() { requestAnimationFrame(function () { root.classList.add('is-lace-in'); }); }

	/* ---------- the envelope: tap the seal, the flaps fold back, the invitation shows ---------- */
	var env = d.getElementById('env');
	if (env) {
		var opened = false;
		var open = function () {
			if (opened) { return; } opened = true;
			try { sessionStorage.setItem(env.dataset.key || ('env-' + (location.pathname)), '1'); } catch (e) {}
			env.classList.add('is-open');
			setTimeout(heroIn, still ? 0 : 650);
			setTimeout(function () { root.classList.remove('env-on'); }, still ? 0 : 1300);
			setTimeout(function () { env.remove(); }, still ? 50 : 2000);
			var a = d.querySelector('[data-music-toggle]');
			if (a && a.getAttribute('aria-pressed') !== 'true') { try { a.click(); } catch (e) {} }
		};
		env.querySelectorAll('[data-env-open]').forEach(function (b) { b.addEventListener('click', open); });
		d.addEventListener('keydown', function (e) { if (!opened && (e.key === 'Enter' || e.key === ' ' || e.key === 'Escape') && d.getElementById('env')) { e.preventDefault(); open(); } });
		var seal = env.querySelector('.env__seal'); if (seal) { setTimeout(function () { seal.focus({ preventScroll: true }); }, 300); }
	} else { heroIn(); }

	/* ---------- line drawings sketch in as they come into view ---------- */
	var draws = d.querySelectorAll('.lace-draw');
	if ('IntersectionObserver' in window && !still) {
		var io = new IntersectionObserver(function (es) {
			es.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-drawn'); io.unobserve(en.target); } });
		}, { rootMargin: '0px 0px -10% 0px' });
		draws.forEach(function (el) { io.observe(el); });
	} else { draws.forEach(function (el) { el.classList.add('is-drawn'); }); }

	/* ---------- countdown in serif numerals ---------- */
	d.querySelectorAll('[data-lace-cd]').forEach(function (row) {
		var end = Date.parse(row.dataset.laceCd); if (isNaN(end)) { return; }
		var els = {}; row.querySelectorAll('[data-u]').forEach(function (b) { els[b.dataset.u] = b; });
		function tick() {
			var s = Math.max(0, Math.floor((end - Date.now()) / 1000));
			var v = { d: String(Math.floor(s / 86400)), h: ('0' + Math.floor(s % 86400 / 3600)).slice(-2), m: ('0' + Math.floor(s % 3600 / 60)).slice(-2), s: ('0' + s % 60).slice(-2) };
			Object.keys(v).forEach(function (k) {
				var el = els[k]; if (!el || el.textContent === v[k]) { return; }
				el.textContent = v[k];
				if (!still) { el.classList.remove('tick'); void el.offsetWidth; el.classList.add('tick'); }
			});
		}
		tick(); setInterval(tick, 1000);
	});

	/* ---------- the lace on each band drifts a little as you scroll ---------- */
	var bands = d.querySelectorAll('.lace-band');
	if (bands.length && !still) {
		var ticking = false;
		var move = function () {
			ticking = false; var h = innerHeight;
			bands.forEach(function (b) {
				var r = b.getBoundingClientRect(); if (r.bottom < 0 || r.top > h) { return; }
				b.style.setProperty('--p', ((r.top + r.height / 2) / h - .5).toFixed(3));
			});
		};
		addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(move); } }, { passive: true });
		move();
	}
})();
