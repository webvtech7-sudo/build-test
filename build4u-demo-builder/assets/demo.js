/**
 * Build4U Demo Builder — front-end.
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

	var cfg = window.B4U_DB_CONFIG || {};
	var cap = cfg.captcha || {};
	var industries = Array.isArray(cfg.industries) ? cfg.industries : [];
	var submission = 0;

	/* -------------------------------------------------- visible failures */

	/**
	 * The shell prints a boot marker that only this file removes. If the
	 * script never runs — missing file, partial upload, a cache plugin that
	 * delayed it into nothing, a security rule — the marker turns visible and
	 * names the exact URL to open. "The button does nothing" becomes a lead we
	 * can follow instead of a silent page.
	 */
	function clearBootMarker() {
		var marker = document.querySelector('[data-b4udb-boot]');

		if (marker && marker.parentNode) {
			marker.parentNode.removeChild(marker);
		}
	}

	var fatalShown = false;

	/**
	 * One visible card for anything that stops the demo dead. An error that
	 * only reaches the console is how a bug survives a screenshot.
	 */
	function reportFatal(title, message, detail) {
		if (fatalShown) {
			return;
		}

		fatalShown = true;
		ping('fatal', title + ': ' + message);

		if (window.console && window.console.error) {
			window.console.error('[build4u] ' + title + ': ' + message + ' ' + (detail || ''));
		}

		try {
			var card = document.createElement('div');
			var head = document.createElement('strong');
			var body = document.createElement('span');
			var close = document.createElement('button');

			card.className = 'b4udb-report';
			card.setAttribute('role', 'alert');
			head.textContent = title;
			body.textContent = message + ' Build ' + (cfg.version || '?') + '.';
			close.type = 'button';
			close.className = 'b4udb-report-close';
			close.textContent = 'Dismiss';
			close.addEventListener('click', function () {
				card.parentNode.removeChild(card);
			});

			card.appendChild(head);
			card.appendChild(body);
			if (detail) {
				var extra = document.createElement('span');
				extra.className = 'b4udb-report-trail';
				extra.textContent = detail;
				card.appendChild(extra);
			}
			card.appendChild(close);
			document.body.appendChild(card);
		} catch (e) {}
	}

	/**
	 * Errors raised by this file, and rejected requests while a form is
	 * waiting. A theme's typo or another plugin's error must not be blamed on
	 * the demo, so the script path is checked before reporting.
	 */
	function watchFailures() {
		window.addEventListener('error', function (event) {
			var file = event && event.filename ? String(event.filename) : '';

			if (!event || !event.message || file.indexOf('demo.js') === -1) {
				return;
			}

			reportFatal(
				'Demo stopped',
				'An error inside the demo script interrupted it: ' + event.message + '.',
				file.replace(/^https?:\/\/[^/]+/, '').split('?')[0] + ':' + (event.lineno || 0)
			);
		});

		window.addEventListener('unhandledrejection', function (event) {
			var reason = event && event.reason;
			var message = reason && (reason.message || reason);

			// Only while a submitted form is waiting for an answer.
			if (!readTrace().length) {
				return;
			}

			reportFatal(
				'Demo request failed',
				'The browser could not finish the request: ' + (message || 'unknown error') + '.',
				''
			);
		});
	}

	/* ------------------------------------------------------- diagnostics */

	var TRACE_KEY = 'b4u_db_trace';

	/**
	 * Leave a breadcrumb for every step of a submission.
	 *
	 * A page that reloads in the middle of a submit leaves no error message
	 * behind — the visitor just sees the site again. The trail survives the
	 * reload in sessionStorage, so the next page load can say exactly how far
	 * the request got instead of guessing.
	 */
	function trace(step) {
		try {
			var list = readTrace();
			list.push({ s: String(step), t: Date.now() });
			if (list.length > 24) {
				list = list.slice(-24);
			}
			window.sessionStorage.setItem(TRACE_KEY, JSON.stringify(list));
		} catch (e) {
			// Private mode or a blocked storage API: carry on silently.
		}

		if (window.console && window.console.info) {
			window.console.info('[build4u] ' + step);
		}
	}

	/**
	 * Leave a breadcrumb on the server: "the script started", "a form was
	 * submitted", "the request failed", "the demo was drawn". wp-admin then
	 * shows the last one with a timestamp, so a failure that never reaches a
	 * screenshot still has a name and a place.
	 */
	function ping(event, message) {
		try {
			if ( 'boot' === event) {
				// once per tab is enough to prove the file runs
				if ( window.sessionStorage.getItem('b4u_db_pinged') ) {
					return;
				}
				window.sessionStorage.setItem('b4u_db_pinged', '1');
			}

			if ( ! cfg.ajaxUrl ) {
				return;
			}

			var data = new window.FormData();
			data.append('action', 'b4u_db_ping');
			data.append('ev', event);
			data.append('msg', message || '');
			data.append('url', String(window.location.href).slice(0, 300));

			if ( window.navigator && typeof window.navigator.sendBeacon === 'function' ) {
				window.navigator.sendBeacon(cfg.ajaxUrl, data);
				return;
			}

			// An image request cannot fail loudly, cannot be blocked by CORS
			// and never interferes with the real submission.
			var probe = new window.Image();
			probe.src = cfg.ajaxUrl +
				(cfg.ajaxUrl.indexOf('?') === -1 ? '?' : '&') +
				'action=b4u_db_ping' +
				'&ev=' + encodeURIComponent(event) +
				'&msg=' + encodeURIComponent(String(message || '').slice(0, 200)) +
				'&url=' + encodeURIComponent(String(window.location.href).slice(0, 300));
		} catch (e) {}
	}

	function readTrace() {
		try {
			var raw = window.sessionStorage.getItem(TRACE_KEY);
			var list = raw ? JSON.parse(raw) : [];
			return Array.isArray(list) ? list : [];
		} catch (e) {
			return [];
		}
	}

	function clearTrace() {
		try {
			window.sessionStorage.removeItem(TRACE_KEY);
		} catch (e) {}
	}

	/**
	 * Report a submission that was cut off by a page load.
	 *
	 * Shows a small card at the top of the page: the last step reached, the
	 * plugin build and the trail itself. It is the only way to make a reload
	 * visible, and it is what makes this fixable without a browser console.
	 */
	function reportInterrupted() {
		var list = readTrace();

		if (!list.length) {
			return;
		}

		var last = list[list.length - 1] || {};
		var age = Date.now() - (Number(last.t) || 0);

		clearTrace();

		// Older than five minutes, or the demo did open: nothing to report.
		if (age > 5 * 60 * 1000 || 0 === String(last.s || '').indexOf('overlay')) {
			return;
		}

		var steps = list.map(function (item) {
			return item.s;
		}).join(' → ');

		var card = document.createElement('div');
		card.className = 'b4udb-report';
		card.setAttribute('role', 'alert');
		card.innerHTML =
			'<strong>Demo request interrupted</strong>' +
			'<span>The page reloaded before the demo could open. Build ' + (cfg.version || '?') + ', last step: <code>' + (last.s || '?') + '</code>.</span>' +
			'<span class="b4udb-report-trail">' + steps + '</span>' +
			'<span>Please screenshot this card and send it to us.</span>';

		var close = document.createElement('button');
		close.type = 'button';
		close.className = 'b4udb-report-close';
		close.textContent = 'Dismiss';
		close.addEventListener('click', function () {
			card.parentNode.removeChild(card);
		});
		card.appendChild(close);

		document.body.appendChild(card);

		if (window.console && window.console.warn) {
			window.console.warn('[build4u] submission interrupted at step: ' + (last.s || '?') + ' | ' + steps);
		}
	}

	/**
	 * Locate the footer shell. It may be printed after this script.
	 */
	function resolve() {
		root = document.querySelector('.b4udb');
		if (!root) {
			return false;
		}

		// A theme that wraps the page in a transformed container (Lenis, a
		// parallax shell, an off-canvas menu) makes position:fixed behave like
		// position:absolute inside that wrapper — the preview then opens at the
		// top of the document instead of on the screen, which is exactly the
		// "nothing happens" a phone at scroll position 900 sees. Move the whole
		// shell to <body> once, before anything is measured.
		if (root.parentNode && root.parentNode !== document.body) {
			document.body.appendChild(root);
		}

		el = {
		fab: root.querySelector('.b4udb-fab'),
		scrim: root.querySelector('[data-b4udb-scrim]'),
		dialog: root.querySelector('#b4udb-dialog'),
		formWrap: root.querySelector('[data-b4udb-form-wrap]'),
		loading: root.querySelector('[data-b4udb-loading]'),
		close: root.querySelector('[data-b4udb-close]'),
		form: root.querySelector('[data-b4udb-form]'),
		error: root.querySelector('[data-b4udb-error]'),
		chips: root.querySelector('[data-b4udb-industries]'),
		preview: root.querySelector('#b4udb-preview'),
		scroll: root.querySelector('[data-b4udb-scroll]'),
		canvas: root.querySelector('[data-b4udb-canvas]'),
		layout: root.querySelector('[data-b4udb-layout]'),
		styleTag: root.querySelector('[data-b4udb-style]'),
		company: root.querySelector('[data-b4udb-company]'),
		exit: root.querySelector('[data-b4udb-exit]'),
		select: root.querySelector('[data-b4udb-select]'),
		build: root.querySelector('[data-b4udb-build]'),
		thanks: root.querySelector('[data-b4udb-thanks]'),
		thanksTitle: root.querySelector('[data-b4udb-thanks-title]'),
		thanksNote: root.querySelector('[data-b4udb-thanks-note]'),
		thanksClose: root.querySelector('[data-b4udb-thanks-close]'),
		devices: Array.prototype.slice.call(root.querySelectorAll('[data-b4udb-device]'))
		};

		return true;
	}

	var state = {
		busy: false,
		industry: industries.length ? industries[0].key : 'saas',
		sending: false,
		selecting: false,
		selected: false,
		current: null,
		lastFocus: null,
		lockCount: 0,
		captchaWidget: null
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
			var chip = node('button', 'b4udb-chip', item.label);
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

		mountCaptcha();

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
		resetCaptcha();
		el.error.hidden = true;
		el.error.textContent = '';
		el.formWrap.hidden = false;
		el.loading.hidden = true;
		var submit = el.form.querySelector('.b4udb-submit');
		if (submit) {
			submit.disabled = false;
			submit.querySelector('span').textContent = 'Build my demo';
		}
		state.sending = false;
	}

	/* ------------------------------------------------------------- preview */

	/**
	 * Last line of defence for the overlay.
	 *
	 * A transformed ancestor (Lenis, a parallax shell, an off-canvas menu) or
	 * an iOS keyboard that is still closing can make a `position: fixed`
	 * element land somewhere other than the viewport — the preview is open but
	 * the visitor sees the page behind it. Measure once, and if the overlay is
	 * not where it belongs, correct the offset in pixels.
	 */
	function pinPreview() {
		if (!el.preview || el.preview.hidden) {
			return false;
		}

		el.preview.style.top = '';
		el.preview.style.left = '';
		el.preview.style.height = '';

		var rect = el.preview.getBoundingClientRect ? el.preview.getBoundingClientRect() : null;
		var vh = window.innerHeight || document.documentElement.clientHeight || 0;

		if (!rect || !vh) {
			return false;
		}

		var corrected = false;

		if (Math.abs(rect.top) > 2) {
			el.preview.style.top = (-rect.top) + 'px';
			corrected = true;
		}
		if (Math.abs(rect.left) > 2) {
			el.preview.style.left = (-rect.left) + 'px';
			corrected = true;
		}
		if (rect.height < vh - 4) {
			el.preview.style.height = vh + 'px';
			corrected = true;
		}

		return corrected;
	}

	/**
	 * Put the visitor back on the form they can still use.
	 *
	 * Every failure path ends here: the overlay is closed, the dialog is shown
	 * again and the loading panel goes away. Without it a thrown error after
	 * `dialog.hidden = true` left a transparent, empty layer over the page —
	 * which looks exactly like "the demo never opened, the site is just there".
	 */
	function restoreForm() {
		if (el.preview) {
			el.preview.hidden = true;
		}
		if (el.loading) {
			el.loading.hidden = true;
		}
		if (el.formWrap) {
			el.formWrap.hidden = false;
		}
		if (el.dialog) {
			el.dialog.hidden = false;
		}
		state.sending = false;
		state.busy = false;
		var button = el.form ? el.form.querySelector('.b4udb-submit') : null;
		if (button) {
			button.disabled = false;
			if (button.querySelector('span')) {
				button.querySelector('span').textContent = 'Build my demo';
			}
		}
		if (el.scrim) {
			el.scrim.hidden = false;
		}
		if (el.error) {
			el.error.hidden = false;
		}
	}

	/**
	 * Inline geometry that the stylesheet would normally provide.
	 *
	 * A stale cached stylesheet, a theme that outranks our z-index or a
	 * stylesheet that failed to load used to mean "preview open, nothing on
	 * screen". These pixel values are the CSS rules, applied directly, so the
	 * overlay is on top of the page even when our stylesheet is not.
	 */
	function showOverlay() {
		var box = {
			position: 'fixed',
			top: '0px',
			right: '0px',
			bottom: '0px',
			left: '0px',
			width: '100%',
			height: '100%',
			maxHeight: 'none',
			display: 'flex',
			flexDirection: 'column',
			overflow: 'auto',
			margin: '0',
			padding: '0',
			zIndex: '2147483000',
			background: '#0b1017'
		};

		Object.keys(box).forEach(function (key) {
			el.preview.style[key] = box[key];
		});
	}

	function clearOverlay() {
		if (!el.preview) {
			return;
		}
		[
			'position', 'top', 'right', 'bottom', 'left', 'width', 'height',
			'maxHeight', 'display', 'flexDirection', 'overflow', 'margin',
			'padding', 'zIndex', 'background'
		].forEach(function (key) {
			el.preview.style[key] = '';
		});
	}

	/**
	 * Put the overlay in the top layer.
	 *
	 * A `popover` (or a modal `dialog`) is rendered above every stacking
	 * context, so no theme can hide the preview behind a sticky header, a
	 * transformed wrapper or a bigger z-index. Support is optional: without it
	 * the inline geometry from `showOverlay()` still covers the viewport.
	 */
	var inTopLayer = false;

	function topLayer(open) {
		if (!el.preview) {
			return false;
		}

		try {
			if (open) {
				if (typeof el.preview.showPopover !== 'function') {
					return false;
				}
				if (!inTopLayer) {
					el.preview.showPopover();
					inTopLayer = true;
				}
				return true;
			}

			if (inTopLayer && typeof el.preview.hidePopover === 'function') {
				el.preview.hidePopover();
				inTopLayer = false;
			}
		} catch (e) {
			inTopLayer = false;
			if (window.console && window.console.error) {
				window.console.error('[build4u] top layer unavailable', e);
			}
		}

		return false;
	}

	/**
	 * Is the preview actually the thing on the screen?
	 *
	 * "Rendered" only means the canvas has children. A preview can be drawn
	 * and still be invisible — zero height, off-viewport, or covered by a
	 * theme header. These numbers are what tell the two apart, and they are
	 * sent to wp-admin with every demo.
	 */
	function measurePreview() {
		var rect = el.preview && el.preview.getBoundingClientRect
			? el.preview.getBoundingClientRect()
			: { top: 0, left: 0, width: 0, height: 0, bottom: 0, right: 0 };
		var vw = window.innerWidth || 0;
		var vh = window.innerHeight || 0;
		var hit = null;
		var inside = false;

		if (typeof document.elementFromPoint === 'function' && vw && vh) {
			try {
				hit = document.elementFromPoint(Math.round(vw / 2), Math.round(vh / 2));
			} catch (e) {
				hit = null;
			}
			inside = !!(hit && el.preview && el.preview.contains(hit));
		}

		var cs = window.getComputedStyle ? window.getComputedStyle(el.preview) : null;

		return {
			rect: rect,
			vw: vw,
			vh: vh,
			measured: typeof document.elementFromPoint === 'function',
			inside: inside,
			hit: hit ? String(hit.tagName || '?').toLowerCase() + '.' + String(hit.className || '').split(' ')[0] : 'none',
			tone: cs ? [cs.display, cs.opacity, cs.visibility].join('/') : '',
			top: inTopLayer ? 'popover' : 'inline'
		};
	}

	function describePreview(info) {
		// What is inside matters as much as the box: a canvas with zero
		// height, or a demo with no sections, looks the same to a visitor.
		var sections = 0;
		var contentHeight = 0;

		if (el.canvas) {
			sections = el.canvas.querySelectorAll('.b4u-site-section').length;
			contentHeight = el.canvas.getBoundingClientRect ? Math.round(el.canvas.getBoundingClientRect().height) : 0;
		}

		return Math.round(info.rect.width) + 'x' + Math.round(info.rect.height) +
			'@' + Math.round(info.rect.left) + ',' + Math.round(info.rect.top) +
			' · viewport ' + info.vw + 'x' + info.vh +
			' · topmost ' + (info.measured ? (info.inside ? 'inside the preview' : info.hit) : 'not measured') +
			' · ' + info.tone + ' · ' + info.top +
			' · content ' + sections + ' sections / ' + contentHeight + 'px';
	}

	/**
	 * Last resort when the preview is on the page but not on the screen:
	 * lift it out of the theme's wrapper and put it on top by hand.
	 */
	function rescuePreview() {
		if (!el.preview) {
			return false;
		}

		try {
			if (el.preview.parentNode !== document.body) {
				document.body.appendChild(el.preview);
			}
			el.preview.hidden = false;
			showOverlay();
			topLayer(true);
			pinPreview();

			return true;
		} catch (e) {
			return false;
		}
	}

	function openPreview(data) {
		// Nothing may be hidden before the demo exists: build it first, and
		// only then cover the page with it.
		// A shell that was replaced by the theme (or an old cached markup file)
		// leaves these detached: drawing into them would show nothing at all.
		if (!el.preview || !el.canvas || false === el.canvas.isConnected || false === el.preview.isConnected) {
			showFormError('This page is running a different version of the demo. Please reload the page (Ctrl+F5) and try again.');
			return;
		}

		var drawn = true;

		try {
			renderSite(data);
		} catch (e) {
			drawn = false;
			if (window.console && window.console.error) {
				window.console.error('[build4u] render failed', e);
			}
		}

		if (!el.canvas.firstElementChild) {
			drawn = false;
		}

		if (!drawn) {
			restoreForm();
			showError('The demo could not be drawn. Please reload the page and try again.');
			return;
		}

		state.current = data;
		state.selected = false;
		state.busy = false;
		if (el.thanks) {
			el.thanks.hidden = true;
		}
		if (el.select) {
			el.select.disabled = false;
			el.select.classList.remove('is-done');
			var label = el.select.querySelector('span');
			if (label) {
				label.textContent = 'Select this template';
			}
		}
		// On a phone the keyboard is usually still open at this point; the
		// visual viewport has shifted and a fixed overlay can paint off-screen
		// until it closes. Blur first, then show.
		if (document.activeElement && document.activeElement.blur) {
			document.activeElement.blur();
		}

		el.dialog.hidden = true;
		el.scrim.hidden = true;
		el.preview.hidden = false;
		showOverlay();
		topLayer(true);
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

		if (el.scroll) {
			el.scroll.scrollTop = 0;
		}

		// One frame later the viewport is settled (keyboard closed, URL bar
		// back), so pin the scroll to the top again and focus the exit button
		// without scrolling the page behind the overlay.
		var settle = function () {
			var corrected = pinPreview();
			if (el.scroll) {
				el.scroll.scrollTop = 0;
			}
			if (el.preview) {
				el.preview.scrollTop = 0;
			}

			// Last check: if the overlay still is not on screen (hidden by
			// the theme's CSS, zero height, off-viewport), force the top layer
			// again and, if that fails too, tell the visitor instead of
			// leaving the page looking untouched.
			var rect = el.preview && el.preview.getBoundingClientRect ? el.preview.getBoundingClientRect() : null;
			var vh = window.innerHeight || 0;

			if (!corrected && rect && vh && (rect.height < 40 || rect.bottom < 40)) {
				showOverlay();
				topLayer(true);
				pinPreview();

				rect = el.preview.getBoundingClientRect();
				if (rect.height < 40 || rect.bottom < 40) {
					if (window.console && window.console.warn) {
						window.console.warn('[build4u] the preview is on the page but not visible', rect);
					}
					// One deliberate attempt before giving up: lift the
					// overlay out of whatever wrapper the theme put it in.
					rescuePreview();
					rect = el.preview.getBoundingClientRect();
				}

				if (rect.height < 40 || rect.bottom < 40) {
					ping('not-visible', describePreview(measurePreview()));
					restoreForm();
					showError('The demo could not be shown on this page. Please reload (Ctrl+F5) and try again.');
					return;
				}
			}

			// The overlay has settled. Record what is actually on screen, so
			// "I still cannot see it" has numbers behind it.
			var info = measurePreview();
			state.openedAt = Date.now();
			ping(info.rect.height >= 40 || !info.vh ? 'rendered' : 'not-visible', describePreview(info));
		};
		if (window.requestAnimationFrame) {
			window.requestAnimationFrame(settle);
		} else {
			window.setTimeout(settle, 40);
		}

		trace('overlay');
		clearTrace();

		var exit = el.exit || el.preview.querySelector('button');
		if (exit) {
			try {
				exit.focus({ preventScroll: true });
			} catch (e) {
				exit.focus();
			}
		}
	}

	function closePreview() {
		// A demo that closes itself a second after opening looks exactly like
		// a demo that never opened. Name it.
		if (state.openedAt && Date.now() - state.openedAt < 3000) {
			ping('closed-early', 'after ' + (Date.now() - state.openedAt) + 'ms');
		}
		topLayer(false);
		if (el.preview && el.preview.style) {
			el.preview.style.top = '';
			el.preview.style.left = '';
			el.preview.style.height = '';
			clearOverlay();
		}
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
		retail: ['retail-1', 'retail-2', 'retail-3', 'retail-4', 'retail-5'],
		logistics: ['logistics-1', 'logistics-2', 'logistics-3', 'logistics-4', 'logistics-5']
	};

	/* Related trades share one bundled photo pool rather than pull a new set
	   from a CDN: partner sectors read correctly with the frames we already ship. */
	var PHOTO_POOLS = {
		construction: INDUSTRY_MEDIA.real_estate,
		hospitality: INDUSTRY_MEDIA.restaurant,
		legal: INDUSTRY_MEDIA.saas
	};

	/* Short, honest descriptions for the photos - used as alt text. */
	var INDUSTRY_ALT = {
		saas: 'Software team at work in a bright office',
		real_estate: 'Modern apartment interior and property handover',
		restaurant: 'Restaurant kitchen, dining room and plated dishes',
		medical: 'Clinic consultation and treatment room',
		education: 'Teacher and students in a bright classroom',
		retail: 'Shop counter, shelves and online packing desk',
		logistics: 'Warehouse racking, loading dock and dispatch desk',
		construction: 'Building site, finished interiors and handover walkthrough',
		hospitality: 'Hotel dining room, guest table and kitchen service',
		legal: 'Advisory team reviewing documents in a quiet office'
	};

	function photoName(industry, index) {
		var list = INDUSTRY_MEDIA[industry] || PHOTO_POOLS[industry] || INDUSTRY_MEDIA.saas;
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
		var hero = Math.min(5, Math.max(1, Number(layout.h) || 1));

		el.canvas.textContent = '';
		el.canvas.className = 'b4udb-canvas';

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
			coverage: buildCoverage(bp, profile, spec.coverage),
			proof: buildProof(bp, spec.proof),
			pricing: buildPricing(bp, spec.pricing),
			faq: inlineFaq ? null : buildFaq(bp, spec.faq)
		};

		var orders = {
			0: ['commits', 'deliverables', 'industries', 'coverage', 'proof', 'pricing', 'faq'],
			1: ['deliverables', 'industries', 'coverage', 'commits', 'pricing', 'proof', 'faq'],
			2: ['industries', 'coverage', 'commits', 'deliverables', 'proof', 'faq', 'pricing'],
			3: ['coverage', 'proof', 'pricing', 'commits', 'industries', 'deliverables', 'faq'],
			4: ['deliverables', 'coverage', 'proof', 'industries', 'commits', 'faq', 'pricing'],
			5: ['pricing', 'faq', 'industries', 'deliverables', 'commits', 'coverage', 'proof']
		};

		var sequence = Array.isArray(spec.order) && spec.order.length ? spec.order : (orders[order] || orders[0]);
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

		/* the visitor's industry photo, with the four facts laid over it */
		var media = node('div', 'b4u-site-hero-media');
		var shot = photo(photoName(industryKey, 0), INDUSTRY_ALT[industryKey] || 'Our team at work', 'b4u-site-hero-img');
		if (shot) {
			media.classList.add('has-photo');
			media.appendChild(shot);
		}
		media.appendChild(buildPanel(bp));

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
		var items = (bp.features || []).slice(0, 3).map(function (item) {
			return item.title || '';
		}).concat(((bp.about && bp.about.points) || []).slice(0, 3));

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

			var media = node('div', 'b4u-site-card-media');
			media.appendChild(icon(glyphs[index % glyphs.length], 'b4u-site-card-icon'));
			var shot = photo(photoName(industryKey, index + 2), item.title || '', 'b4u-site-card-img');
			if (shot) {
				media.classList.add('has-photo');
				media.appendChild(shot);
			}
			media.appendChild(node('span', 'b4u-site-chip', item.tag || ''));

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
			var media = node('div', 'b4u-site-closing-media');
			var shot = photo(photoName(industryKey, 2), INDUSTRY_ALT[industryKey] || 'Our team', 'b4u-site-closing-img');
			if (shot) {
				media.classList.add('has-photo');
				media.appendChild(shot);
			}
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
			body.append('action', 'b4u_db_select');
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

	/* ------------------------------------------------------------- captcha */

	/**
	 * Render the v2 checkbox, once. Google's script loads async, so this is
	 * called both on open and from the onload hook in the enqueue URL.
	 */
	function mountCaptcha() {
		if (!cap.enabled || 'v2' !== cap.version || !cap.siteKey) {
			return;
		}

		var box = el.form ? el.form.querySelector('[data-b4udb-captcha]') : null;
		if (!box) {
			return;
		}

		var render = function () {
			if (state.captchaWidget !== null || !window.grecaptcha || !window.grecaptcha.render) {
				return false;
			}
			try {
				state.captchaWidget = window.grecaptcha.render(box, { sitekey: cap.siteKey });
			} catch (e) {
				state.captchaWidget = null;
				return false;
			}
			return true;
		};

		if (render()) {
			return;
		}

		window.b4uDemoCaptchaOnload = render;

		var tries = 0;
		var timer = window.setInterval(function () {
			tries++;
			if (render() || tries > 40) {
				window.clearInterval(timer);
			}
		}, 250);
	}

	/**
	 * A fresh token for this submit. v3 tokens expire after two minutes, so
	 * they are fetched at submit time rather than on load.
	 */
	function getCaptcha() {
		return new Promise(function (resolve) {
			// A blocked or half-loaded reCAPTCHA script leaves grecaptcha.ready
			// waiting forever; without this timer the form would sit there with
			// a disabled button and never ask the server for a demo.
			var settled = false;
			var done = function (value) {
				if (settled) {
					return;
				}
				settled = true;
				resolve(value || '');
			};
			window.setTimeout(function () {
				done('');
			}, Number(cfg.captchaTimeout) > 0 ? Number(cfg.captchaTimeout) : 8000);

			if (!cap.enabled || !cap.siteKey) {
				done('');
				return;
			}

			if (cap.version === 'v2') {
				if (window.grecaptcha && window.grecaptcha.getResponse && state.captchaWidget !== null) {
					done(window.grecaptcha.getResponse(state.captchaWidget) || '');
					return;
				}
				done('');
				return;
			}

			if (!window.grecaptcha || !window.grecaptcha.execute || !window.grecaptcha.ready) {
				done('');
				return;
			}

			try {
				window.grecaptcha.ready(function () {
					try {
						window.grecaptcha
							.execute(cap.siteKey, { action: cap.action || 'b4u_db' })
							.then(function (token) {
								done(token || '');
							})
							.catch(function () {
								done('');
							});
					} catch (e) {
						done('');
					}
				});
			} catch (e) {
				done('');
			}
		});
	}

	function resetCaptcha() {
		if (cap.version === 'v2' && state.captchaWidget !== null && window.grecaptcha) {
			try {
				window.grecaptcha.reset(state.captchaWidget);
			} catch (e) {}
		}
	}

	/* ------------------------------------------------------------- request */

	function postJson(restUrl, ajaxAction, data) {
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

		// A host that never answers must not leave the visitor on a spinner:
		// each attempt gets its own abort timer and is retried over admin-ajax.
		var timer = null;
		var post = function (url, options) {
			var controller = typeof window.AbortController === 'function' ? new window.AbortController() : null;
			if (controller) {
				options.signal = controller.signal;
			}
			window.clearTimeout(timer);
			timer = window.setTimeout(function () {
				if (controller) {
					try {
						controller.abort();
					} catch (e) {}
				}
			}, 75000);
			return fetch(url, options);
		};

		var viaRest = function () {
			if (!restUrl) {
				throw new Error('no-rest');
			}
			return post(restUrl, {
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
			body.append('action', ajaxAction);
			body.append('payload', JSON.stringify(data));
			return post(cfg.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: body
			}).then(parse);
		};

		return viaRest()
			.catch(viaAjax)
			.then(
				function (value) {
					window.clearTimeout(timer);
					return value;
				},
				function (error) {
					window.clearTimeout(timer);
					throw error;
				}
			);
	}

	function request(data) {
		return postJson(cfg.restUrl, 'b4u_db_generate', data);
	}

	function showError(message) {
		el.error.textContent = message;
		el.error.hidden = false;
	}

	function showFormError(message) {
		el.loading.hidden = true;
		el.formWrap.hidden = false;
		if (el.dialog) {
			el.dialog.hidden = false;
		}
		if (el.scrim) {
			el.scrim.hidden = false;
		}
		state.sending = false;
		state.busy = false;
		var btn = el.form.querySelector('.b4udb-submit');
		if (btn) {
			btn.disabled = false;
			btn.querySelector('span').textContent = 'Build my demo';
		}
		showError(message);
		ping('form-error', message);
	}

	function buildDemo(details) {
		state.sending = true;
		var submitBtn = el.form.querySelector('.b4udb-submit');
		if (submitBtn) {
			submitBtn.disabled = true;
			submitBtn.querySelector('span').textContent = 'Building…';
		}
		el.formWrap.hidden = true;
		el.loading.hidden = false;
		trace('request');

		var payload = {
			name: details.name,
			firstName: details.firstName || '',
			lastName: details.lastName || '',
			email: details.email,
			phone: details.phone || '',
			company: details.company,
			industry: details.industry || state.industry,
			city: details.city || '',
			focus: details.focus || '',
			b4u_hp: details.b4u_hp || '',
			captchaToken: details.captchaToken || ''
		};

		request(payload).then(function (res) {
			trace(res && res.ok ? 'response' : 'response-' + ((res && res.code) || 'bad'));
			state.sending = false;
			submitBtn.disabled = false;
			submitBtn.querySelector('span').textContent = 'Build my demo';
			el.loading.hidden = true;

			if (!res || !res.ok) {
				resetCaptcha();
				showFormError(
					'captcha' === (res && res.code)
						? (res.message || 'Please complete the reCAPTCHA check and try again.')
						: ((res && res.message) || 'Could not build the demo. Please try again.')
				);
				return;
			}

			try {
				openPreview(res);
			} catch (e) {
				if (window.console && window.console.error) {
					window.console.error('[build4u] preview failed', e);
				}
				showFormError('The demo was saved but could not be drawn. Please reload the page and try again.');
			}
		}).catch(function (error) {
			var aborted = error && 'AbortError' === error.name;
			ping('request-failed', (aborted ? 'timeout' : 'network') + ' ' + ((error && error.message) || ''));
			showFormError(
				aborted
					? 'The server took too long to answer. Your lead may be saved — please reload and try again.'
					: 'Could not reach the server. Please try again in a moment.'
			);
		});
	}

	function submit(event) {
		event.preventDefault();
		if (state.sending || state.busy) {
			return;
		}
		state.busy = true;
		submission += 1;
		clearTrace();
		trace('submit');

		var form = el.form;
		var first = form.elements.firstName ? form.elements.firstName.value.trim() : '';
		var last = form.elements.lastName ? form.elements.lastName.value.trim() : '';
		if (!form.elements.firstName && form.elements.name) {
			first = form.elements.name.value.trim();
		}
		var name = (first + ' ' + last).trim();
		var email = form.elements.email.value.trim();
		var phone = form.elements.phone ? form.elements.phone.value.trim() : '';
		var company = form.elements.company.value.trim();
		var hp = form.elements.b4u_hp ? form.elements.b4u_hp.value : '';
		var digits = phone.replace(/[^0-9]/g, '');

		ping('submit', 'industry: ' + (state.industry || '?') + ' · phone: ' + (digits.length >= 7 ? 'given' : 'missing'));

		el.error.hidden = true;

		if (first.length < 2 || company.length < 2 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
			state.busy = false;
			trace('invalid-form');
			showError('Please add your first name, a valid email and your company name.');
			if (first.length < 2 && form.elements.firstName) {
				form.elements.firstName.focus();
			}
			return;
		}

		if (cfg.requirePhone !== false && digits.length < 7) {
			state.busy = false;
			trace('invalid-phone');
			showError('Please add a phone number with its country code, for example +91 98765 43210.');
			if (form.elements.phone) {
				form.elements.phone.focus();
			}
			return;
		}

		var submitBtn = form.querySelector('.b4udb-submit');
		if (submitBtn) {
			submitBtn.disabled = true;
		}

		trace('captcha');

		getCaptcha().then(function (token) {
			if (cap.enabled && cap.required && !token) {
				state.busy = false;
				if (submitBtn) {
					submitBtn.disabled = false;
				}
				showError(
					cap.version === 'v2'
						? 'Please tick the reCAPTCHA box and try again.'
						: 'The reCAPTCHA check could not run. Please reload the page and try again.'
				);
				return;
			}

			buildDemo({
				name: name,
				firstName: first,
				lastName: last,
				email: email,
				phone: phone,
				company: company,
				industry: state.industry,
				city: form.elements.city ? form.elements.city.value.trim() : '',
				focus: form.elements.focus ? form.elements.focus.value.trim() : '',
				b4u_hp: hp,
				captchaToken: token
			});
		}).catch(function () {
			state.busy = false;
			if (submitBtn) {
				submitBtn.disabled = false;
			}
			showError('Something went wrong before we could build the demo. Please reload the page and try again.');
		});
	}

	/* -------------------------------------------------------------- wiring */

	function bind() {
		// Themes that smooth-scroll the page (Lenis and similar) listen for
		// wheel/touch at the window and cancel the native scroll. Keep our own
		// scroll container out of their hands so the preview always scrolls.
		if (el.scroll) {
			['wheel', 'touchstart', 'touchmove'].forEach(function (type) {
				el.scroll.addEventListener(type, function (event) {
					event.stopPropagation();
				}, { capture: true, passive: true });
			});
		}

		var repin = function () {
			if (!el.preview || el.preview.hidden) {
				return;
			}
			pinPreview();
		};
		window.addEventListener('resize', repin, { passive: true });
		window.addEventListener('orientationchange', repin, { passive: true });
		if (window.visualViewport && window.visualViewport.addEventListener) {
			window.visualViewport.addEventListener('resize', repin, { passive: true });
		}

		renderChips();

		// Which build is actually running on this page — the only reliable way
		// to tell a stale cached copy from a real failure.
		if (el.build) {
			el.build.textContent = 'Build ' + (cfg.version || '?') + ' \u00b7 ' +
				(typeof el.preview.showPopover === 'function' ? 'top layer' : 'fixed overlay');
		}

		Array.prototype.forEach.call(root.querySelectorAll('[data-b4udb-open]'), function (trigger) {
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

		if (el.select) {
			el.select.addEventListener('click', selectTemplate);
		}

		if (el.thanksClose) {
			el.thanksClose.addEventListener('click', hideThanks);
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
				var mode = button.getAttribute('data-b4udb-device');
				el.devices.forEach(function (other) {
					other.classList.toggle('is-active', other === button);
				});
				el.canvas.classList.toggle('is-mobile', mode === 'mobile');
			});
		});

		if (el.form) {
			el.form.addEventListener('submit', submit);

			// The button itself is the last place a click can be intercepted:
			// some themes stop the submit event but not this one.
			var button = el.form.querySelector('.b4udb-submit');
			if (button) {
				button.addEventListener('click', function (event) {
					event.preventDefault();
					submit(event);
				});
			}
		}

		// Themes and page builders sometimes re-render or re-parent the form,
		// which drops the listener above and lets the browser do a native POST
		// (the page reloads and the visitor lands back on the home page). The
		// document-level capture listener fires first and cancels that.
		document.addEventListener(
			'submit',
			function (event) {
				var form = event.target;
				if (form && form.closest && form.closest('[data-b4udb-form]')) {
					submit(event);
				}
			},
			true
		);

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
		clearBootMarker();
		bind();
		reportInterrupted();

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
			if (boot()) {
				window.clearInterval(timer);
				return;
			}
			if (tries > 60) {
				window.clearInterval(timer);
				reportFatal(
					'Demo markup missing',
					'The demo script is running, but the page has no demo markup to attach to. That means the cached HTML is older than the plugin.',
					'Reload with Ctrl+F5 and purge the page cache.'
				);
			}
		}, 100);
	}

	clearBootMarker();
	watchFailures();
	start();
})();
