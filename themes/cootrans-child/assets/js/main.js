/* Cootransmosquera · interacciones ligeras, sin jQuery */
(function () {
	'use strict';
	var d = document;
	d.documentElement.classList.add('cm-js');

	/* Cabecera con sombra al hacer scroll */
	var header = d.querySelector('[data-cm-header]');
	if (header) {
		var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
	}

	/* Menú móvil */
	var burger = d.querySelector('[data-cm-burger]');
	var nav = d.querySelector('[data-cm-nav]');
	if (burger && nav) {
		var setOpen = function (open) {
			if (open && header) { nav.style.top = Math.max(0, header.getBoundingClientRect().bottom) + 'px'; }
			burger.setAttribute('aria-expanded', open ? 'true' : 'false');
			nav.classList.toggle('is-open', open);
			d.body.classList.toggle('cm-nav-open', open);
			var sr = burger.querySelector('.screen-reader-text');
			if (sr) { sr.textContent = open ? 'Cerrar menú' : 'Abrir menú'; }
		};
		burger.addEventListener('click', function () { setOpen(burger.getAttribute('aria-expanded') !== 'true'); });
		d.addEventListener('keydown', function (e) { if (e.key === 'Escape' && nav.classList.contains('is-open')) { setOpen(false); burger.focus(); } });
		nav.addEventListener('click', function (e) { if (e.target.closest('a')) { setOpen(false); } });
		window.addEventListener('resize', function () { if (window.innerWidth > 1024) { setOpen(false); } });
	}

	/* Filtro de rutas (pestañas + buscador + ?tipo= en la URL) */
	d.querySelectorAll('[data-cm-rutas]').forEach(function (box) {
		var tabs = box.querySelectorAll('[data-filtro]');
		var input = box.querySelector('[data-buscar]');
		var cards = box.querySelectorAll('.cm-ruta');
		var empty = box.querySelector('[data-vacio]');
		var filtro = '';
		var norm = function (s) { return (s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, ''); };
		var apply = function () {
			var q = norm(input ? input.value : '');
			var visibles = 0;
			cards.forEach(function (c) {
				var ok = (!filtro || c.dataset.tipo === filtro) && (!q || c.dataset.texto.indexOf(q) !== -1);
				c.hidden = !ok;
				if (ok) { visibles++; }
			});
			if (empty) { empty.hidden = visibles !== 0; }
		};
		var select = function (val) {
			filtro = val;
			tabs.forEach(function (t) {
				var on = t.dataset.filtro === val;
				t.classList.toggle('is-active', on);
				t.setAttribute('aria-pressed', on ? 'true' : 'false');
			});
			apply();
		};
		tabs.forEach(function (t) { t.addEventListener('click', function () { select(t.dataset.filtro); }); });
		if (input) { input.addEventListener('input', apply); }
		var inicial = new URLSearchParams(window.location.search).get('tipo');
		if (inicial && box.querySelector('[data-filtro="' + inicial + '"]')) { select(inicial); }
	});

	/* Aparición suave al entrar en pantalla */
	if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		var targets = d.querySelectorAll('.cm-svc, .cm-svc-b, .cm-feature, .cm-stat, .cm-cifra, .cm-ruta, .cm-value, .cm-valor, .cm-news__item, .cm-band');
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
			});
		}, { rootMargin: '0px 0px -8% 0px' });
		targets.forEach(function (el, i) {
			el.classList.add('cm-reveal');
			el.style.transitionDelay = (i % 4) * 70 + 'ms';
			io.observe(el);
		});
	}
})();
