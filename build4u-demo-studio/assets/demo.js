/**
 * Build4U Demo Studio — front-end.
 *
 * Three-field lead form, then a nine-section demo rendered from the industry
 * blueprint. No framework, no CDN: the site is built with DOM nodes so user
 * input is only ever set with textContent.
 */
(function () {
	'use strict';

	var root = null;
	var el = {};
	var booted = false;

	var cfg = window.B4U_DEMO_CONFIG || {};
	var industries = Array.isArray(cfg.industries) ? cfg.industries : [];

	/**
	 * Locate the footer shell. It may be printed after this script.
	 */
	function resolve() {
		root = document.querySelector('.b4u-demo');
		if (!root) {
			return false;
		}

		el = {
		fab: root.querySelector('.b4u-demo-fab'),
		scrim: root.querySelector('[data-b4u-demo-scrim]'),
		dialog: root.querySelector('#b4u-demo-dialog'),
		formWrap: root.querySelector('[data-b4u-demo-form-wrap]'),
		loading: root.querySelector('[data-b4u-demo-loading]'),
		close: root.querySelector('[data-b4u-demo-close]'),
		form: root.querySelector('[data-b4u-demo-form]'),
		error: root.querySelector('[data-b4u-demo-error]'),
		chips: root.querySelector('[data-b4u-demo-industries]'),
		preview: root.querySelector('#b4u-demo-preview'),
		scroll: root.querySelector('[data-b4u-demo-scroll]'),
		canvas: root.querySelector('[data-b4u-demo-canvas]'),
		layout: root.querySelector('[data-b4u-demo-layout]'),
		company: root.querySelector('[data-b4u-demo-company]'),
		exit: root.querySelector('[data-b4u-demo-exit]'),
		devices: Array.prototype.slice.call(root.querySelectorAll('[data-b4u-demo-device]'))
		};

		return true;
	}

	var state = {
		industry: industries.length ? industries[0].key : 'saas',
		sending: false,
		lastFocus: null,
		lockCount: 0
	};

	/* ------------------------------------------------------------- helpers */

	function node(tag, cls, text) {
		var n = document.createElement(tag);
		if (cls) {
			n.className = cls;
		}
		if (typeof text === 'string' && text !== '') {
			n.textContent = text;
		}
		return n;
	}

	function lockScroll() {
		if (state.lockCount === 0) {
			document.body.style.setProperty('--b4u-prev-overflow', document.body.style.overflow || '');
			document.body.style.overflow = 'hidden';
		}
		state.lockCount++;
	}

	function unlockScroll() {
		state.lockCount = Math.max(0, state.lockCount - 1);
		if (state.lockCount === 0) {
			document.body.style.overflow = document.body.style.getPropertyValue('--b4u-prev-overflow') || '';
		}
	}

	function focusables(container) {
		return Array.prototype.slice.call(
			container.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])')
		).filter(function (n) {
			return !n.disabled && n.offsetParent !== null;
		});
	}

	function trap(event, container) {
		if (event.key !== 'Tab') {
			return;
		}
		var list = focusables(container);
		if (!list.length) {
			return;
		}
		var first = list[0];
		var last = list[list.length - 1];

		if (event.shiftKey && document.activeElement === first) {
			event.preventDefault();
			last.focus();
		} else if (!event.shiftKey && document.activeElement === last) {
			event.preventDefault();
			first.focus();
		}
	}

	/* --------------------------------------------------------------- chips */

	function renderChips() {
		if (!el.chips) {
			return;
		}
		el.chips.textContent = '';

		industries.forEach(function (item) {
			var chip = node('button', 'b4u-demo-chip', item.label);
			chip.type = 'button';
			chip.setAttribute('data-key', item.key);
			chip.setAttribute('aria-pressed', item.key === state.industry ? 'true' : 'false');
			chip.addEventListener('click', function () {
				state.industry = item.key;
				Array.prototype.forEach.call(el.chips.children, function (sibling) {
					sibling.setAttribute('aria-pressed', sibling.getAttribute('data-key') === item.key ? 'true' : 'false');
				});
			});
			el.chips.appendChild(chip);
		});
	}

	/* -------------------------------------------------------------- dialog */

	function openDialog(trigger) {
		if (!el.dialog) {
			return;
		}
		state.lastFocus = trigger || document.activeElement;
		el.scrim.hidden = false;
		el.dialog.hidden = false;
		el.preview.hidden = true;
		lockScroll();

		var first = el.dialog.querySelector('input, button');
		if (first) {
			window.setTimeout(function () {
				first.focus();
			}, 30);
		}
	}

	function closeDialog() {
		if (!el.dialog || el.dialog.hidden) {
			return;
		}
		el.dialog.hidden = true;
		el.scrim.hidden = true;
		unlockScroll();
		resetForm();

		if (state.lastFocus && state.lastFocus.focus) {
			state.lastFocus.focus();
		}
	}

	function resetForm() {
		if (!el.form) {
			return;
		}
		el.form.reset();
		el.error.hidden = true;
		el.error.textContent = '';
		el.formWrap.hidden = false;
		el.loading.hidden = true;
		var submit = el.form.querySelector('.b4u-demo-submit');
		if (submit) {
			submit.disabled = false;
			submit.querySelector('span').textContent = 'Build my demo';
		}
		state.sending = false;
	}

	/* ------------------------------------------------------------- preview */

	function openPreview(data) {
		el.dialog.hidden = true;
		el.scrim.hidden = true;
		el.preview.hidden = false;
		state.lockCount = 1;
		document.body.style.overflow = 'hidden';

		if (el.layout) {
			el.layout.textContent = data.layout && data.layout.hash ? data.layout.hash : '—';
		}
		if (el.company) {
			el.company.textContent = data.company || '';
		}

		renderSite(data);
		el.scroll.scrollTop = 0;

		var exit = el.exit || el.preview.querySelector('button');
		if (exit) {
			exit.focus();
		}
	}

	function closePreview() {
		if (el.preview.hidden) {
			return;
		}
		el.preview.hidden = true;
		unlockScroll();
		if (el.fab) {
			el.fab.focus();
		}
	}

	/* ----------------------------------------------------------- site build */

	function renderSite(data) {
		var bp = data.blueprint || {};
		var layout = data.layout || { h: 1, t: 0 };
		var order = Number(layout.t) || 0;
		var hero = Math.min(3, Math.max(1, Number(layout.h) || 1));

		el.canvas.textContent = '';
		el.canvas.className = 'b4u-demo-canvas';

		var site = node('div', 'b4u-site');

		site.appendChild(buildNav(bp, data.company));
		site.appendChild(buildHero(bp, hero));

		var sections = {
			bento: buildBento(bp),
			features: buildFeatures(bp),
			proof: buildProof(bp),
			pricing: buildPricing(bp),
			faq: buildFaq(bp)
		};

		var orders = {
			0: ['bento', 'features', 'proof', 'pricing', 'faq'],
			1: ['features', 'bento', 'pricing', 'proof', 'faq'],
			2: ['bento', 'pricing', 'features', 'faq', 'proof']
		};

		var sequence = orders[order] || orders[0];
		sequence.forEach(function (key, index) {
			var section = sections[key];
			if (!section) {
				return;
			}
			if (index % 2 === 1) {
				section.classList.add('is-band');
			}
			site.appendChild(section);
		});

		site.appendChild(buildClosing(bp, data));
		site.appendChild(buildFooter(data.company));

		el.canvas.appendChild(site);
	}

	function buildNav(bp, company) {
		var nav = node('nav', 'b4u-site-nav');

		var logo = node('div', 'b4u-site-logo', company || 'Your Company');
		logo.appendChild(node('span', '', '.'));

		var links = node('div', 'b4u-site-nav-links');
		['Platform', 'Features', 'Pricing', 'FAQ'].forEach(function (label) {
			links.appendChild(node('span', '', label));
		});

		var cta = node('span', 'b4u-site-nav-cta', bp.cta || 'Get in touch');

		nav.appendChild(logo);
		nav.appendChild(links);
		nav.appendChild(cta);

		return nav;
	}

	function buildHero(bp, hero) {
		var section = node('section', 'b4u-site-hero');
		section.setAttribute('data-hero', String(hero));

		var inner = node('div', 'b4u-site-hero-inner');

		var kicker = node('div', 'b4u-site-kicker', bp.tagline || '');
		var title = node('h1', '', bp.headline || '');
		var sub = node('p', 'b4u-site-sub', bp.subhead || '');

		var actions = node('div', 'b4u-site-actions');
		var primary = node('span', 'b4u-site-btn is-primary', (bp.cta || 'Get in touch') + ' →');
		var ghost = node('span', 'b4u-site-btn is-ghost', 'See the detail');
		actions.appendChild(primary);
		actions.appendChild(ghost);

		inner.appendChild(kicker);
		inner.appendChild(title);
		inner.appendChild(sub);
		inner.appendChild(actions);

		inner.appendChild(buildPanel(bp));
		section.appendChild(inner);

		return section;
	}

	function buildPanel(bp) {
		var panel = node('div', 'b4u-site-panel');

		var bar = node('div', 'b4u-site-panel-bar');
		var dots = node('div', 'b4u-site-dots');
		dots.appendChild(node('i'));
		dots.appendChild(node('i'));
		dots.appendChild(node('i'));
		bar.appendChild(dots);
		bar.appendChild(node('span', '', 'Live workspace'));
		panel.appendChild(bar);

		var badges = node('div', 'b4u-site-badges');
		(bp.badges || []).forEach(function (badge) {
			var cell = node('div', 'b4u-site-badge');
			cell.appendChild(node('strong', '', badge.value || ''));
			cell.appendChild(node('span', '', badge.label || ''));
			badges.appendChild(cell);
		});
		panel.appendChild(badges);

		return panel;
	}

	function buildHead(eyebrow, title, sub) {
		var head = node('div', 'b4u-site-head');
		if (eyebrow) {
			head.appendChild(node('span', 'b4u-site-eyebrow', eyebrow));
		}
		head.appendChild(node('h2', '', title));
		if (sub) {
			head.appendChild(node('p', '', sub));
		}
		return head;
	}

	function buildBento(bp) {
		var section = node('section', 'b4u-site-section');
		section.appendChild(
			buildHead('Built for the day to day', 'What you actually get', 'Four pieces of the system, in the order they matter.')
		);

		var grid = node('div', 'b4u-site-bento');
		(bp.bento || []).forEach(function (item) {
			var tile = node('article', 'b4u-site-tile');
			tile.appendChild(node('span', 'b4u-site-chip', item.badge || ''));
			tile.appendChild(node('h3', '', item.title || ''));
			tile.appendChild(node('p', '', item.desc || ''));
			grid.appendChild(tile);
		});

		section.appendChild(grid);
		return section;
	}

	function buildFeatures(bp) {
		var section = node('section', 'b4u-site-section');
		var split = node('div', 'b4u-site-split');

		var copy = node('div');
		copy.appendChild(node('span', 'b4u-site-eyebrow', 'Why teams pick this'));
		var heading = node('h2', '', 'Less theatre, more follow-through');
		heading.style.fontSize = 'clamp(22px, 2.6vw, 32px)';
		heading.style.marginTop = '10px';
		copy.appendChild(heading);

		var list = node('div', 'b4u-site-features');
		list.style.marginTop = '20px';
		(bp.features || []).forEach(function (item) {
			var feature = node('div', 'b4u-site-feature');
			feature.appendChild(node('h3', '', item.title || ''));
			feature.appendChild(node('p', '', item.desc || ''));
			list.appendChild(feature);
		});
		copy.appendChild(list);

		split.appendChild(copy);
		split.appendChild(node('div', 'b4u-site-visual', ''));

		section.appendChild(split);
		return section;
	}

	function buildProof(bp) {
		var section = node('section', 'b4u-site-section');
		var proof = node('div', 'b4u-site-proof');

		proof.appendChild(node('div', 'b4u-site-stars', '★★★★★'));
		proof.appendChild(node('p', 'b4u-site-quote', '“' + ((bp.proof && bp.proof.quote) || '') + '”'));
		proof.appendChild(node('div', 'b4u-site-author', (bp.proof && bp.proof.author) || ''));
		proof.appendChild(node('div', 'b4u-site-role', (bp.proof && bp.proof.role) || ''));

		section.appendChild(proof);
		return section;
	}

	function buildPricing(bp) {
		var section = node('section', 'b4u-site-section');
		section.appendChild(
			buildHead('Sample pricing', 'Packages, written down', 'Placeholder amounts — the demo shows structure, not final rates.')
		);

		var grid = node('div', 'b4u-site-pricing');
		(bp.pricing || []).forEach(function (plan) {
			var card = node('div', 'b4u-site-plan' + (plan.popular ? ' is-popular' : ''));
			if (plan.popular) {
				card.appendChild(node('span', 'b4u-site-plan-tag', 'Most picked'));
			}
			card.appendChild(node('h3', '', plan.name || ''));

			var price = node('div', 'b4u-site-price', plan.price || '');
			price.appendChild(node('span', '', plan.period || ''));
			card.appendChild(price);

			var list = node('ul');
			(plan.features || []).forEach(function (line) {
				list.appendChild(node('li', '', line));
			});
			card.appendChild(list);

			card.appendChild(node('span', 'b4u-site-btn is-ghost', 'Choose plan'));
			grid.appendChild(card);
		});

		section.appendChild(grid);
		return section;
	}

	function buildFaq(bp) {
		var section = node('section', 'b4u-site-section');
		section.appendChild(buildHead('Questions', 'Before you ask', ''));

		var list = node('div', 'b4u-site-faq');
		(bp.faqs || []).forEach(function (item, index) {
			var wrap = node('div', 'b4u-site-faq-item' + (index === 0 ? ' is-open' : ''));

			var button = node('button', 'b4u-site-faq-q');
			button.type = 'button';
			var label = node('span', '', item.q || '');
			var icon = document.createElement('i');
			button.appendChild(label);
			button.appendChild(icon);

			button.addEventListener('click', function () {
				var open = wrap.classList.contains('is-open');
				Array.prototype.forEach.call(list.children, function (sibling) {
					sibling.classList.remove('is-open');
				});
				if (!open) {
					wrap.classList.add('is-open');
				}
			});

			wrap.appendChild(button);
			wrap.appendChild(node('p', 'b4u-site-faq-a', item.a || ''));
			list.appendChild(wrap);
		});

		section.appendChild(list);
		return section;
	}

	function buildClosing(bp, data) {
		var section = node('section', 'b4u-site-close');
		section.appendChild(node('h2', '', 'Ready to talk about ' + (data.company || 'your business') + '?'));
		section.appendChild(
			node(
				'p',
				'',
				'This is a sample built from your industry. The real site would use your copy, your photos and your pricing.'
			)
		);

		var actions = node('div', 'b4u-site-actions');
		actions.appendChild(node('span', 'b4u-site-btn is-primary', 'Send this to my inbox'));
		section.appendChild(actions);

		return section;
	}

	function buildFooter(company) {
		var footer = node('footer', 'b4u-site-footer');
		footer.appendChild(node('span', '', '© ' + new Date().getFullYear() + ' ' + (company || '')));
		footer.appendChild(node('span', '', 'Sample preview · Build4U'));
		return footer;
	}

	/* ------------------------------------------------------------- request */

	function request(data) {
		var parse = function (res) {
			return res.json().catch(function () {
				return null;
			}).then(function (body) {
				if (body && typeof body.ok === 'boolean') {
					return body;
				}
				throw new Error('bad-response');
			});
		};

		var viaRest = function () {
			if (!cfg.restUrl) {
				throw new Error('no-rest');
			}
			return fetch(cfg.restUrl, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify(data)
			}).then(parse);
		};

		var viaAjax = function () {
			if (!cfg.ajaxUrl) {
				throw new Error('no-ajax');
			}
			var body = new window.FormData();
			body.append('action', 'b4u_demo_generate');
			body.append('payload', JSON.stringify(data));
			return fetch(cfg.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: body
			}).then(parse);
		};

		return viaRest().catch(viaAjax);
	}

	function showError(message) {
		el.error.textContent = message;
		el.error.hidden = false;
	}

	function submit(event) {
		event.preventDefault();
		if (state.sending) {
			return;
		}

		var form = el.form;
		var name = form.elements.name.value.trim();
		var email = form.elements.email.value.trim();
		var company = form.elements.company.value.trim();
		var hp = form.elements.b4u_hp ? form.elements.b4u_hp.value : '';

		el.error.hidden = true;

		if (name.length < 2 || company.length < 2 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
			showError('Please add your name, a valid email and your company name.');
			return;
		}

		state.sending = true;
		var submitBtn = form.querySelector('.b4u-demo-submit');
		submitBtn.disabled = true;
		submitBtn.querySelector('span').textContent = 'Building…';
		el.formWrap.hidden = true;
		el.loading.hidden = false;

		request({
			name: name,
			email: email,
			company: company,
			industry: state.industry,
			b4u_hp: hp
		}).then(function (res) {
			state.sending = false;
			submitBtn.disabled = false;
			submitBtn.querySelector('span').textContent = 'Build my demo';
			el.loading.hidden = true;

			if (!res || !res.ok) {
				el.formWrap.hidden = false;
				showError((res && res.message) || 'Could not build the demo. Please try again.');
				return;
			}

			openPreview(res);
		}).catch(function () {
			state.sending = false;
			submitBtn.disabled = false;
			submitBtn.querySelector('span').textContent = 'Build my demo';
			el.loading.hidden = true;
			el.formWrap.hidden = false;
			showError('Could not reach the server. Please try again in a moment.');
		});
	}

	/* -------------------------------------------------------------- wiring */

	function bind() {
		renderChips();

		Array.prototype.forEach.call(root.querySelectorAll('[data-b4u-demo-open]'), function (trigger) {
			trigger.addEventListener('click', function () {
				openDialog(trigger);
			});
		});

		if (el.close) {
			el.close.addEventListener('click', closeDialog);
		}

		if (el.scrim) {
			el.scrim.addEventListener('click', closeDialog);
		}

		if (el.exit) {
			el.exit.addEventListener('click', closePreview);
		}

		el.devices.forEach(function (button) {
			button.addEventListener('click', function () {
				var mode = button.getAttribute('data-b4u-demo-device');
				el.devices.forEach(function (other) {
					other.classList.toggle('is-active', other === button);
				});
				el.canvas.classList.toggle('is-mobile', mode === 'mobile');
			});
		});

		if (el.form) {
			el.form.addEventListener('submit', submit);
		}

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				if (!el.preview.hidden) {
					closePreview();
				} else if (!el.dialog.hidden) {
					closeDialog();
				}
				return;
			}

			if (!el.dialog.hidden && el.dialog.contains(document.activeElement)) {
				trap(event, el.dialog);
			} else if (!el.preview.hidden && el.preview.contains(document.activeElement)) {
				trap(event, el.preview);
			}
		});
	}

	/**
	 * Start once, and only when the shell exists. If the script is parsed
	 * before the footer markup (WordPress prints footer scripts at
	 * wp_footer 20), wait for the DOM instead of giving up.
	 */
	function boot() {
		if (booted) {
			return true;
		}
		if (!resolve()) {
			return false;
		}

		booted = true;
		bind();

		return true;
	}

	function start() {
		if (boot()) {
			return;
		}

		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', boot);
		}

		window.addEventListener('load', boot);

		var tries = 0;
		var timer = window.setInterval(function () {
			tries += 1;
			if (boot() || tries > 50) {
				window.clearInterval(timer);
			}
		}, 100);
	}

	start();
})();
