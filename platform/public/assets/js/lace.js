/* Just U and I: the envelope, drawings that sketch themselves in, the countdown and the lace bands. */
(function () {
	'use strict';
	var d = document, root = d.documentElement;
	var still = matchMedia('(prefers-reduced-motion: reduce)').matches;

	function heroIn() { requestAnimationFrame(function () { root.classList.add('is-lace-in'); }); }

	/* ---------- the opening: the doors (or the envelope) open and the invitation shows ---------- */
	var env = d.getElementById('env');
	if (env) {
		var opened = false;
		var open = function () {
			if (opened) { return; } opened = true;
			try { sessionStorage.setItem(env.dataset.key || ('env-' + (location.pathname)), '1'); } catch (e) {}
			env.classList.add('is-open');
			var std = d.getElementById('std');
			// the seal lifts, the flap folds up and back, then the page goes to soft white before the next scene
			// heavy doors: a moment to unlatch, a slow swing on their hinges, light pouring in, then the next scene
			var slow = env.classList.contains('env--doors') ? 1 : 0;
			if (std) { setTimeout(function () { saveTheDate(std); }, still ? 0 : (slow ? 2600 : 1250)); }
			else { setTimeout(heroIn, still ? 0 : (slow ? 2700 : 1150)); setTimeout(function () { root.classList.remove('env-on'); }, still ? 0 : (slow ? 3300 : 1700)); }
			setTimeout(function () { env.remove(); }, still ? 50 : (slow ? 3800 : 2500));
			var a = d.querySelector('[data-music-toggle]');
			if (a && a.getAttribute('aria-pressed') !== 'true') { try { a.click(); } catch (e) {} }
		};
		env.querySelectorAll('[data-env-open]').forEach(function (b) { b.addEventListener('click', open); });
		d.addEventListener('keydown', function (e) { if (!opened && (e.key === 'Enter' || e.key === ' ' || e.key === 'Escape') && d.getElementById('env')) { e.preventDefault(); open(); } });
		var seal = env.querySelector('.env__seal'); if (seal) { setTimeout(function () { seal.focus({ preventScroll: true }); }, 300); }
	} else { heroIn(); }

	/* ---------- save the date: names, the invitation, the date, then the actions, one after another ---------- */
	function saveTheDate(std) {
		var slides = [].slice.call(std.querySelectorAll('[data-std-slide]')), dots = std.querySelector('.std__dots'), i = -1, timer = 0, done = false;
		slides.forEach(function () { dots.appendChild(d.createElement('i')); });
		function go(n) {
			if (n >= slides.length || n === i) { return; }
			slides.forEach(function (s, k) { s.classList.toggle('is-cur', k === n); s.classList.toggle('is-past', k < n); s.setAttribute('aria-hidden', k === n ? 'false' : 'true'); });
			[].forEach.call(dots.children, function (dt, k) { dt.classList.toggle('is-on', k <= n); });
			i = n; clearTimeout(timer);
			if (n < slides.length - 1) { timer = setTimeout(function () { go(i + 1); }, still ? 2600 : 3000); }
			else { std.classList.add('is-end'); var b = std.querySelector('.std__cal summary, [data-std-enter]'); if (b) { b.focus({ preventScroll: true }); } }
		}
		function enter() {
			if (done) { return; } done = true; clearTimeout(timer);
			std.classList.add('is-out'); heroIn();
			setTimeout(function () { root.classList.remove('env-on'); }, still ? 0 : 500);
			setTimeout(function () { std.remove(); }, still ? 50 : 1000);
		}
		std.hidden = false;
		requestAnimationFrame(function () { std.classList.add('is-on'); go(0); });
		std.querySelectorAll('[data-std-enter]').forEach(function (b) { b.addEventListener('click', enter); });
		std.querySelector('.std__stage').addEventListener('click', function (e) { if (!e.target.closest('a, button, summary, details')) { go(i + 1); } });
		d.addEventListener('keydown', function (e) { if (done) { return; } if (e.key === 'Escape') { enter(); } else if ((e.key === 'ArrowRight' || e.key === ' ') && !e.target.closest('a, button, summary')) { e.preventDefault(); go(i + 1); } });
	}

	/* ---------- line drawings sketch in as they come into view ---------- */
	var draws = d.querySelectorAll('.lace-draw');
	if ('IntersectionObserver' in window && !still) {
		var io = new IntersectionObserver(function (es) {
			es.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-drawn'); io.unobserve(en.target); } });
		}, { rootMargin: '0px 0px -10% 0px' });
		draws.forEach(function (el) { io.observe(el); });
	} else { draws.forEach(function (el) { el.classList.add('is-drawn'); }); }

	/* ---------- the story scroll: opens a little, rolls back, then the guest slides it down ---------- */
	d.querySelectorAll('[data-scroll]').forEach(function (sc) {
		var sheet = sc.querySelector('.scroll__sheet'), pull = sc.querySelector('[data-scroll-pull]');
		if (!sheet || !pull) { return; }
		var full = function () { return sheet.firstElementChild.offsetHeight; };
		var rest = function () { return Math.min(full(), innerWidth < 560 ? 170 : 200); };
		var state = 'closed';
		function set(h) { sheet.style.height = Math.round(h) + 'px'; }
		function open() { state = 'open'; sc.classList.remove('is-rest'); sc.classList.add('is-open'); pull.setAttribute('aria-expanded', 'true'); pull.setAttribute('aria-label', 'Roll the scroll back up'); set(full()); }
		function fold() { state = 'rest'; sc.classList.remove('is-open'); sc.classList.add('is-rest'); pull.setAttribute('aria-expanded', 'false'); pull.setAttribute('aria-label', 'Open the scroll to read their story'); set(rest()); }
		function tease() {
			if (still) { fold(); return; }
			set(Math.min(full(), innerWidth < 560 ? 340 : 420));
			setTimeout(function () { if (state === 'closed') { fold(); } }, 1700);
		}
		if ('IntersectionObserver' in window) {
			var seen = new IntersectionObserver(function (es) { if (es[0].isIntersecting) { seen.disconnect(); setTimeout(tease, 250); } }, { threshold: .35 });
			seen.observe(sc);
		} else { fold(); }
		/* slide the bottom rod down to unroll; a tap opens or closes it */
		var y0 = 0, h0 = 0, moved = false, down = false;
		pull.addEventListener('pointerdown', function (e) { down = true; moved = false; y0 = e.clientY; h0 = sheet.offsetHeight; sheet.classList.add('is-drag'); try { pull.setPointerCapture(e.pointerId); } catch (x) {} });
		pull.addEventListener('pointermove', function (e) { if (!down) { return; } var dy = e.clientY - y0; if (Math.abs(dy) > 4) { moved = true; } set(Math.max(rest() * .6, Math.min(full(), h0 + dy))); });
		function end(e) {
			if (!down) { return; } down = false; sheet.classList.remove('is-drag');
			if (!moved) { return; }
			var dy = e.clientY - y0;
			if (state !== 'open') { if (dy > 40) { open(); } else { fold(); } } else if (dy < -60) { fold(); } else { open(); }
		}
		pull.addEventListener('pointerup', end); pull.addEventListener('pointercancel', end);
		pull.addEventListener('click', function () { if (moved) { moved = false; return; } if (state === 'open') { fold(); sc.scrollIntoView({ behavior: still ? 'auto' : 'smooth', block: 'start' }); } else { open(); } });
		sheet.addEventListener('click', function () { if (state !== 'open') { open(); } });
		addEventListener('resize', function () { if (state === 'open') { set(full()); } else if (state === 'rest') { set(rest()); } });
	});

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
