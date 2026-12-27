/* Scroll animation. Everything is visible without this file; it only adds movement. */
(function () {
	if (!window.gsap || !window.ScrollTrigger || matchMedia('(prefers-reduced-motion:reduce)').matches) { return; }
	gsap.registerPlugin(ScrollTrigger);
	if (window.SplitText) { gsap.registerPlugin(SplitText); }
	ScrollTrigger.config({ ignoreMobileResize: true });
	gsap.defaults({ ease: 'power3.out', duration: 0.9 });
	var all = gsap.utils.toArray, one = function (s) { return document.querySelector(s); };
	var below = function (el) { return el.getBoundingClientRect().top > innerHeight * 0.95; };

	/* Once an element comes into view. Observers do not depend on page height, which changes as rows are laid out. */
	function enter(els, fn) {
		var io = new IntersectionObserver(function (es) {
			var now = es.filter(function (e) { return e.isIntersecting; }).map(function (e) { io.unobserve(e.target); return e.target; });
			if (now.length) { fn(now); }
		}, { rootMargin: '0px 0px -8% 0px' });
		els.forEach(function (el) { io.observe(el); });
	}

	/* The lens: aperture blades open over the photo as the page scrolls */
	var iris = one('.iris');
	if (iris) {
		var box = iris.querySelector('.iris-in'), NS = 'http://www.w3.org/2000/svg', N = 8, W, H, s = { p: 0 };
		var svg = document.createElementNS(NS, 'svg'), blades = [];
		svg.setAttribute('class', 'blades'); svg.setAttribute('aria-hidden', 'true');
		for (var k = 0; k < N; k++) {
			var b = document.createElementNS(NS, 'path');
			b.setAttribute('fill', ['#1d1b1c', '#262425', '#2f2c2d', '#383536', '#403d3e', '#373435', '#2d2a2b', '#232122'][k]);
			svg.appendChild(b); blades.push(b);
		}
		box.insertBefore(svg, box.querySelector('.wrap')); iris.classList.add('live');
		var draw = function () {
			var full = Math.hypot(W, H) / 2 / Math.cos(Math.PI / N) + 4, r = Math.min(W, H) * 0.07 + full * s.p, turn = -0.5 + s.p * 1.1, far = full * 4, pt = [];
			for (var i = 0; i <= N; i++) { var a = turn + i * 2 * Math.PI / N; pt.push([W / 2 + r * Math.cos(a), H / 2 + r * Math.sin(a)]); }
			var ray = function (i) { var v = pt[i], u = pt[(i + N - 1) % N], l = Math.hypot(v[0] - u[0], v[1] - u[1]); return [v[0] + (v[0] - u[0]) / l * far, v[1] + (v[1] - u[1]) / l * far]; };
			blades.forEach(function (b, i) { b.setAttribute('d', 'M' + [pt[i], pt[i + 1], ray((i + 1) % N), ray(i)].map(function (q) { return q[0].toFixed(1) + ' ' + q[1].toFixed(1); }).join('L') + 'Z'); });
			svg.style.visibility = s.p >= 1 ? 'hidden' : '';
		};
		var size = function () { W = box.clientWidth; H = box.clientHeight; draw(); };
		size(); ScrollTrigger.addEventListener('refresh', size);
		gsap.timeline({ defaults: { ease: 'none' }, scrollTrigger: { trigger: iris, start: 'top 35%', end: 'bottom bottom', scrub: 0.6 } })
			.to(s, { p: 1, duration: 1, ease: 'power2.in', onUpdate: draw }, 0)
			.fromTo(box.querySelector('img'), { scale: 1.25 }, { scale: 1, duration: 1, ease: 'power1.out' }, 0)
			.fromTo(box.querySelector('.wrap'), { autoAlpha: 0, y: 40 }, { autoAlpha: 1, y: 0, duration: 0.2, ease: 'power2.out' }, 0.86)
			.to({}, { duration: 0.18 });
	}

	/* Depth: photos move a little slower than the page */
	var hero = one('.hero');
	if (hero) {
		gsap.fromTo(hero, { '--py': '0px' }, { '--py': function () { return hero.offsetHeight * 0.14 + 'px'; }, ease: 'none', scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true, invalidateOnRefresh: true } });
	}
	all('.phead-img img,.cta-img img').forEach(function (im) {
		gsap.fromTo(im, { scale: 1.14, yPercent: -5 }, { scale: 1.14, yPercent: 5, ease: 'none', scrollTrigger: { trigger: im.closest('section') || im.parentNode, start: 'top bottom', end: 'bottom top', scrub: true } });
	});

	/* Headings rise line by line */
	if (window.SplitText) {
		document.fonts.ready.then(function () {
			var hs = all('main h2,.cta h2').filter(function (h) { return !h.closest('[data-in],.svcs,.text,.panel,.foot') && !('still' in h.dataset) && below(h); });
			enter(hs, function (now) {
				now.forEach(function (h) {
					var t = SplitText.create(h, { type: 'lines', mask: 'lines' });
					gsap.from(t.lines, { yPercent: 110, stagger: 0.09, onComplete: function () { t.revert(); } });
				});
			});
		});
	}
	var eyes = all('.eye').filter(below);
	eyes.forEach(function (e) { gsap.set(e, { letterSpacing: '.5em', opacity: 0 }); });
	enter(eyes, function (now) { gsap.to(now, { letterSpacing: getComputedStyle(document.body).fontSize === '16px' ? '.18em' : '.28em', opacity: 1, clearProps: 'all' }); });

	/* Gallery photos open from the middle like a shutter */
	var pics = all('.grid a').filter(below);
	gsap.set(pics, { clipPath: 'inset(50% 0% 50% 0% round 6px)' });
	enter(pics, function (now) {
		gsap.to(now, { clipPath: 'inset(0% 0% 0% 0% round 6px)', duration: 0.9, ease: 'power3.inOut', stagger: { each: 0.07, amount: Math.min(0.42, now.length * 0.07) }, clearProps: 'clipPath' });
		gsap.fromTo(now.map(function (a) { return a.querySelector('img'); }), { scale: 1.25 }, { scale: 1, duration: 1.3, clearProps: 'transform' });
	});

	/* Album lies down flat, frames settle on their nails */
	var book = one('.abook');
	if (book && below(book)) {
		gsap.fromTo(book, { transformPerspective: 1400, rotateY: -24, rotateX: 10, scale: 0.9 }, { rotateY: 0, rotateX: 0, scale: 1, ease: 'none', scrollTrigger: { trigger: book, start: 'top 95%', end: 'center 60%', scrub: 0.6 } });
	}
	var fr = all('.wall .fr').filter(below);
	gsap.set(fr, { transformOrigin: '50% -30px', opacity: 0, rotation: function (i) { return [-7, 6, -6][i % 3]; } });
	enter(fr, function (now) {
		gsap.to(now, { opacity: 1, duration: 0.35, stagger: 0.12 });
		gsap.to(now, { rotation: 0, duration: 1.8, ease: 'elastic.out(1,0.45)', stagger: 0.12 });
	});

	/* Steps: each line draws, then its text follows */
	var steps = all('.steps li').filter(below);
	gsap.set(steps, { clipPath: 'inset(0% 100% 0% 0%)' });
	enter(steps, function (now) { gsap.to(now, { clipPath: 'inset(0% 0% 0% 0%)', stagger: 0.16, ease: 'power2.inOut', clearProps: 'clipPath' }); });

	/* The page gets taller when photo rows are laid out or pictures load */
	var wait; new ResizeObserver(function () { clearTimeout(wait); wait = setTimeout(function () { ScrollTrigger.refresh(); }, 200); }).observe(document.body);
})();
