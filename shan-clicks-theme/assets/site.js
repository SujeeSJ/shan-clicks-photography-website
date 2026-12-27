(function () {
	var $ = function (s, r) { return (r || document).querySelector(s); };
	var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
	var calm = matchMedia('(prefers-reduced-motion:reduce)').matches;
	var svg = function (d) { return '<svg class="i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="' + d + '"/></svg>'; };

	/* Header */
	var head = $('.site'), nav = $('#nav'), burger = $('.burger');
	addEventListener('scroll', function () { head.classList.toggle('stuck', scrollY > 80); }, { passive: true });
	function menu(open) { nav.classList.toggle('open', open); burger.setAttribute('aria-expanded', open); }
	burger.addEventListener('click', function () { menu(!nav.classList.contains('open')); });
	nav.addEventListener('click', function (e) {
		var m = e.target.closest('.more');
		if (m) { m.setAttribute('aria-expanded', m.parentNode.classList.toggle('open')); }
		else if (e.target.closest('a')) { menu(false); }
	});
	addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') { return; }
		if (nav.classList.contains('open')) { menu(false); burger.focus(); }
		$$('.has.open').forEach(function (l) { l.classList.remove('open'); $('.more', l).setAttribute('aria-expanded', false); });
	});

	/* Soft entrance for blocks further down the page */
	var ins = $$('[data-in]');
	var show = function (el) { el.classList.add('in'); setTimeout(function () { el.classList.add('done'); }, 1300); };
	if ('IntersectionObserver' in window && !calm) {
		var seen = new IntersectionObserver(function (es) {
			es.filter(function (e) { return e.isIntersecting; }).forEach(function (e, i) {
				e.target.style.setProperty('--d', i * 0.08 + 's'); show(e.target); seen.unobserve(e.target);
			});
		}, { rootMargin: '0px 0px -8% 0px' });
		ins.forEach(function (el) { seen.observe(el); });
	} else { ins.forEach(show); }

	/* Hero photos */
	addEventListener('load', function () { var w = $('.slides'); if (w) { w.classList.add('go'); } }); // The other photos load after the page
	var slides = $$('.slide'), dots = $$('.dots button'), at = 0, timer;
	function go(i) {
		var next = (i + slides.length) % slides.length;
		if (next === at) { return; }
		slides.forEach(function (s) { s.classList.remove('was'); });
		slides[at].classList.add('was'); slides[at].classList.remove('on'); dots[at].removeAttribute('aria-current');
		slides[at].parentNode.classList.add('run');
		at = (i + slides.length) % slides.length;
		slides[at].classList.add('on'); dots[at].setAttribute('aria-current', 'true');
	}
	function play() { clearInterval(timer); if (!calm && !document.hidden) { timer = setInterval(function () { go(at + 1); }, 6500); } }
	if (dots.length) {
		dots.forEach(function (d, i) { d.addEventListener('click', function () { clearInterval(timer); go(i); }); });
		var hero = $('.hero');
		hero.addEventListener('focusin', function () { clearInterval(timer); });
		document.addEventListener('visibilitychange', play);
		play();
	}

	/* Full-size viewer, also used for the showreel */
	var lb, list = [], pos = 0, back;
	function box() {
		if (lb) { return; }
		lb = document.createElement('dialog'); lb.className = 'lb'; lb.setAttribute('aria-label', 'Photo viewer');
		lb.innerHTML = '<span class="c" aria-live="polite"></span><button class="x" aria-label="Close">' + svg('M5 5l14 14M19 5 5 19') + '</button><button class="p" aria-label="Previous photo">' + svg('m15 5-7 7 7 7') + '</button><button class="n" aria-label="Next photo">' + svg('m9 5 7 7-7 7') + '</button><figure><figcaption></figcaption></figure>';
		document.body.appendChild(lb);
		$('.x', lb).onclick = function () { lb.close(); };
		$('.p', lb).onclick = function () { view(pos - 1); };
		$('.n', lb).onclick = function () { view(pos + 1); };
		lb.addEventListener('keydown', function (e) {
			if (!list.length) { return; }
			if (e.key === 'ArrowLeft') { view(pos - 1); } else if (e.key === 'ArrowRight') { view(pos + 1); }
		});
		lb.addEventListener('click', function (e) { if (e.target.tagName === 'FIGURE' || e.target === lb) { lb.close(); } });
		var x0 = null;
		lb.addEventListener('touchstart', function (e) { x0 = e.touches.length === 1 ? e.touches[0].clientX : null; }, { passive: true });
		lb.addEventListener('touchend', function (e) {
			if (x0 === null || !list.length) { return; }
			var d = e.changedTouches[0].clientX - x0; x0 = null;
			if (Math.abs(d) > 50) { view(pos + (d < 0 ? 1 : -1)); }
		});
		lb.addEventListener('close', function () { document.documentElement.style.overflow = ''; $$('img,iframe', lb).forEach(function (n) { n.remove(); }); if (back) { back.focus({ preventScroll: true }); } });
	}
	function open(from) {
		back = from; box();
		$('.p', lb).hidden = $('.n', lb).hidden = list.length < 2;
		$('.p', lb).style.display = $('.n', lb).style.display = list.length < 2 ? 'none' : '';
		document.documentElement.style.overflow = 'hidden'; lb.showModal();
	}
	function view(i, from) {
		var way = i < pos ? -1 : 1;
		pos = (i + list.length) % list.length;
		var a = list[pos], t = $('img', a), im = new Image(), old = $$('img', lb);
		im.alt = t ? t.alt : ''; im.width = a.dataset.w; im.height = a.dataset.h;
		if (t && t.currentSrc) { im.style.background = 'url("' + t.currentSrc + '") center/100% 100%'; } // The small photo shows while the large one loads
		im.onload = function () { im.style.background = ''; };
		im.src = a.href;
		$('figure', lb).prepend(im);
		if (!calm && im.animate) {
			if (from) { // The photo grows out of the one that was pressed
				var A = t.getBoundingClientRect(), B = im.getBoundingClientRect(), k = B.width ? A.width / B.width : 1;
				im.animate([{ transform: 'translate(' + (A.left + A.width / 2 - B.left - B.width / 2) + 'px,' + (A.top + A.height / 2 - B.top - B.height / 2) + 'px) scale(' + k + ')' }, { transform: 'none' }], { duration: 480, easing: 'cubic-bezier(.22,.7,.2,1)' });
			} else { im.animate([{ opacity: 0, transform: 'translateX(' + way * 48 + 'px)' }, { opacity: 1, transform: 'none' }], { duration: 340, easing: 'cubic-bezier(.22,.7,.2,1)' }); }
		}
		old.forEach(function (o) { o.remove(); });
		$('figcaption', lb).textContent = im.alt; $('.c', lb).textContent = (pos + 1) + ' of ' + list.length;
		new Image().src = list[(pos + 1) % list.length].href;
	}
	$$('[data-lightbox]').forEach(function (g) {
		g.addEventListener('click', function (e) {
			var a = e.target.closest('a');
			if (!a || e.ctrlKey || e.metaKey || !window.HTMLDialogElement) { return; }
			e.preventDefault();
			list = $$('a', g).filter(function (x) { return !x.hidden; });
			open(a); view(list.indexOf(a), a);
		});
	});
	$$('[data-video]').forEach(function (a) {
		var m = a.href.match(/(?:youtu\.be\/|v=|shorts\/|embed\/)([\w-]{11})/);
		if (m) { a.addEventListener('click', function (e) {
			e.preventDefault(); list = []; open(a); $('.c', lb).textContent = $('figcaption', lb).textContent = '';
			var f = document.createElement('iframe'); f.allow = 'autoplay; fullscreen'; f.title = 'Showreel'; f.src = 'https://www.youtube-nocookie.com/embed/' + m[1] + '?autoplay=1&rel=0'; $('figure', lb).prepend(f);
		}); }
	});

	/* Photo rows: every row fills the width exactly and no photo is cropped */
	function split(all, W, gap, H) {
		var out = [], row = [], sum = 0;
		var tall = function (n, s) { return (W - gap * (n - 1)) / s; };
		all.forEach(function (a) {
			if (row.length && tall(row.length + 1, sum + a.r) < H && tall(row.length, sum) - H < H - tall(row.length + 1, sum + a.r)) { out.push(row); row = []; sum = 0; }
			row.push(a); sum += a.r;
			if (tall(row.length, sum) <= H) { out.push(row); row = []; sum = 0; }
		});
		if (row.length) { out.push(row); }
		return out.map(function (r) { return { items: r, h: tall(r.length, r.reduce(function (t, a) { return t + a.r; }, 0)) }; });
	}
	function rows(g) {
		var W = g.clientWidth, gap = parseFloat(getComputedStyle(g).columnGap) || 12, H = W < 700 ? 210 : W < 1100 ? 260 : 340, best, low = 1e9;
		var all = $$('a', g).filter(function (a) { a.r = a.dataset.w / a.dataset.h; return !a.hidden; });
		if (!W || !all.length) { return; }
		// Try a few row heights and keep the one whose rows are most even, so no photo is left alone.
		[1, 0.92, 1.08, 0.84, 1.16, 0.76, 1.25, 1.35, 1.5].forEach(function (k) {
			var t = split(all, W, gap, H * k), cost = Math.max.apply(null, t.map(function (r) { return Math.abs(Math.log(r.h / H)); }));
			if (cost < low - 0.02) { low = cost; best = t; }
		});
		g.classList.add('set');
		best.forEach(function (r) {
			var h = r.h > H * 1.7 ? H * 1.2 : r.h;
			r.items.forEach(function (a) { a.style.width = Math.floor(100 * h * a.r) / 100 + 'px'; a.style.height = h + 'px'; });
		});
	}
	var grids = $$('.grid'), lastW = 0;
	function layout() { grids.forEach(rows); }
	layout();
	if (window.ResizeObserver && grids.length) { new ResizeObserver(function () { if (grids[0].clientWidth !== lastW) { lastW = grids[0].clientWidth; layout(); } }).observe(grids[0]); }

	/* Portfolio filter. The choice is kept in the address, so it can be shared. */
	var fs = $$('.filters button');
	function filter(f) {
		var n = 0;
		fs.forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.f === f); });
		var all = $$('.grid a'), was = all.map(function (a) { return a.hidden ? null : a.getBoundingClientRect(); });
		all.forEach(function (a) { a.hidden = f && a.dataset.cat !== f; if (!a.hidden) { n++; } });
		layout();
		if (!calm && document.body.animate) { all.forEach(function (a, i) { // Photos glide to their new places
			if (a.hidden) { return; }
			var b = a.getBoundingClientRect(), o = was[i];
			if (b.top > innerHeight || b.bottom < 0) { return; }
			a.animate([o && o.top < innerHeight * 1.5 ? { transformOrigin: '0 0', transform: 'translate(' + (o.left - b.left) + 'px,' + (o.top - b.top) + 'px) scale(' + o.width / b.width + ',' + o.height / b.height + ')' } : { opacity: 0, transform: 'scale(.92)' }, { transformOrigin: o ? '0 0' : '50% 50%', opacity: 1, transform: 'none' }], { duration: 520, easing: 'cubic-bezier(.22,.7,.2,1)' });
		}); }
		if (window.ScrollTrigger) { ScrollTrigger.refresh(); }
		$('#count').textContent = n + ' photos shown';
	}
	fs.forEach(function (b) { b.addEventListener('click', function () { filter(b.dataset.f); history.replaceState(null, '', b.dataset.f ? '#' + b.dataset.f : location.pathname + location.search); }); });
	function fromHash() { var f = location.hash.slice(1); if (fs.some(function (b) { return b.dataset.f === f; })) { filter(f); } }
	if (fs.length) { if (location.hash) { fromHash(); } addEventListener('hashchange', fromHash); }

	/* Booking form: sends without leaving the page, and still works without this script */
	var form = $('#booking-form');
	if (form && window.fetch) {
		var note = $('#form-note'), btn = $('button', form);
		var say = function (state) {
			var ok = state === 'sent';
			note.className = 'wide note ' + (ok ? 'ok' : 'bad');
			note.textContent = (window.scNotes || {})[state] || 'We could not send this. Please message us on WhatsApp.';
			if (ok) { form.reset(); }
			note.focus();
		};
		form.addEventListener('submit', function (e) {
			e.preventDefault(); btn.disabled = true; btn.textContent = 'Sending';
			fetch(form.getAttribute('action'), { method: 'POST', body: new FormData(form), headers: { 'X-Requested-With': 'fetch' }, credentials: 'same-origin' })
				.then(function (r) { return r.json(); }).then(function (r) { say(r.state); })
				.catch(function () { say('offline'); })
				.then(function () { btn.disabled = false; btn.textContent = 'Send enquiry'; });
		});
		if (note.textContent) { note.focus(); }
	}
})();
