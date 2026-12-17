/**
 * ISH Verpakkingen theme script. Vanilla JS; hooks into WooCommerce's jQuery
 * events where WooCommerce itself uses them (add to cart, variations, checkout).
 */
(function () {
	'use strict';

	var D = document;
	var H = D.documentElement;
	var CFG = window.ISH || { i18n: {}, tiers: [] };
	var T = CFG.i18n || {};
	var $ = function (s, r) { return (r || D).querySelector(s); };
	var $$ = function (s, r) { return Array.prototype.slice.call((r || D).querySelectorAll(s)); };
	var jq = window.jQuery;
	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	var locale = (CFG.lang || 'nl') + '-BE';
	function eur(n, dec) {
		try {
			return new Intl.NumberFormat(locale, { style: 'currency', currency: 'EUR', minimumFractionDigits: dec || 2, maximumFractionDigits: dec || 2 }).format(n);
		} catch (e) {
			return '€' + Number(n).toFixed(dec || 2).replace('.', ',');
		}
	}
	function esc(s) {
		return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; });
	}
	function dual(ex, inc, dec) {
		return '<span class="dp"><span class="v-ex">' + eur(ex, dec) + '</span><span class="v-in">' + eur(inc, dec) + '</span></span>';
	}
	function vatIncl() { return H.classList.contains('vat-incl'); }

	/* ------------------------------------------------------------------
	 * Btw switch
	 * ---------------------------------------------------------------- */
	function syncVat() {
		$$('[data-vat]').forEach(function (b) { b.setAttribute('aria-pressed', vatIncl() ? 'true' : 'false'); });
	}
	syncVat();
	D.addEventListener('click', function (e) {
		var b = e.target.closest('[data-vat]');
		if (!b) { return; }
		var incl = !vatIncl();
		H.classList.toggle('vat-incl', incl);
		H.classList.toggle('vat-excl', !incl);
		D.cookie = 'ish_vat=' + (incl ? 'incl' : 'excl') + ';path=/;max-age=31536000;SameSite=Lax';
		syncVat();
		D.dispatchEvent(new CustomEvent('ish:vat'));
		var body = D.body.classList;
		if (body.contains('woocommerce-cart') || body.contains('woocommerce-checkout')) {
			location.reload();
		} else if (jq) {
			jq(D.body).trigger('wc_fragment_refresh');
		}
	});

	/* ------------------------------------------------------------------
	 * Mega menus (categories + business types) and mobile menu
	 * ---------------------------------------------------------------- */
	var lastPointer = 'mouse';
	D.addEventListener('pointerdown', function (e) { lastPointer = e.pointerType || 'mouse'; }, true);
	var megaBtns = $$('[data-mega]');
	function openMega(id) {
		megaBtns.forEach(function (b) {
			var m = D.getElementById(b.getAttribute('data-mega'));
			var on = b.getAttribute('data-mega') === id;
			if (m) { m.hidden = !on; }
			b.classList.toggle('open', on);
			b.setAttribute('aria-expanded', on ? 'true' : 'false');
		});
		D.body.classList.toggle('mega-on', !!id);
	}
	function currentMega() {
		var b = megaBtns.filter(function (x) { return x.classList.contains('open'); })[0];
		return b ? b.getAttribute('data-mega') : '';
	}
	megaBtns.forEach(function (b) {
		b.setAttribute('aria-expanded', 'false');
		b.setAttribute('aria-controls', b.getAttribute('data-mega'));
		b.addEventListener('click', function () {
			var id = b.getAttribute('data-mega');
			openMega(currentMega() === id ? '' : id);
		});
	});
	// Desktop mouse: open on hover, close when the pointer leaves the menu bar.
	var mt;
	var desk = function () { return window.innerWidth > 900 && lastPointer === 'mouse'; };
	D.addEventListener('mouseover', function (e) {
		if (!desk()) { return; }
		var b = e.target.closest('[data-mega]');
		if (b) {
			clearTimeout(mt);
			mt = setTimeout(function () { openMega(b.getAttribute('data-mega')); }, 120);
			return;
		}
		if (e.target.closest('.mega')) { clearTimeout(mt); return; }
		// Over another menu-bar link: close the mega menu so its own preview shows.
		if (currentMega() && e.target.closest('nav.mn .lks, nav.mn .menu')) {
			clearTimeout(mt);
			mt = setTimeout(function () { openMega(''); }, 120);
		}
	});
	D.addEventListener('mouseout', function (e) {
		if (!desk()) { return; }
		var n = e.target.closest('nav.mn');
		if (!n || (e.relatedTarget && n.contains(e.relatedTarget))) { return; }
		clearTimeout(mt);
		mt = setTimeout(function () { openMega(''); }, 260);
	});
	function showPane(link) {
		var id = link.getAttribute('data-mc');
		var mega = link.closest('.mega');
		if (!id || !mega) { return; }
		$$('.mcats a[data-mc]', mega).forEach(function (a) { a.classList.toggle('on', a === link); });
		$$('.mpane[data-mc]', mega).forEach(function (p) { p.hidden = p.getAttribute('data-mc') !== id; });
		var promos = $$('.mpromo[data-mc]', mega);
		if (promos.length) {
			var has = promos.some(function (p) { return p.getAttribute('data-mc') === id; });
			promos.forEach(function (p, k) { p.hidden = has ? p.getAttribute('data-mc') !== id : k !== 0; });
		}
	}
	$$('.mcats a[data-mc]').forEach(function (a, k) {
		if (k === 0) { a.classList.add('on'); }
		a.addEventListener('mouseenter', function () { showPane(a); });
		a.addEventListener('focus', function () { showPane(a); });
		a.addEventListener('click', function (e) {
			// Touch: first tap opens the pane, second tap follows the link.
			if (lastPointer === 'touch' && window.innerWidth > 900 && !a.classList.contains('on')) {
				e.preventDefault();
				showPane(a);
			}
		});
	});
	D.addEventListener('click', function (e) {
		if (currentMega() && !e.target.closest('.mega, [data-mega]')) { openMega(''); }
		if (!e.target.closest('.srch')) { $$('.sugg').forEach(function (s) { s.hidden = true; }); }
	});
	D.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') {
			var cur = currentMega();
			if (cur) {
				openMega('');
				var btn = $('[data-mega="' + cur + '"]');
				if (btn) { btn.focus(); }
			}
			D.body.classList.remove('flt-on');
			var f = $('#filters');
			if (f) { f.classList.remove('open'); }
			$$('.sugg').forEach(function (s) { s.hidden = true; });
		}
	});
	var burger = $('nav.mn .burger');
	if (burger) {
		burger.addEventListener('click', function () {
			var nav = burger.closest('nav.mn');
			var open = !nav.classList.contains('open');
			nav.classList.toggle('open', open);
			burger.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}

	/* ------------------------------------------------------------------
	 * Quantity steppers (cards, product page, cart)
	 * ---------------------------------------------------------------- */
	D.addEventListener('click', function (e) {
		var b = e.target.closest('[data-step]');
		if (!b) { return; }
		var wrap = b.closest('.qty, .quantity');
		var input = wrap && $('input', wrap);
		if (!input) { return; }
		var step = parseFloat(input.step) || 1;
		var min = input.min !== '' ? parseFloat(input.min) : 1;
		var max = input.max !== '' ? parseFloat(input.max) : Infinity;
		var v = (parseFloat(input.value) || 0) + step * parseInt(b.getAttribute('data-step'), 10);
		input.value = Math.min(max, Math.max(min || 0, v));
		input.dispatchEvent(new Event('input', { bubbles: true }));
		input.dispatchEvent(new Event('change', { bubbles: true }));
	});

	/* ------------------------------------------------------------------
	 * Product cards: size chips pick the variation that the cart button adds
	 * ---------------------------------------------------------------- */
	function setData(el, key, val) {
		el.setAttribute('data-' + key, val);
		if (jq) { jq(el).data(key, val); }
	}
	D.addEventListener('click', function (e) {
		var chip = e.target.closest('.szc button[data-vid]');
		if (!chip) { return; }
		var card = chip.closest('.card');
		$$('.szc button', card).forEach(function (b) { b.setAttribute('aria-pressed', b === chip ? 'true' : 'false'); });
		var ex = +chip.getAttribute('data-ex');
		var inc = +chip.getAttribute('data-in');
		var btn = $('.cb.ajax_add_to_cart', card);
		if (btn) {
			setData(btn, 'product_id', chip.getAttribute('data-vid'));
			setData(btn, 'product_sku', chip.getAttribute('data-sku') || '');
			btn.disabled = chip.getAttribute('data-ok') === '0';
		}
		var price = $('.pbox b', card);
		if (price) { price.innerHTML = dual(ex, inc); }
		var fr = $('.pbox .fr', card);
		if (fr) { fr.textContent = ''; }
		var alt = $('.alt', card);
		if (alt) {
			alt.innerHTML = '<span class="v-ex">' + eur(inc) + ' ' + esc(T.incl) + '</span><span class="v-in">' + eur(ex) + ' ' + esc(T.excl) + '</span>';
		}
	});

	/* Homepage "popular" tabs */
	$$('.ptabs').forEach(function (tabs) {
		var sec = tabs.closest('.sec') || D;
		tabs.addEventListener('click', function (e) {
			var b = e.target.closest('button[data-tab]');
			if (!b) { return; }
			var tab = b.getAttribute('data-tab');
			$$('button', tabs).forEach(function (x) { var on = x === b; x.classList.toggle('on', on); x.setAttribute('aria-pressed', on ? 'true' : 'false'); });
			var shown = 0;
			$$('li.card', sec).forEach(function (li) {
				var ok = tab ? (' ' + (li.getAttribute('data-cats') || '') + ' ').indexOf(' ' + tab + ' ') > -1 : !li.hasAttribute('data-extra');
				ok = ok && shown < 8;
				if (ok) { shown++; }
				li.hidden = !ok;
			});
		});
	});

	var toast = $('.toast');
	var toastTimer;
	function showToast(html) {
		if (!toast) { return; }
		toast.innerHTML = html;
		toast.hidden = false;
		requestAnimationFrame(function () { toast.classList.add('on'); });
		clearTimeout(toastTimer);
		toastTimer = setTimeout(function () {
			toast.classList.remove('on');
			setTimeout(function () { toast.hidden = true; }, 300);
		}, 3600);
	}
	if (jq) {
		jq(D.body).on('added_to_cart', function (ev, fragments, hash, $btn) {
			var btn = $btn && $btn[0];
			var name = '';
			var qty = 1;
			if (btn) {
				var card = btn.closest('.card');
				var title = card ? $('.woocommerce-loop-product__title', card) : $('.info h1');
				name = title ? title.textContent.trim() : '';
				qty = parseInt(btn.getAttribute('data-quantity'), 10) || 1;
				btn.classList.add('done');
				setTimeout(function () { btn.classList.remove('done', 'added'); }, 1800);
			}
			showToast(ish_icon_check() + '<span>' + qty + ' × ' + esc(name) + ' ' + esc(T.added) + '</span><a href="' + esc(CFG.cartUrl) + '">' + esc(T.viewCart) + ' ›</a>');
		});
	}
	function ish_icon_check() {
		return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>';
	}

	/* ------------------------------------------------------------------
	 * Live search suggestions (WooCommerce Store API)
	 * ---------------------------------------------------------------- */
	$$('.srch').forEach(function (form) {
		var input = $('input[type=search]', form);
		var box = $('.sugg', form);
		if (!input || !box || !CFG.storeApi) { return; }
		var timer;
		var ctrl;
		var active = -1;
		input.setAttribute('aria-autocomplete', 'list');
		input.addEventListener('input', function () {
			clearTimeout(timer);
			var q = input.value.trim();
			if (q.length < 2) { box.hidden = true; return; }
			timer = setTimeout(function () {
				if (ctrl) { ctrl.abort(); }
				ctrl = window.AbortController ? new AbortController() : null;
				var url = CFG.storeApi + (CFG.storeApi.indexOf('?') > -1 ? '&' : '?') + 'per_page=6&search=' + encodeURIComponent(q);
				fetch(url, ctrl ? { signal: ctrl.signal } : {}).then(function (r) { return r.json(); }).then(function (items) {
					active = -1;
					if (!Array.isArray(items) || !items.length) {
						box.innerHTML = '<p class="none">' + esc(T.noResults) + '</p>';
					} else {
						box.innerHTML = items.map(function (p) {
							var img = p.images && p.images[0] ? '<img src="' + esc(p.images[0].thumbnail || p.images[0].src) + '" alt="" loading="lazy" width="44" height="44">' : '<span class="ph"></span>';
							var name = D.createElement('div');
							name.innerHTML = p.name;
							return '<a role="option" href="' + esc(p.permalink) + '">' + img + '<b>' + esc(name.textContent) + '</b></a>';
						}).join('') + '<button type="submit" class="all-r">' + esc(T.allResults) + ' ›</button>';
					}
					box.hidden = false;
				}).catch(function () {});
			}, 220);
		});
		input.addEventListener('keydown', function (e) {
			var links = $$('a', box);
			if (box.hidden || !links.length) { return; }
			if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
				e.preventDefault();
				active = (active + (e.key === 'ArrowDown' ? 1 : -1) + links.length) % links.length;
				links.forEach(function (a, i) { a.classList.toggle('on', i === active); });
			} else if (e.key === 'Enter' && active > -1) {
				e.preventDefault();
				location.href = links[active].href;
			}
		});
	});

	/* ------------------------------------------------------------------
	 * Product page: size buttons + live volume discount table
	 * ---------------------------------------------------------------- */
	function swatches(form) {
		$$('table.variations select', form).forEach(function (sel) {
			if (sel.nextElementSibling && sel.nextElementSibling.classList.contains('sw')) { return; }
			var wrap = D.createElement('div');
			wrap.className = 'sw';
			wrap.setAttribute('role', 'radiogroup');
			var label = form.querySelector('label[for="' + sel.id + '"]');
			if (label) { wrap.setAttribute('aria-label', label.textContent.trim()); }
			sel.classList.add('sw-src');
			sel.insertAdjacentElement('afterend', wrap);
			build(sel, wrap);
		});
	}
	function build(sel, wrap) {
		wrap.innerHTML = '';
		Array.prototype.forEach.call(sel.options, function (o) {
			if (!o.value) { return; }
			var b = D.createElement('button');
			b.type = 'button';
			b.textContent = o.textContent;
			b.setAttribute('role', 'radio');
			b.setAttribute('aria-checked', o.value === sel.value ? 'true' : 'false');
			if (o.disabled) { b.disabled = true; }
			b.addEventListener('click', function () {
				sel.value = sel.value === o.value ? '' : o.value;
				sel.dispatchEvent(new Event('change', { bubbles: true }));
				$$('button', wrap).forEach(function (x) { x.setAttribute('aria-checked', x === b && sel.value ? 'true' : 'false'); });
			});
			wrap.appendChild(b);
		});
	}

	var tier = $('[data-tier]');
	var tierBase = tier ? { ex: +tier.getAttribute('data-ex'), inc: +tier.getAttribute('data-in'), units: +tier.getAttribute('data-units') } : null;
	var tierCur = tierBase ? Object.assign({}, tierBase) : null;
	var tiers = tier ? JSON.parse(tier.getAttribute('data-tiers') || '[]') : [];

	function pct(q) {
		var p = 0;
		tiers.forEach(function (t) { if (q >= t[0]) { p = t[1]; } });
		return p;
	}
	function qtyInput() { return $('form.cart .qty'); }
	function renderTier() {
		if (!tier || !tierCur) { return; }
		var q = Math.max(1, parseInt((qtyInput() || { value: 1 }).value, 10) || 1);
		var p = pct(q);
		var rows = $$('tbody tr', tier);
		var activeRow = null;
		rows.forEach(function (tr) {
			var min = +tr.getAttribute('data-min');
			var f = 1 - (min === 1 ? 0 : pct(min)) / 100;
			var box = $('[data-cell=box]', tr);
			if (box) { box.outerHTML = dual(tierCur.ex * f, tierCur.inc * f).replace('class="dp"', 'class="dp" data-cell="box"'); }
			var pc = $('[data-cell=pc]', tr);
			if (pc) {
				pc.outerHTML = tierCur.units ? dual(tierCur.ex * f / tierCur.units, tierCur.inc * f / tierCur.units, 4).replace('class="dp"', 'class="dp" data-cell="pc"') : '<span data-cell="pc">—</span>';
			}
			if (min <= q) { activeRow = tr; }
		});
		rows.forEach(function (tr) { tr.classList.toggle('on', tr === activeRow); });

		var unit = (vatIncl() ? tierCur.inc : tierCur.ex) * (1 - p / 100);
		var full = (vatIncl() ? tierCur.inc : tierCur.ex) * q;
		var total = unit * q;
		var out = $('[data-total]', tier);
		if (out) {
			var txt = '<b>' + esc(T.total) + ': ' + eur(total) + '</b> <small>' + (vatIncl() ? esc(T.incl) : esc(T.excl)) + '</small> · ' + q + ' ' + esc(q === 1 ? T.box : T.boxes);
			if (tierCur.units) { txt += ' · ' + eur(unit / tierCur.units, 4) + ' ' + esc(T.perPiece); }
			if (p > 0) { txt += ' · <span class="save">' + esc(T.save) + ' ' + eur(full - total) + '</span>'; }
			out.innerHTML = txt;
		}
	}
	if (tier) {
		renderTier();
		D.addEventListener('input', function (e) { if (e.target.matches('form.cart .qty')) { renderTier(); } });
		D.addEventListener('change', function (e) { if (e.target.matches('form.cart .qty')) { renderTier(); } });
		D.addEventListener('ish:vat', renderTier);
	}

	if (jq) {
		jq(function () {
			jq('form.variations_form').each(function () {
				var form = this;
				swatches(form);
				jq(form).on('woocommerce_update_variation_values', function () {
					$$('table.variations select', form).forEach(function (sel) {
						var wrap = sel.nextElementSibling;
						if (wrap && wrap.classList.contains('sw')) { build(sel, wrap); }
					});
				});
				jq(form).on('found_variation', function (ev, v) {
					if (!tierCur) { return; }
					tierCur = { ex: +v.ish_ex || tierBase.ex, inc: +v.ish_in || tierBase.inc, units: +v.ish_units || tierBase.units };
					renderTier();
				});
				jq(form).on('reset_data', function () {
					if (!tierCur) { return; }
					tierCur = Object.assign({}, tierBase);
					renderTier();
				});
			});

			// Checkout: show business fields only for business customers.
			var ctype = $$('input[name="billing_customer_type"]');
			if (ctype.length) {
				var sync = function () {
					var checked = $('input[name="billing_customer_type"]:checked');
					var biz = !checked || checked.value !== 'private';
					$$('.ish-b2b').forEach(function (row) {
						row.hidden = !biz;
						row.classList.toggle('validate-required', biz);
						var lbl = $('label', row);
						if (lbl && biz && !$('.required', lbl)) {
							lbl.insertAdjacentHTML('beforeend', ' <abbr class="required" title="required">*</abbr>');
						}
						if (lbl && !biz) { $$('.required', lbl).forEach(function (r) { r.remove(); }); }
						var opt = lbl && $('.optional', lbl);
						if (opt) { opt.hidden = biz; }
					});
				};
				ctype.forEach(function (r) {
					r.addEventListener('change', function () { sync(); jq(D.body).trigger('update_checkout'); });
				});
				var vat = $('#billing_vat_number');
				if (vat) { vat.addEventListener('change', function () { jq(D.body).trigger('update_checkout'); }); }
				sync();
			}
		});
	}

	/* ------------------------------------------------------------------
	 * Filters (mobile drawer, "show more")
	 * ---------------------------------------------------------------- */
	D.addEventListener('click', function (e) {
		var f = $('#filters');
		if (e.target.closest('[data-flt-open]')) { D.body.classList.add('flt-on'); if (f) { f.classList.add('open'); f.setAttribute('tabindex', '-1'); f.focus(); } }
		if (e.target.closest('[data-flt-close]')) { D.body.classList.remove('flt-on'); if (f) { f.classList.remove('open'); } }
		var more = e.target.closest('[data-more]');
		if (more) {
			var g = more.closest('.fg');
			g.classList.toggle('open');
			more.hidden = true;
		}
	});

	/* ------------------------------------------------------------------
	 * Homepage banner slider + product rows
	 * ---------------------------------------------------------------- */
	$$('[data-slider]').forEach(function (sl) {
		var slides = $$('.slide', sl);
		var dots = $$('.dots button', sl);
		if (slides.length < 2) { return; }
		var i = 0;
		var timer;
		function go(n) {
			i = (n + slides.length) % slides.length;
			slides.forEach(function (s, k) { s.classList.toggle('on', k === i); s.setAttribute('aria-hidden', k === i ? 'false' : 'true'); if (k === i) { s.removeAttribute('tabindex'); } else { s.setAttribute('tabindex', '-1'); } });
			dots.forEach(function (d, k) { d.classList.toggle('on', k === i); });
		}
		function play() { if (!reduced) { timer = setInterval(function () { go(i + 1); }, 6000); } }
		dots.forEach(function (d) { d.addEventListener('click', function () { clearInterval(timer); go(+d.getAttribute('data-go')); play(); }); });
		sl.addEventListener('mouseenter', function () { clearInterval(timer); });
		sl.addEventListener('mouseleave', function () { clearInterval(timer); play(); });
		play();
	});
	D.addEventListener('click', function (e) {
		var b = e.target.closest('[data-scroll]');
		if (!b) { return; }
		var row = $('[data-row]', b.closest('.sec'));
		if (row) { row.scrollBy({ left: row.clientWidth * 0.9 * parseInt(b.getAttribute('data-scroll'), 10), behavior: reduced ? 'auto' : 'smooth' }); }
	});
	/* ------------------------------------------------------------------
	 * Product page: size buttons, live price, volume discount, add to cart
	 * ---------------------------------------------------------------- */
	var info = $('[data-ish-pp]');
	if (info) {
		var rows = JSON.parse(info.getAttribute('data-tiers') || '[[1,0]]');
		var form = $('form.cart', info);
		var qtyIn = form && $('input[name="quantity"]', form);
		var addb = $('#addb');
		var pbox = $('.pricebox', info);
		var cur = { ex: parseFloat(pbox.getAttribute('data-ex')) || 0, inc: parseFloat(pbox.getAttribute('data-in')) || 0 };
		var pimg = $('#pimg');
		var pimgSrc = pimg ? pimg.currentSrc || pimg.src : '';
		var pct = function (q) { var d = 0; rows.forEach(function (r) { if (q >= r[0]) { d = r[1]; } }); return d; };
		var render = function () {
			var q = Math.max(1, parseInt(qtyIn ? qtyIn.value : 1, 10) || 1);
			var d = pct(q);
			var f = 1 - d / 100;
			$('#pp').innerHTML = dual(cur.ex * f, cur.inc * f, 2);
			$('#pp2').innerHTML = '<span class="v-ex">' + eur(cur.inc * f) + ' ' + esc(T.incl21 || '') + '</span><span class="v-in">' + eur(cur.ex * f) + ' ' + esc(T.excl || '') + '</span>';
			var tb = $('#tier');
			if (tb) {
				tb.innerHTML = rows.map(function (r, i) {
					var nx = rows[i + 1];
					var on = q >= r[0] && (!nx || q < nx[0]);
					var g = 1 - r[1] / 100;
					return '<tr class="' + (on ? 'on' : '') + '"><td>' + (nx ? (nx[0] - 1 > r[0] ? r[0] + '–' + (nx[0] - 1) : r[0]) : r[0] + '+') + '</td><td>' + dual(cur.ex * g, cur.inc * g, 2) + '</td><td>' + (r[1] ? '−' + String(r[1]).replace('.', ',') + '%' : '–') + '</td></tr>';
				}).join('');
			}
			var ap = $('#addp');
			if (ap) { ap.outerHTML = dual(cur.ex * f * q, cur.inc * f * q, 2).replace('class="dp"', 'class="dp" id="addp"'); }
			if (addb) { setData(addb, 'quantity', q); }
			var nu = $('#nudge');
			if (nu) {
				var next = rows.filter(function (r) { return r[0] > q; })[0];
				nu.textContent = next ? (T.more || '').replace('%1$d', next[0] - q).replace('%2$s', String(next[1]).replace('.', ',')).replace('%%', '%') : (T.top || '');
			}
		};
		$$('.sz button', info).forEach(function (b) {
			b.addEventListener('click', function () {
				$$('.sz button', info).forEach(function (x) { var on = x === b; x.classList.toggle('on', on); x.setAttribute('aria-pressed', on ? 'true' : 'false'); });
				cur.ex = parseFloat(b.getAttribute('data-ex')) || 0;
				cur.inc = parseFloat(b.getAttribute('data-in')) || 0;
				var l = b.getAttribute('data-l');
				['#psize', '#pspec-size'].forEach(function (id) { var el = $(id); if (el) { el.textContent = l; } });
				if (form) {
					var vid = $('input[name="variation_id"]', form);
					if (vid) { vid.value = b.getAttribute('data-vid'); }
					$$('input[data-attr]', form).forEach(function (x) { x.parentNode.removeChild(x); });
					var attrs = JSON.parse(b.getAttribute('data-attrs') || '{}');
					Object.keys(attrs).forEach(function (k) {
						var h = D.createElement('input');
						h.type = 'hidden'; h.name = k; h.value = attrs[k]; h.setAttribute('data-attr', '');
						form.appendChild(h);
					});
				}
				if (addb) {
					setData(addb, 'product_id', b.getAttribute('data-vid'));
					setData(addb, 'product_sku', b.getAttribute('data-sku') || '');
					addb.disabled = b.getAttribute('data-ok') === '0';
				}
				if (pimg) {
					var src = b.getAttribute('data-img') || pimgSrc;
					if (src && pimg.src !== src) { pimg.removeAttribute('srcset'); pimg.src = src; }
				}
				render();
			});
		});
		if (qtyIn) { qtyIn.addEventListener('input', render); }
		$$('.thumbs button').forEach(function (b) {
			b.addEventListener('click', function () { if (pimg) { pimg.removeAttribute('srcset'); pimg.src = b.getAttribute('data-full'); } });
		});
		render();
	}
})();
