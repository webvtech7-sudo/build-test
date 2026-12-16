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
	var captcha = cfg.captcha && cfg.captcha.enabled ? cfg.captcha : null;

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
		captcha: root.querySelector('[data-b4u-demo-captcha]'),
		captchaWidgetId: null,
		chips: root.querySelector('[data-b4u-demo-industries]'),
		preview: root.querySelector('#b4u-demo-preview'),
		scroll: root.querySelector('[data-b4u-demo-scroll]'),
		canvas: root.querySelector('[data-b4u-demo-canvas]'),
		layout: root.querySelector('[data-b4u-demo-layout]'),
		layoutTag: root.querySelector('[data-b4u-demo-layout-tag]'),
		styleTag: root.querySelector('[data-b4u-demo-style]'),
		company: root.querySelector('[data-b4u-demo-company]'),
		exit: root.querySelector('[data-b4u-demo-exit]'),
		select: root.querySelector('[data-b4u-demo-select]'),
		thanks: root.querySelector('[data-b4u-demo-thanks]'),
		thanksTitle: root.querySelector('[data-b4u-demo-thanks-title]'),
		thanksNote: root.querySelector('[data-b4u-demo-thanks-note]'),
		thanksClose: root.querySelector('[data-b4u-demo-thanks-close]'),
		thanksHome: root.querySelector('[data-b4u-demo-thanks-home]'),
		devices: Array.prototype.slice.call(root.querySelectorAll('[data-b4u-demo-device]'))
		};

		return true;
	}

	var state = {
		industry: industries.length ? industries[0].key : 'saas',
		sending: false,
		selecting: false,
		selected: false,
		current: null,
		lastFocus: null,
		lockCount: 0,
		device: 'desktop'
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
			var picked = item.key === state.industry;
			var chip = node('button', 'b4u-demo-chip');
			chip.type = 'button';
			chip.setAttribute('data-key', item.key);
			chip.setAttribute('aria-pressed', picked ? 'true' : 'false');
			chip.setAttribute('aria-label', item.label || item.key);
			chip.setAttribute('title', item.label || item.key);

			var mark = node('span', 'b4u-demo-chip-mark', (item.short || item.label || '?').charAt(0));
			mark.setAttribute('aria-hidden', 'true');
			chip.appendChild(mark);

			var text = node('span', 'b4u-demo-chip-text', item.short || item.label || '');
			chip.appendChild(text);

			var tick = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
			tick.setAttribute('viewBox', '0 0 24 24');
			tick.setAttribute('class', 'b4u-demo-chip-tick');
			tick.setAttribute('aria-hidden', 'true');
			tick.setAttribute('focusable', 'false');
			var path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
			path.setAttribute('d', 'M4 12.5 9 17.5 20 6.5');
			tick.appendChild(path);
			chip.appendChild(tick);

			chip.addEventListener('click', function () {
				state.industry = item.key;
				warmImages(item.key);
				Array.prototype.forEach.call(el.chips.children, function (sibling) {
					sibling.setAttribute('aria-pressed', sibling.getAttribute('data-key') === item.key ? 'true' : 'false');
				});
			});
			el.chips.appendChild(chip);
		});

		warmImages(state.industry);
	}

	/* -------------------------------------------------------------- dialog */

	/**
	 * Highlight the field that stopped the submit, and clear it again as soon
	 * as the visitor types. The summary line stays for screen readers.
	 */
	function markInvalid(input) {
		if (!input) {
			return;
		}
		input.setAttribute('aria-invalid', 'true');
		var field = input.closest ? input.closest('.b4u-demo-field') : null;
		if (field) {
			field.classList.add('is-invalid');
		}
	}

	function clearInvalid() {
		if (!el.form) {
			return;
		}
		Array.prototype.forEach.call(el.form.querySelectorAll('.b4u-demo-field.is-invalid'), function (field) {
			field.classList.remove('is-invalid');
			var input = field.querySelector('input');
			if (input) {
				input.removeAttribute('aria-invalid');
			}
		});
	}

	function openDialog(trigger) {
		if (!el.dialog) {
			return;
		}
		state.lastFocus = trigger || document.activeElement;
		el.scrim.hidden = false;
		el.dialog.hidden = false;
		renderCaptcha();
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
		state.current = data;
		state.selected = false;
		if (el.thanks) {
			el.thanks.hidden = true;
		}
		if (el.select) {
			el.select.disabled = false;
			el.select.classList.remove('is-done');
			el.select.querySelector('span').textContent = 'Select this template';
		}
		el.dialog.hidden = true;
		el.scrim.hidden = true;
		el.preview.hidden = false;
		state.lockCount = 1;
		document.body.style.overflow = 'hidden';

		if (el.layout) {
			el.layout.textContent = data.layout && data.layout.hash ? data.layout.hash : '—';
		}

		var style = data.style || {};
		if (el.styleTag) {
			var bits = [style.paletteLabel, style.typeLabel, style.shapeLabel, style.headingLabel, style.navLabel].filter(Boolean);
			el.styleTag.textContent = bits.length ? bits.join(' · ') : 'Theme default';
			el.styleTag.hidden = false;
			el.styleTag.title = 'This demo uses its own palette and type treatment';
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

	var ICON_PATHS = {
		flow: 'M3 7h11a3 3 0 0 1 0 6H9a3 3 0 0 0 0 6h12',
		chart: 'M4 19V5M4 19h16M8 15l3-4 3 3 4-6',
		layers: 'M12 3l9 5-9 5-9-5 9-5zM3 13l9 5 9-5',
		home: 'M4 10.5L12 4l8 6.5V20a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-9.5zM9.5 21v-6h5v6',
		building: 'M4 21V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v15M14 10h4a2 2 0 0 1 2 2v9M8 8h2M8 12h2M8 16h2M17 14h1M17 18h1M3 21h18',
		globe: 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM3 12h18M12 3c2.5 2.4 4 5.6 4 9s-1.5 6.6-4 9c-2.5-2.4-4-5.6-4-9s1.5-6.6 4-9z',
		plate: 'M4 13a8 8 0 0 1 16 0M3 13h18M7 18h10',
		users: 'M15 20v-1.5a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4V20M9 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7M21 20v-1.5a4 4 0 0 0-3-3.9M16 4.2a3.5 3.5 0 0 1 0 6.6',
		clock: 'M12 7v5l3 2M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18z',
		pulse: 'M3 12h4l2-5 3 10 2.5-5H21',
		shield: 'M12 3l7 3v6c0 4.2-2.9 7.4-7 9-4.1-1.6-7-4.8-7-9V6l7-3zM9 12l2 2 4-4',
		calendar: 'M4 6h16v14H4zM4 10h16M8 3v4M16 3v4M8 15h3',
		book: 'M5 4h13a1 1 0 0 1 1 1v15H6a2 2 0 0 1-2-2V5a1 1 0 0 1 1-1zM8 4v16',
		cap: 'M3 9l9-4 9 4-9 4-9-4zM7 11v5c0 1.7 2.2 3 5 3s5-1.3 5-3v-5',
		target: 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10z',
		bolt: 'M13 3L5 14h6l-1 7 8-11h-6l1-7z',
		box: 'M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3zM4 7.5l8 4.5 8-4.5M12 12v9',
		pin: 'M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11zM12 8a2 2 0 1 0 0 4 2 2 0 0 0 0-4z',
		check: 'M20 6L9 17l-5-5',
		spark: 'M12 3l2.1 5.1L20 10l-5.9 1.9L12 17l-2.1-5.1L4 10l5.9-1.9L12 3z'
	};

	var INDUSTRY_GLYPHS = {
		saas: ['flow', 'chart', 'layers'],
		real_estate: ['home', 'building', 'globe'],
		restaurant: ['plate', 'users', 'clock'],
		medical: ['pulse', 'shield', 'calendar'],
		education: ['book', 'cap', 'target']
	};

	/*
	 * Bundled industry photography (assets/img). Three frames per industry:
	 * [0] is the wide "who we are" panel, [1..2] fill the industry cards.
	 * All shipped inside the plugin, so no CDN, no tracking, no licensing.
	 */
	var INDUSTRY_MEDIA = {
		saas: ['saas-1', 'saas-2', 'saas-3', 'saas-4', 'saas-5'],
		real_estate: ['real_estate-1', 'real_estate-2', 'real_estate-3', 'real_estate-4', 'real_estate-5'],
		restaurant: ['restaurant-1', 'restaurant-2', 'restaurant-3', 'restaurant-4', 'restaurant-5'],
		medical: ['medical-1', 'medical-2', 'medical-3', 'medical-4', 'medical-5'],
		education: ['education-1', 'education-2', 'education-3', 'education-4', 'education-5'],
		// Every industry now carries its own five frames. A missing file still
		// falls back to the gradient artwork, so a half upload degrades quietly.
		construction: ['construction-1', 'construction-2', 'construction-3', 'construction-4', 'construction-5'],
		manufacturing: ['manufacturing-1', 'manufacturing-2', 'manufacturing-3', 'manufacturing-4', 'manufacturing-5'],
		ecommerce: ['ecommerce-1', 'ecommerce-2', 'ecommerce-3', 'ecommerce-4', 'ecommerce-5'],
		hospitality: ['hospitality-1', 'hospitality-2', 'hospitality-3', 'hospitality-4', 'hospitality-5'],
		fitness: ['fitness-1', 'fitness-2', 'fitness-3', 'fitness-4', 'fitness-5'],
		finance: ['finance-1', 'finance-2', 'finance-3', 'finance-4', 'finance-5']
	};

	/* Short, honest descriptions for the photos - used as alt text. */
	var INDUSTRY_ALT = {
		saas: 'Software team at work in a bright office',
		real_estate: 'Modern apartment interior and property handover',
		restaurant: 'Restaurant kitchen, dining room and plated dishes',
		medical: 'Clinic consultation and treatment room',
		construction: 'Site work and finished interiors',
		manufacturing: 'Production team and workshop floor',
		ecommerce: 'Packing, dispatch and doorstep delivery',
		hospitality: 'Lobby, rooms, dining and the terrace',
		fitness: 'Training floor, coaching and assessment',
		finance: 'Advisors and accountants at work',
		education: 'Teacher and students in a bright classroom'
	};

	/**
	 * Warm the browser cache for the chosen industry while the visitor is still
	 * typing, so the preview paints with pictures instead of placeholders.
	 * Five frames per industry, one request each, skipped once done.
	 */
	var warmed = {};

	function warmImages(industry) {
		if (!cfg.imgBase || !industry || warmed[industry]) {
			return;
		}
		warmed[industry] = true;
		var list = INDUSTRY_MEDIA[industry] || INDUSTRY_MEDIA.saas;
		window.setTimeout(function () {
			list.forEach(function (file) {
				var img = new window.Image();
				img.decoding = 'async';
				img.src = cfg.imgBase + file + '.jpg';
			});
		}, 40);
	}

	function photoName(industry, index) {
		var list = INDUSTRY_MEDIA[industry] || INDUSTRY_MEDIA.saas;
		return list[index % list.length];
	}

	/* A lazy photo that removes itself if the file is absent, so the gradient
	   artwork underneath stays as the fallback. */
	function photo(file, alt, className) {
		if (!file || !cfg.imgBase) {
			return null;
		}
		var img = document.createElement('img');
		img.className = className;
		img.src = cfg.imgBase + file + '.jpg';
		img.alt = alt || '';
		img.setAttribute('loading', 'lazy');
		img.setAttribute('decoding', 'async');
		img.width = 1200;
		img.height = 800;
		img.addEventListener('error', function () {
			var host = img.parentNode;
			if (host) {
				host.classList.remove('has-photo');
				host.removeChild(img);
			}
		});
		return img;
	}

	var COMMIT_GLYPHS = ['shield', 'globe', 'layers', 'bolt'];

	var SVG_NS = 'http://www.w3.org/2000/svg';

	function icon(name, cls) {
		var svg = document.createElementNS(SVG_NS, 'svg');
		svg.setAttribute('viewBox', '0 0 24 24');
		svg.setAttribute('aria-hidden', 'true');
		svg.setAttribute('focusable', 'false');
		svg.setAttribute('fill', 'none');
		svg.setAttribute('stroke', 'currentColor');
		svg.setAttribute('stroke-width', '1.6');
		svg.setAttribute('stroke-linecap', 'round');
		svg.setAttribute('stroke-linejoin', 'round');
		if (cls) {
			svg.setAttribute('class', cls);
		}
		var path = document.createElementNS(SVG_NS, 'path');
		path.setAttribute('d', ICON_PATHS[name] || ICON_PATHS.spark);
		svg.appendChild(path);
		return svg;
	}

	function profileOf(data) {
		var p = data.profile || {};
		return {
			city: typeof p.city === 'string' ? p.city.trim() : '',
			focus: typeof p.focus === 'string' ? p.focus.trim() : ''
		};
	}

	function withCity(text, city) {
		if (!city) {
			return text;
		}
		return text ? text + ' · ' + city : city;
	}

	function slugOf(value) {
		return String(value || 'yourcompany')
			.toLowerCase()
			.replace(/[^a-z0-9]+/g, '')
			.slice(0, 24) || 'yourcompany';
	}

	function renderSite(data) {
		var bp = data.blueprint || {};
		var layout = data.layout || { h: 1, t: 0 };
		var spec = layout.spec || {};
		var order = Math.max(0, Math.min(5, Number(layout.t) || 0));
		var hero = Math.max(1, Number(layout.h) || 1);

		el.canvas.textContent = '';
		el.canvas.className = 'b4u-demo-canvas';
		// a fresh canvas drops the width class, so re-apply the visitor's shape
		if (state.device === 'mobile') {
			el.canvas.classList.add('is-mobile');
		}

		var site = node('div', 'b4u-site');

		var style = data.style || {};
		if (style.palette) {
			site.setAttribute('data-palette', style.palette);
		}
		if (style.type) {
			site.setAttribute('data-type', style.type);
		}
		if (style.shape) {
			site.setAttribute('data-shape', style.shape);
		}
		if (style.nav) {
			site.setAttribute('data-nav', style.nav);
		}
		if (spec.density) {
			site.setAttribute('data-density', spec.density);
		}
		if (style.heading) {
			site.setAttribute('data-heading', style.heading);
		}

		var profile = profileOf(data);

		site.appendChild(buildNav(bp, data.company));
		site.appendChild(buildHero(bp, hero, profile, data.industry));
		site.appendChild(buildProcess(bp, spec.process));
		site.appendChild(buildAbout(bp, data.company, hero, profile, data.industry, spec.about));

		var inlineFaq = spec.proof === 'split';

		var sections = {
			commits: buildCommitments(bp, spec.commits),
			deliverables: buildDeliverables(bp, spec.deliverables),
			industries: buildIndustries(bp, data.industry, spec.cards),
			showcase: buildShowcase(bp, data.industry, spec.showcase),
			coverage: buildCoverage(bp, profile, spec.coverage),
			proof: buildProof(bp, spec.proof),
			pricing: buildPricing(bp, spec.pricing),
			faq: inlineFaq ? null : buildFaq(bp, spec.faq)
		};

		var orders = {
			0: ['commits', 'deliverables', 'showcase', 'industries', 'coverage', 'proof', 'pricing', 'faq'],
			1: ['deliverables', 'industries', 'coverage', 'commits', 'showcase', 'pricing', 'proof', 'faq'],
			2: ['industries', 'showcase', 'coverage', 'commits', 'deliverables', 'proof', 'faq', 'pricing'],
			3: ['coverage', 'proof', 'pricing', 'commits', 'showcase', 'industries', 'deliverables', 'faq'],
			4: ['deliverables', 'coverage', 'showcase', 'proof', 'industries', 'commits', 'faq', 'pricing'],
			5: ['pricing', 'faq', 'showcase', 'industries', 'deliverables', 'commits', 'coverage', 'proof']
		};

		var rhythms = {
			alternate: ['plain', 'band', 'inset'],
			reverse: ['plain', 'inset', 'band'],
			sparse: ['plain', 'band', 'plain', 'inset']
		};
		var rhythm = rhythms[spec.rhythm] || rhythms.alternate;

		var sequence = Array.isArray(spec.order) && spec.order.length ? spec.order : (orders[order] || orders[0]);
		sequence.forEach(function (key, index) {
			var section = sections[key];
			if (!section) {
				return;
			}
			// Three background treatments in a rhythm the layout picks, so a page
			// never reads as one long column of identical blocks — and no two
			// demos share the same rhythm.
			var phase = rhythm[index % rhythm.length];
			if (phase === 'band') {
				section.classList.add('is-band');
			} else if (phase === 'inset') {
				section.classList.add('is-inset');
			}
			site.appendChild(section);
		});

		site.appendChild(buildClosing(bp, data, data.industry, spec.closing));
		site.appendChild(buildFooter(bp, data.company, profile, spec.footer));

		el.canvas.appendChild(site);
	}

	function buildNav(bp, company) {
		var nav = node('nav', 'b4u-site-nav');

		var logo = node('div', 'b4u-site-logo', company || 'Your Company');
		logo.appendChild(node('span', '', '.'));

		var links = node('div', 'b4u-site-nav-links');
		['Home', 'About', 'Solutions', 'Pricing', 'Contact'].forEach(function (label) {
			links.appendChild(node('span', '', label));
		});

		var cta = node('span', 'b4u-site-nav-cta', bp.cta || 'Get in touch');

		nav.appendChild(logo);
		nav.appendChild(links);
		nav.appendChild(cta);

		return nav;
	}

	function buildHero(bp, hero, profile, industryKey) {
		var section = node('section', 'b4u-site-hero');
		section.setAttribute('data-hero', String(hero));

		var inner = node('div', 'b4u-site-hero-inner');
		var copy = node('div', 'b4u-site-hero-copy');

		var kicker = node('div', 'b4u-site-kicker', withCity(bp.tagline || '', profile.city));
		var title = node('h1', '', bp.headline || '');
		var sub = node('p', 'b4u-site-sub', bp.subhead || '');

		var actions = node('div', 'b4u-site-actions');
		var primary = node('span', 'b4u-site-btn is-primary', (bp.cta || 'Get in touch') + ' →');
		var ghost = node('span', 'b4u-site-btn is-ghost', 'See the detail');
		actions.appendChild(primary);
		actions.appendChild(ghost);

		copy.appendChild(kicker);
		copy.appendChild(title);
		copy.appendChild(sub);

		if (profile.focus) {
			copy.appendChild(node('p', 'b4u-site-focus', profile.focus));
		}

		copy.appendChild(actions);

		/* — two compositions built for the "content left, photo right" brief:
		   the four facts leave the panel and sit under the copy (6) or above the
		   headline as chips (7), so the hero does not read the same twice. */
		if (hero === 6) {
			var facts = node('div', 'b4u-site-hero-facts');
			(bp.badges || []).forEach(function (badge) {
				var cell = node('div', 'b4u-site-fact');
				cell.appendChild(node('strong', '', badge.value || ''));
				cell.appendChild(node('span', '', badge.label || ''));
				facts.appendChild(cell);
			});
			copy.appendChild(facts);
		}

		if (hero === 7) {
			var chips = node('div', 'b4u-site-hero-chips');
			(bp.badges || []).forEach(function (badge) {
				chips.appendChild(node('span', 'b4u-site-hero-chip', (badge.value || '') + ' · ' + (badge.label || '')));
			});
			copy.insertBefore(chips, copy.firstChild);
		}

		/* the visitor's industry photo, with the four facts laid over it */
		var media = node('div', 'b4u-site-hero-media');
		var shot = photo(photoName(industryKey, 0), INDUSTRY_ALT[industryKey] || 'Our team at work', 'b4u-site-hero-img');
		if (shot) {
			shot.setAttribute('loading', 'eager');
			shot.setAttribute('fetchpriority', 'high');
		}
		if (shot) {
			media.classList.add('has-photo');
			media.appendChild(shot);
		}
		if (hero !== 6 && hero !== 7) {
			media.appendChild(buildPanel(bp));
		} else {
			media.classList.add('is-bare');
		}

		inner.appendChild(copy);
		inner.appendChild(media);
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

	/* 03 — how the work actually runs, four numbered steps */
	function buildProcess(bp, mode) {
		var section = node('section', 'b4u-site-section');
		section.appendChild(
			buildHead('How it works', 'Four steps, no guesswork', 'What happens after you get in touch, in the order it happens.')
		);

		var processMode = mode === 'grid' ? ' is-grid' : (mode === 'timeline' ? ' is-timeline' : '');
		var grid = node('div', 'b4u-site-process' + processMode);
		var steps = document.createDocumentFragment();
		(bp.process || []).forEach(function (step, index) {
			var card = node('article', 'b4u-site-step');
			card.appendChild(node('span', 'b4u-site-step-num', ('0' + (index + 1)).slice(-2)));
			card.appendChild(node('h3', '', step.title || ''));
			card.appendChild(node('p', '', step.desc || ''));
			steps.appendChild(card);
		});
		grid.appendChild(steps);

		section.appendChild(grid);
		return section;
	}

	/* 04 — who we are: media panel + copy + the three promises */
	function buildAbout(bp, company, hero, profile, industryKey, mode) {
		var about = bp.about || {};
		var section = node('section', 'b4u-site-section');

		var aboutMode = mode === 'media-left' ? ' is-reverse' : (mode === 'stacked' ? ' is-stacked' : '');
		var split = node('div', 'b4u-site-about' + aboutMode);

		var media = node('div', 'b4u-site-media');
		media.appendChild(node('span', 'b4u-site-media-tag', about.tag || 'Who we are'));
		media.appendChild(icon('box', 'b4u-site-media-icon'));
		var cover = photo(photoName(industryKey, 1), INDUSTRY_ALT[industryKey] || about.tag || 'Our team at work', 'b4u-site-media-img');
		if (cover) {
			media.classList.add('has-photo');
			media.appendChild(cover);
		}

		var mediaCard = node('div', 'b4u-site-media-card');
		var left = node('div');
		left.appendChild(node('strong', '', (company || 'Your company')));
		left.appendChild(node('span', '', 'Sample preview layout'));
		var right = node('div', 'b4u-site-media-pip');
		right.appendChild(icon('check'));
		mediaCard.appendChild(left);
		mediaCard.appendChild(right);
		media.appendChild(mediaCard);

		var copy = node('div', 'b4u-site-about-copy');
		copy.appendChild(node('span', 'b4u-site-eyebrow', about.tag || 'Who we are'));
		copy.appendChild(node('h2', '', about.title || 'Built around how you already work'));
		var body = about.body || '';
		if (profile.city) {
			body = body ? body + ' Based in ' + profile.city + ', working with clients across the region.' : 'Based in ' + profile.city + '.';
		}
		copy.appendChild(node('p', '', body));

		var points = node('ul', 'b4u-site-points');
		(about.points || []).forEach(function (line) {
			points.appendChild(node('li', '', line));
		});

		var features = [];
		features.forEach(function (item) {
			points.appendChild(node('li', '', item.title || ''));
		});

		copy.appendChild(points);

		if (hero === 2) {
			split.appendChild(copy);
			split.appendChild(media);
		} else {
			split.appendChild(media);
			split.appendChild(copy);
		}

		section.appendChild(split);
		return section;
	}

	/* 04b — the industry's own photography, as a gallery band */
	function buildShowcase(bp, industryKey, mode) {
		var section = node('section', 'b4u-site-section b4u-site-showcase is-' + (mode || 'gallery'));
		section.appendChild(
			buildHead('In the field', 'Work that looks like this', 'A look at the places and people these projects are built around.')
		);

		var grid = node('div', 'b4u-site-shots');
		// Frames 2, 3 and 4: the hero uses 0 and the about panel 1, so no
		// picture appears twice on the page.
		[2, 3, 4].forEach(function (slot, index) {
			var card = node('figure', 'b4u-site-shot');
			var frame = node('div', 'b4u-site-shot-media');
			var shot = photo(photoName(industryKey, slot), INDUSTRY_ALT[industryKey] || 'Work in the field', 'b4u-site-shot-img');
			if (shot) {
				frame.appendChild(shot);
				frame.classList.add('has-photo');
			}
			card.appendChild(frame);
			card.setAttribute('data-shot', String(index + 1));
			grid.appendChild(card);
		});

		section.appendChild(grid);
		return section;
	}

	/* 05 — four commitments, icon cards */
	function buildCommitments(bp, mode) {
		var section = node('section', 'b4u-site-section');
		section.appendChild(
			buildHead('Why buyers work with us', 'Four commitments behind every order', 'What clients rely on when they hand over a requirement.')
		);

		var grid = node('div', 'b4u-site-commits' + (mode === 'rows' ? ' is-rows' : (mode === 'list' ? ' is-list' : '')));
		(bp.bento || []).forEach(function (item, index) {
			var card = node('article', 'b4u-site-commit');
			var badge = node('span', 'b4u-site-commit-icon');
			badge.appendChild(icon(COMMIT_GLYPHS[index % COMMIT_GLYPHS.length]));
			card.appendChild(badge);
			card.appendChild(node('h3', '', item.title || ''));
			card.appendChild(node('p', '', item.desc || ''));
			grid.appendChild(card);
		});

		section.appendChild(grid);
		return section;
	}
	function buildDeliverables(bp, mode) {
		var section = node('section', 'b4u-site-section');
		var items = (bp.features || []).slice(0, 4).map(function (item) {
			return item.title || '';
		}).concat(((bp.about && bp.about.points) || []).slice(0, 4));

		if (mode === 'chips') {
			var layout = node('div', 'b4u-site-deliverables is-chips');
			var copy = node('div', 'b4u-site-deliverables-copy');
			copy.appendChild(node('span', 'b4u-site-eyebrow', 'What you get'));
			copy.appendChild(node('h2', '', 'Included, written down'));
			copy.appendChild(node('p', '', 'The parts of the engagement agreed before the invoice, not after.'));
			layout.appendChild(copy);

			var chips = node('div', 'b4u-site-deliverables-chips');
			items.forEach(function (line) {
				if (!line) {
					return;
				}
				var chip = node('span', 'b4u-site-check is-chip');
				chip.appendChild(icon('check'));
				chip.appendChild(node('span', '', line));
				chips.appendChild(chip);
			});
			layout.appendChild(chips);
			section.appendChild(layout);
			return section;
		}

		section.appendChild(buildHead('What you get', 'Included, written down', 'The parts of the engagement agreed before the invoice, not after.'));
		var list = node('div', 'b4u-site-deliverables is-checklist');
		items.forEach(function (line) {
			if (!line) {
				return;
			}
			var row = node('div', 'b4u-site-check');
			row.appendChild(icon('check'));
			row.appendChild(node('span', '', line));
			list.appendChild(row);
		});
		section.appendChild(list);
		return section;
	}

	function buildIndustries(bp, industryKey, mode) {
		var section = node('section', 'b4u-site-section');
		section.appendChild(
			buildHead('Who we serve', 'Built for these teams', 'Different buyers, the same discipline: understand the requirement, then deliver.')
		);

		var glyphs = INDUSTRY_GLYPHS[industryKey] || INDUSTRY_GLYPHS.saas;
		var cardsMode = mode === 'asymmetric' ? ' is-asymmetric' : (mode === 'rows' ? ' is-rows' : (mode === 'mosaic' ? ' is-mosaic' : ''));
		var grid = node('div', 'b4u-site-cards' + cardsMode);

		(bp.industries || []).forEach(function (item, index) {
			var card = node('article', 'b4u-site-card');

			// No photograph here on purpose: the gallery further down owns the
			// pictures, so the two sections never show the same frame twice.
			var media = node('div', 'b4u-site-card-media');
			var mark = node('span', 'b4u-site-card-icon');
			mark.appendChild(icon(glyphs[index % glyphs.length]));
			media.appendChild(mark);
			media.appendChild(node('span', 'b4u-site-chip', item.tag || ''));
			media.appendChild(node('span', 'b4u-site-card-index', '0' + (index + 1)));

			var body = node('div', 'b4u-site-card-body');
			body.appendChild(node('h3', '', item.title || ''));
			body.appendChild(node('p', '', item.desc || ''));
			body.appendChild(node('span', 'b4u-site-card-link', 'Explore →'));

			card.appendChild(media);
			card.appendChild(body);
			grid.appendChild(card);
		});

		section.appendChild(grid);
		return section;
	}

	function buildCoverage(bp, profile, mode) {
		var section = node('section', 'b4u-site-section');
		var city = profile.city || '';
		var sectors = (bp.industries || []).slice(0, 3).map(function (item) {
			return item.title || '';
		}).filter(Boolean);

		if (mode === 'strip') {
			section.classList.add('is-strip');
			section.appendChild(proof);
			var author = node('div', 'b4u-site-proof-strip');
			author.appendChild(node('div', 'b4u-site-author', (bp.proof && bp.proof.author) || ''));
			author.appendChild(node('div', 'b4u-site-role', (bp.proof && bp.proof.role) || ''));
			section.appendChild(author);
			return section;
		}

		if (mode === 'split') {
			var split = node('div', 'b4u-site-coverage is-split');
			var copy = node('div', 'b4u-site-coverage-copy');
			copy.appendChild(node('span', 'b4u-site-eyebrow', 'Where we work'));
			copy.appendChild(node('h2', '', city ? 'Working out of ' + city : 'Where we work'));
			copy.appendChild(node('p', '', city
				? 'One team in ' + city + ', handling site visits, delivery and support without passing you between departments.'
				: 'One team handling site visits, delivery and support without passing you between departments.'));
			split.appendChild(copy);

			var rows = node('div', 'b4u-site-coverage-rows');
			var list = city ? [city + ' and nearby'] : ['Local'];
			sectors.forEach(function (title) {
				list.push(title);
			});
			list.forEach(function (line) {
				var row = node('div', 'b4u-site-coverage-row');
				row.appendChild(node('i', 'b4u-site-coverage-pin'));
				row.appendChild(node('span', '', line));
				rows.appendChild(row);
			});
			split.appendChild(rows);
			section.appendChild(split);
			return section;
		}

		var band = node('div', 'b4u-site-coverage is-band');
		band.appendChild(node('span', 'b4u-site-eyebrow', 'Where we work'));
		band.appendChild(node('h2', '', city ? 'Serving ' + city + ' and nearby' : 'Local, not remote'));
		band.appendChild(node('p', '', 'Site visits, delivery and support from the same team that quoted you.'));
		var chips = node('div', 'b4u-site-coverage-chips');
		(city ? [city] : []).concat(sectors).forEach(function (line) {
			chips.appendChild(node('span', 'b4u-site-coverage-chip', line));
		});
		band.appendChild(chips);
		section.appendChild(band);
		return section;
	}

	function buildProof(bp, mode) {
		var section = node('section', 'b4u-site-section');

		var proof = node('div', 'b4u-site-proof');
		proof.appendChild(node('span', 'b4u-site-eyebrow', 'Client words'));
		proof.appendChild(node('div', 'b4u-site-stars', '★★★★★'));
		proof.appendChild(node('p', 'b4u-site-quote', '“' + ((bp.proof && bp.proof.quote) || '') + '”'));
		proof.appendChild(node('div', 'b4u-site-author', (bp.proof && bp.proof.author) || ''));
		proof.appendChild(node('div', 'b4u-site-role', (bp.proof && bp.proof.role) || ''));

		if (mode === 'split') {
			// quote beside the questions instead of two stacked sections
			var wrap = node('div', 'b4u-site-proof-split');
			var aside = node('div', 'b4u-site-proof-col');
			aside.appendChild(proof);
			wrap.appendChild(aside);
			var faqs = node('div', 'b4u-site-proof-col');
			faqs.appendChild(node('h2', 'b4u-site-proof-heading', 'Before you ask'));
			faqs.appendChild(buildFaqList(bp));
			wrap.appendChild(faqs);
			section.appendChild(wrap);
			return section;
		}

		section.appendChild(proof);
		return section;
	}

	function buildFaqList(bp) {
		var list = node('div', 'b4u-site-faq');
		(bp.faqs || []).forEach(function (item, index) {
			var wrap = node('div', 'b4u-site-faq-item' + (index === 0 ? ' is-open' : ''));

			var button = node('button', 'b4u-site-faq-q');
			button.type = 'button';
			var label = node('span', '', item.q || '');
			var mark = document.createElement('i');
			button.appendChild(label);
			button.appendChild(mark);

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

		return list;
	}

	function buildFaq(bp, mode) {
		var section = node('section', 'b4u-site-section');
		section.appendChild(buildHead('Questions', 'Before you ask', ''));
		var list = buildFaqList(bp);
		if (mode === 'grid') {
			section.classList.add('is-faq-grid');
		}
		section.appendChild(list);
		return section;
	}

	function buildPricing(bp, mode) {
		var section = node('section', 'b4u-site-section');
		section.appendChild(
			buildHead('Sample pricing', 'Packages, written down', 'Placeholder amounts — the demo shows structure, not final rates.')
		);

		if (mode === 'table') {
			var table = node('div', 'b4u-site-pricing is-table');
			(bp.pricing || []).forEach(function (plan) {
				var row = node('div', 'b4u-site-plan-row' + (plan.popular ? ' is-popular' : ''));
				var name = node('div', 'b4u-site-plan-row-name');
				name.appendChild(node('strong', '', plan.name || ''));
				name.appendChild(node('span', '', (plan.features || []).join(' · ')));
				row.appendChild(name);
				row.appendChild(node('div', 'b4u-site-plan-row-price', (plan.price || '') + ' ' + (plan.period || '')));
				row.appendChild(node('span', 'b4u-site-btn is-ghost', 'Choose'));
				table.appendChild(row);
			});
			section.appendChild(table);
			return section;
		}

		var grid = node('div', 'b4u-site-pricing' + (mode === 'spotlight' ? ' is-spotlight' : ''));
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

	function buildClosing(bp, data, industryKey, mode) {
		var section = node('section', 'b4u-site-closing');
		var inner = node('div', 'b4u-site-closing-inner');

		var copy = node('div', 'b4u-site-closing-copy');
		copy.appendChild(node('span', 'b4u-site-eyebrow', 'Next step'));
		copy.appendChild(node('h2', '', 'Ready to talk about ' + (data.company || 'your business') + '?'));
		copy.appendChild(node('p', '', 'Tell us what you need and we will come back with a written scope, timeline and price.'));
		var actions = node('div', 'b4u-site-actions');
		actions.appendChild(node('span', 'b4u-site-btn is-primary', (bp.cta || 'Get in touch') + ' →'));
		actions.appendChild(node('span', 'b4u-site-btn is-ghost', 'Call the team'));
		copy.appendChild(actions);
		inner.appendChild(copy);

		if (mode === 'split') {
			section.classList.add('is-split');
			// The closing panel is deliberately art, not a photograph: every
			// frame on the page is already spoken for.
			var media = node('div', 'b4u-site-closing-media');
			media.appendChild(node('span', 'b4u-site-closing-mark', '↗'));
			inner.appendChild(media);
		}

		section.appendChild(inner);
		return section;
	}

	function buildFooter(bp, company, profile, mode) {
		var name = company || 'Your Company';
		var slug = slugOf(company);
		var footer = node('footer', 'b4u-site-footer' + (mode === 'centered' ? ' is-centered' : (mode === 'compact' ? ' is-compact' : '')));

		var grid = node('div', 'b4u-site-footer-grid');

		var brand = node('div', 'b4u-site-footer-brand');
		var logo = node('div', 'b4u-site-logo', name);
		logo.appendChild(node('span', '', '.'));
		brand.appendChild(logo);
		brand.appendChild(node('p', 'b4u-site-footer-blurb', bp.tagline || ''));

		var contact = node('ul', 'b4u-site-contact');
		var rows = [
			['mail', 'hello@' + slug + '.in'],
			['call', '+91 •••• •••••'],
			['wa', 'WhatsApp ••• ••• ••••']
		];
		if (profile.city) {
			rows.unshift(['pin', profile.city]);
		}
		rows.forEach(function (row) {
			var li = node('li');
			li.appendChild(node('i', 'b4u-site-contact-dot'));
			li.appendChild(node('span', '', row[1]));
			contact.appendChild(li);
		});
		brand.appendChild(contact);

		var cols = [
			['Company', ['Home', 'About us', 'Products', 'Contact us']],
			['Important links', ['Support', 'FAQs', 'Privacy policy', 'Terms & conditions']]
		];
		cols.forEach(function (col) {
			var wrap = node('div', 'b4u-site-footer-col');
			wrap.appendChild(node('h4', '', col[0]));
			var list = node('ul');
			col[1].forEach(function (label) {
				list.appendChild(node('li', '', label));
			});
			wrap.appendChild(list);
			grid.appendChild(wrap);
		});

		var card = node('div', 'b4u-site-footer-card');
		card.appendChild(node('span', 'b4u-site-eyebrow', 'Get a quote'));
		card.appendChild(node('p', '', 'Share your requirement and we reply within one working day.'));
		card.appendChild(node('span', 'b4u-site-btn is-primary', bp.cta || 'Request a quote'));

		grid.insertBefore(brand, grid.firstChild);
		grid.appendChild(card);

		var bottom = node('div', 'b4u-site-footer-bottom');
		bottom.appendChild(node('span', '', '© ' + new Date().getFullYear() + ' ' + name + '. All rights reserved.'));
		bottom.appendChild(node('span', '', 'Sample preview · built by Build4U'));

		footer.appendChild(grid);
		footer.appendChild(bottom);

		return footer;
	}

	/* ------------------------------------------------------ select template */

	function siteMarkup() {
		var site = el.canvas.querySelector('.b4u-site') || el.canvas.firstElementChild;
		return site ? site.outerHTML : '';
	}

	function showThanks(title, note) {
		if (!el.thanks) {
			return;
		}
		el.thanksTitle.textContent = title;
		el.thanksNote.textContent = note;
		el.thanks.hidden = false;
		if (el.thanksClose) {
			el.thanksClose.focus();
		}
	}

	function hideThanks() {
		if (el.thanks) {
			el.thanks.hidden = true;
		}
		if (el.select) {
			el.select.focus();
		}
	}

	/**
	 * Leave the demo entirely and hand the visitor back to the page they came
	 * from: close the thanks card, close the preview, restore the scroll and
	 * put focus back on the floating button.
	 */
	function backToSite() {
		if (el.thanks) {
			el.thanks.hidden = true;
		}
		state.lockCount = 0;
		document.body.style.overflow = '';

		if (el.preview) {
			el.preview.hidden = true;
		}
		if (el.scrim) {
			el.scrim.hidden = true;
		}
		if (el.dialog) {
			el.dialog.hidden = true;
		}
		state.current = null;
		state.selected = false;

		// A hash left behind by an older build would keep the page anchored.
		if (window.location.hash === '#b4u-demo-preview') {
			window.history.replaceState(null, '', window.location.pathname + window.location.search);
		}

		if (el.fab) {
			el.fab.focus();
		}
	}

	function sendSelection(payload) {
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
			if (!cfg.selectUrl) {
				throw new Error('no-rest');
			}
			return fetch(cfg.selectUrl, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify(payload)
			}).then(parse);
		};

		var viaAjax = function () {
			if (!cfg.ajaxUrl) {
				throw new Error('no-ajax');
			}
			var body = new window.FormData();
			body.append('action', 'b4u_demo_select');
			body.append('payload', JSON.stringify(payload));
			return fetch(cfg.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: body
			}).then(parse);
		};

		return viaRest().catch(viaAjax);
	}

	function selectTemplate() {
		if (state.selecting || !state.current) {
			return;
		}

		var snapshot = siteMarkup();
		if (!snapshot) {
			showThanks('That page is still building.', 'Wait for the preview to finish, then press select again.');
			return;
		}

		var data = state.current;
		var label = el.select ? el.select.querySelector('span') : null;

		state.selecting = true;
		if (el.select) {
			el.select.disabled = true;
		}
		if (label) {
			label.textContent = 'Saving…';
		}

		sendSelection({
			lead_id: data.id || 0,
			name: data.name || '',
			email: data.email || '',
			company: data.company || '',
			city: data.profile && data.profile.city ? data.profile.city : '',
			industry: data.industry || '',
			layout_hash: data.layout && data.layout.hash ? data.layout.hash : '',
			template_id: data.layout ? (data.layout.id || data.layout.layout_id || '') : '',
			snapshot: snapshot
		}).then(function (res) {
			state.selecting = false;
			if (el.select) {
				el.select.disabled = false;
			}
			if (!res || !res.ok) {
				if (label) {
					label.textContent = 'Select this template';
				}
				showThanks('We could not save that just now.', (res && res.message) || 'Please try once more in a moment.');
				return;
			}
			state.selected = true;
			if (el.select) {
				el.select.classList.add('is-done');
			}
			if (label) {
				label.textContent = 'Template selected';
			}
			showThanks(res.message || 'Great! Our team will get back to you soon.', 'We saved this exact page with your details.');
		}).catch(function () {
			state.selecting = false;
			if (el.select) {
				el.select.disabled = false;
			}
			if (label) {
				label.textContent = 'Select this template';
			}
			showThanks('We could not reach the server.', 'Check your connection and press select again.');
		});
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

	/* ------------------------------------------------------------- captcha */

	/**
	 * Render the v2 checkbox once Google's script has loaded.
	 *
	 * The script is enqueued with render=explicit&onload=b4uDemoCaptchaOnload,
	 * so this runs exactly when grecaptcha is ready — never before.
	 */
	function renderCaptcha() {
		if (!captcha || 'v2' !== captcha.version || !el.captcha || !window.grecaptcha) {
			return;
		}
		if (null !== el.captchaWidgetId && undefined !== el.captchaWidgetId) {
			return;
		}
		try {
			el.captchaWidgetId = window.grecaptcha.render(el.captcha, {
				sitekey: captcha.siteKey,
				theme: 'light'
			});
		} catch (e) {
			el.captchaWidgetId = null;
		}
	}

	window.b4uDemoCaptchaOnload = renderCaptcha;

	/**
	 * One token for this submit, waiting for the async script when needed.
	 *
	 * @param {Function} done Receives the token, or '' when it could not be had.
	 */
	function captchaToken(done) {
		var tries = 0;

		(function wait() {
			var g = window.grecaptcha;

			if (!g || !g.execute) {
				if (tries++ < 40) {
					window.setTimeout(wait, 150);
					return;
				}
				done('');
				return;
			}

			if ('v2' === captcha.version) {
				renderCaptcha();
				var token = '';
				try {
					token = el.captchaWidgetId === null || undefined === el.captchaWidgetId
						? ''
						: (g.getResponse(el.captchaWidgetId) || '');
				} catch (e) {
					token = '';
				}
				if ('' === token && tries++ < 10) {
					window.setTimeout(wait, 300);
					return;
				}
				done(token);
				return;
			}

			try {
				g.ready(function () {
					g.execute(captcha.siteKey, { action: captcha.action }).then(function (value) {
						done(value || '');
					}).catch(function () {
						done('');
					});
				});
			} catch (e) {
				done('');
			}
		})();
	}

	/**
	 * Reset the v2 box so the next attempt gets a fresh token.
	 */
	function resetCaptcha() {
		if (!captcha || 'v2' !== captcha.version || !window.grecaptcha) {
			return;
		}
		if (null === el.captchaWidgetId || undefined === el.captchaWidgetId) {
			return;
		}
		try {
			window.grecaptcha.reset(el.captchaWidgetId);
		} catch (e) {}
	}

	function submit(event) {
		event.preventDefault();
		if (state.sending) {
			return;
		}

		var form = el.form;
		// Two name fields since 1.9.0. A page still carrying the single "name"
		// input keeps working: it is split on the last space.
		var first = form.elements.firstName ? form.elements.firstName.value.trim() : '';
		var last = form.elements.lastName ? form.elements.lastName.value.trim() : '';

		if ((!first && !last) && form.elements.name && form.elements.name.value.trim()) {
			var whole = form.elements.name.value.trim().split(/\s+/);
			last = whole.length > 1 ? whole.pop() : whole[0] || '';
			first = whole.join(' ');
		}

		var name = (first + ' ' + last).trim();
		var email = form.elements.email.value.trim();
		var company = form.elements.company.value.trim();
		var phone = form.elements.phone ? form.elements.phone.value.trim() : '';
		var hp = form.elements.b4u_hp ? form.elements.b4u_hp.value : '';

		el.error.hidden = true;
		clearInvalid();

		if (!first || !last) {
			showError('Please add your first and last name.');
			var missing = !first ? form.elements.firstName : form.elements.lastName;
			markInvalid(missing);
			if (missing) {
				missing.focus();
			}
			return;
		}

		if (company.length < 2 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
			showError('Please add a valid email and your company name.');
			markInvalid(form.elements.email);
			markInvalid(form.elements.company);
			var firstBad = !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) ? form.elements.email : form.elements.company;
			if (firstBad) {
				firstBad.focus();
			}
			return;
		}

		// The field is required, not policed: any number a visitor writes is
		// good enough. Country code, spaces, dashes — all accepted as typed.
		if ('' === phone) {
			showError('Please add your phone number.');
			markInvalid(form.elements.phone);
			if (form.elements.phone) {
				form.elements.phone.focus();
			}
			return;
		}

		var payload = {
			name: name,
			firstName: first,
			lastName: last,
			email: email,
			company: company,
			phone: phone,
			industry: state.industry,
			city: form.elements.city ? form.elements.city.value.trim() : '',
			focus: form.elements.focus ? form.elements.focus.value.trim() : '',
			b4u_hp: hp
		};

		if (!captcha || !captcha.required) {
			send(payload);
			return;
		}

		busy(true);
		captchaToken(function (token) {
			if (!token) {
				busy(false);
				showError('The security check is still loading. Please press the button again in a second.');
				return;
			}
			payload.captcha = token;
			send(payload);
		});
	}

	/**
	 * Freeze the form while a request is in flight.
	 *
	 * @param {boolean} on Busy or idle.
	 */
	function busy(on) {
		state.sending = !!on;
		var submitBtn = el.form.querySelector('.b4u-demo-submit');
		if (submitBtn) {
			submitBtn.disabled = !!on;
			submitBtn.querySelector('span').textContent = on ? 'Building…' : 'Build my demo';
		}
		el.formWrap.hidden = !!on;
		el.loading.hidden = !on;
	}

	/**
	 * Send the lead and open the preview.
	 *
	 * @param {Object} payload Form values, captcha token included.
	 */
	function send(payload) {
		busy(true);

		request(payload).then(function (res) {
			busy(false);

			if (!res || !res.ok) {
				resetCaptcha();
				showError((res && res.message) || 'Could not build the demo. Please try again.');
				return;
			}

			openPreview(res);
		}).catch(function () {
			busy(false);
			resetCaptcha();
			showError('Could not reach the server. Please try again in a moment.');
		});
	}

	/* -------------------------------------------------------------- wiring */

	function bind() {
		// Themes that smooth-scroll the page (Lenis and similar) listen for
		// wheel/touch at the window and cancel the native scroll. Keep our own
		// scroll container out of their hands so the preview always scrolls.
		['wheel', 'touchstart', 'touchmove'].forEach(function (type) {
			el.scroll.addEventListener(type, function (event) {
				event.stopPropagation();
			}, { capture: true, passive: true });
		});

		renderChips();

		// Delegated on purpose: a button the site owner drops anywhere in the
		// theme — <button data-b4u-demo-open> — opens the form too, not only
		// the ones this plugin prints.
		document.addEventListener('click', function (event) {
			var from = event.target;
			var trigger = from && from.closest ? from.closest('[data-b4u-demo-open]') : null;
			if (!trigger) {
				return;
			}
			event.preventDefault();
			openDialog(trigger);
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

		if (el.select) {
			el.select.addEventListener('click', selectTemplate);
		}

		if (el.thanksClose) {
			el.thanksClose.addEventListener('click', hideThanks);
		}

		if (el.thanksHome) {
			el.thanksHome.addEventListener('click', backToSite);
		}

		if (el.thanks) {
			// clicking the dimmed background dismisses the card, like the dialog
			el.thanks.addEventListener('click', function (event) {
				if (event.target === el.thanks) {
					hideThanks();
				}
			});
		}

		el.devices.forEach(function (button) {
			button.addEventListener('click', function () {
				setDevice(button.getAttribute('data-b4u-demo-device'));
			});
		});

		if (window.matchMedia) {
			var mq = window.matchMedia('(max-width: 768px)');
			var onFlip = function () {
				setDevice();
			};
			if (mq.addEventListener) {
				mq.addEventListener('change', onFlip);
			} else if (mq.addListener) {
				mq.addListener(onFlip);
			}
		}

		setDevice();
		revealLayoutCode();
		openFromLink();

		if (el.form) {
			el.form.addEventListener('submit', submit);
			el.form.addEventListener('input', function (event) {
				var from = event.target;
				var field = from && from.closest ? from.closest('.b4u-demo-field') : null;
				if (field && field.classList.contains('is-invalid')) {
					field.classList.remove('is-invalid');
					if (from.removeAttribute) {
						from.removeAttribute('aria-invalid');
					}
				}
			});
		}

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				if (el.thanks && !el.thanks.hidden) {
					hideThanks();
					return;
				}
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
	 * The preview opens in the visitor's own shape: a phone gets the phone
	 * column and no Desktop/Mobile switch, a desktop gets the wide canvas.
	 */
	function setDevice(force) {
		if (!el.canvas) {
			return;
		}
		var mode = force || (window.matchMedia && window.matchMedia('(max-width: 768px)').matches ? 'mobile' : 'desktop');
		el.devices.forEach(function (button) {
			button.classList.toggle('is-active', button.getAttribute('data-b4u-demo-device') === mode);
		});
		el.canvas.classList.toggle('is-mobile', mode === 'mobile');
		state.device = mode;
	}

	/**
	 * `Layout P8-T0-…` is a support tag, not customer copy. It only appears
	 * when the page is opened with ?b4u_debug=1.
	 */
	function revealLayoutCode() {
		if (!el.layoutTag) {
			return;
		}
		var debug = /[?&]b4u_debug=1(&|$)/.test(window.location.search) || /[?&]b4u_debug=1/.test(window.location.hash);
		el.layoutTag.hidden = !debug;
	}

	/**
	 * Open the form from any link on the site:
	 *   /any-page/?b4u_demo=1     or     /any-page/#demo
	 * so a button placed anywhere can point at the preview.
	 */
	function openFromLink() {
		var hash = (window.location.hash || '').replace('#', '').toLowerCase();
		var wants = /[?&]b4u_demo=(1|true|open)/.test(window.location.search) || hash === 'demo' || hash === 'b4u-demo' || hash === 'b4u_demo';
		if (!wants) {
			return;
		}
		window.setTimeout(function () {
			if (!el.dialog || !el.dialog.hidden || !el.preview.hidden) {
				return;
			}
			openDialog();
		}, 80);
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
