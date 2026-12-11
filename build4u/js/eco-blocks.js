/**
 * Interactive ecosystem blocks for the home page.
 *
 * The page itself is rendered by React from the prerendered <main>, so these
 * four sections are appended after the app has mounted and wired up with plain
 * DOM events. Nothing in the existing markup, layout or styling is touched.
 */
(function () {
  'use strict';

  var ICON = {
    check: '<svg class="icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>',
    arrow: '<svg class="icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>',
    play: '<svg class="icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 4l14 8-14 8z"/></svg>'
  };

  /* ---------------------------------------------------------------- data */
  var SERVICES = [
    { id: 'crm4u', name: 'CRM4U', desc: 'Leads in one pipeline', order: 5 },
    { id: 'website4u', name: 'Website4U', desc: 'Fast, connected sites', order: 3 },
    { id: 'seo4u', name: 'SEO4U', desc: 'Organic search', order: 1 },
    { id: 'whatsapp4u', name: 'WhatsApp4U', desc: 'Conversations', order: 4 },
    { id: 'smo4u', name: 'SMO4U', desc: 'Organic social', order: 2 },
    { id: 'marketing4u', name: 'Marketing4U', desc: 'Email follow-up', order: 6 }
  ];

  // Hand-offs shown only when both services of the pair are switched on.
  var HANDOFFS = [
    ['website4u', 'crm4u', 'A form on your site creates a lead in the CRM automatically.'],
    ['whatsapp4u', 'crm4u', 'Every WhatsApp enquiry lands in the same pipeline, not a personal phone.'],
    ['seo4u', 'website4u', 'The pages you rank with are built to convert, not just to read.'],
    ['marketing4u', 'crm4u', 'Follow-up sequences run from CRM stages, so nothing is chased twice.'],
    ['smo4u', 'website4u', 'Social traffic arrives on pages that are built for the same offer.'],
    ['seo4u', 'crm4u', 'You can see which search terms actually produce leads, not just visits.'],
    ['whatsapp4u', 'marketing4u', 'Reminders and re-engagement go out on WhatsApp as well as email.'],
    ['smo4u', 'crm4u', 'DMs and comment replies can become leads instead of disappearing.'],
    ['seo4u', 'marketing4u', 'Content that ranks keeps feeding the follow-up list month after month.'],
    ['website4u', 'whatsapp4u', 'Click-to-chat sits on every page and is tracked to the lead.'],
    ['website4u', 'marketing4u', 'Form opt-ins join the email list with the right tag already attached.'],
    ['whatsapp4u', 'seo4u', 'The questions buyers ask in chat become your next content topics.'],
    ['smo4u', 'whatsapp4u', 'A social conversation can continue in chat without losing context.'],
    ['smo4u', 'seo4u', 'Social proof and reviews support the pages that rank.'],
    ['marketing4u', 'seo4u', 'Email brings people back, and returning visitors convert more often.']
  ];

  var STEPS = [
    { tag: '01 / Discovery', name: 'SEO4U', text: 'A buyer searches, lands on a page written for that search.', log: 'SEO4U: a high-intent search opened a page built for that query.' },
    { tag: '02 / Proof', name: 'SMO4U', text: 'Social content and reviews back up what the page claims.', log: 'SMO4U: social proof and recent posts matched the visitor to the offer.' },
    { tag: '03 / Landing', name: 'Website4U', text: 'The page loads fast and shows one clear next step.', log: 'Website4U: page served, next step clicked.' },
    { tag: '04 / Conversation', name: 'WhatsApp4U', text: 'A click-to-chat opens with the enquiry already filled in.', log: 'WhatsApp4U: chat opened with the enquiry context attached.' },
    { tag: '05 / Pipeline', name: 'CRM4U', text: 'The lead is created with source, page and chat history.', log: 'CRM4U: lead created with source, page and full chat history.' },
    { tag: '06 / Follow-up', name: 'Marketing4U', text: 'A follow-up sequence runs until the lead replies or books.', log: 'Marketing4U: follow-up sequence armed and owner assigned.' }
  ];

  var OLD_WAY = [
    ['Problem 01', 'Each vendor blames the other', 'The developer blames the SEO agency, the SEO agency blames the ads, and the lead goes cold in the middle.'],
    ['Problem 02', 'Leads live in four places', 'Chats stay on a phone, form emails sit in an inbox, and nothing reaches a pipeline anyone trusts.'],
    ['Problem 03', 'Bills multiply, accountability does not', 'Separate retainers and separate tools, with nobody responsible for whether the lead converted.']
  ];

  var NEW_WAY = [
    ['Build4U 01', 'One team, one system', 'Site, search, social, WhatsApp, CRM and email are built and connected by the same people.'],
    ['Build4U 02', 'One pipeline, no side doors', 'Every form, chat and reply becomes a lead in your CRM with the source attached.'],
    ['Build4U 03', 'Start small, add later', 'Begin with the CRM or the website. The rest plugs into the same system when you need it.']
  ];

  /* ------------------------------------------------------------- helpers */
  function el(tag, attrs, html) {
    var node = document.createElement(tag);
    if (attrs) {
      Object.keys(attrs).forEach(function (k) { node.setAttribute(k, attrs[k]); });
    }
    if (html != null) { node.innerHTML = html; }
    return node;
  }

  function rupees(value) {
    return '\u20B9' + value.toLocaleString('en-IN');
  }

  /* -------------------------------------------------------- markup build */
  function buildStack() {
    var toggles = SERVICES.map(function (s) {
      return '<button type="button" class="eco-toggle" data-svc="' + s.id + '" aria-pressed="' +
        (s.id === 'crm4u' || s.id === 'website4u' || s.id === 'whatsapp4u') + '">' +
        '<span class="eco-toggle-head"><strong>' + s.name + '</strong><span class="eco-dot"></span></span>' +
        '<small>' + s.desc + '</small></button>';
    }).join('');

    return '<section class="section eco-section" id="build-your-stack"><div class="container">' +
      '<div class="section-head"><span class="eyebrow">Build your stack</span>' +
      '<h2 class="h2">Start with one service. Add the rest when you need them.</h2>' +
      '<p>Switch services on to see how they hand off to each other, and what you would be running.</p></div>' +
      '<div class="eco-build">' +
      '<div class="eco-panel"><div class="eco-toggles" role="group" aria-label="Choose services">' + toggles + '</div>' +
      '<div class="eco-actions"><button type="button" class="eco-ghost" data-eco="all">Select all six</button>' +
      '<button type="button" class="eco-ghost" data-eco="reset">Reset to three</button></div></div>' +
      '<div class="eco-panel eco-summary" id="eco-summary" aria-live="polite"></div>' +
      '</div></div></section>';
  }

  function buildSim() {
    var steps = STEPS.map(function (s, i) {
      return '<div class="eco-step" id="eco-step-' + i + '"><span>' + s.tag + '</span>' +
        '<b>' + s.name + '</b><p>' + s.text + '</p></div>';
    }).join('');

    return '<section class="section eco-section" id="lead-flow"><div class="container">' +
      '<div class="section-head"><span class="eyebrow">Live flow</span>' +
      '<h2 class="h2">Follow one lead through all six services.</h2>' +
      '<p>Run the demo to see the order a lead moves in, and what each service adds on the way.</p></div>' +
      '<div class="eco-sim-steps">' + steps + '</div>' +
      '<button type="button" class="eco-run" id="eco-run">' + ICON.play + 'Run a test lead</button>' +
      '<div class="eco-console" role="log" aria-live="polite"><div class="eco-console-head">' +
      '<span>lead-flow.log</span><span class="eco-state" id="eco-state">ready</span></div>' +
      '<div id="eco-log"><p>&gt; Waiting for a lead. Press the button above.</p></div></div>' +
      '</div></section>';
  }

  function buildCompare() {
    function cards(list) {
      return list.map(function (row) {
        return '<div class="eco-item"><em>' + row[0] + '</em><h3>' + row[1] + '</h3><p>' + row[2] + '</p></div>';
      }).join('');
    }
    return '<section class="section eco-section" id="compare"><div class="container">' +
      '<div class="section-head"><span class="eyebrow">The difference</span>' +
      '<h2 class="h2">Six vendors, or one connected system.</h2>' +
      '<p>The same budget spent in pieces usually buys less than the same budget spent in one place.</p></div>' +
      '<div class="eco-switch-wrap"><div class="eco-switch" role="group" aria-label="Compare setups">' +
      '<button type="button" id="eco-old" aria-pressed="true">Typical setup</button>' +
      '<button type="button" id="eco-new" aria-pressed="false">With Build4U</button></div></div>' +
      '<div class="eco-compare" id="eco-old-panel">' + cards(OLD_WAY) + '</div>' +
      '<div class="eco-compare is-good" id="eco-new-panel" hidden>' + cards(NEW_WAY) + '</div>' +
      '</div></section>';
  }

  function buildRoi() {
    return '<section class="section eco-section" id="estimate"><div class="container">' +
      '<div class="section-head"><span class="eyebrow">Estimator</span>' +
      '<h2 class="h2">What the leads you already get are worth.</h2>' +
      '<p>Move the sliders to see what a lead is worth once it is answered, tracked and followed up.</p></div>' +
      '<div class="eco-estimate">' +
      '<div class="eco-panel">' +
      '<div class="eco-field"><div class="eco-field-head"><span>Monthly visitors</span><b id="eco-visitors-out">5,000</b></div>' +
      '<input type="range" id="eco-visitors" min="1000" max="100000" step="1000" value="5000" aria-label="Monthly visitors"></div>' +
      '<div class="eco-field"><div class="eco-field-head"><span>Average deal value</span><b id="eco-deal-out">\u20B925,000</b></div>' +
      '<input type="range" id="eco-deal" min="5000" max="500000" step="5000" value="25000" aria-label="Average deal value"></div>' +
      '<div class="eco-field"><div class="eco-field-head"><span>Enquiries that close</span><b id="eco-rate-out">20%</b></div>' +
      '<input type="range" id="eco-rate" min="5" max="40" step="5" value="20" aria-label="Share of enquiries that close"></div>' +
      '<p class="eco-fine">Assumes 2.5% of visitors send an enquiry. Illustration only, not a forecast.</p>' +
      '</div>' +
      '<div class="eco-panel eco-out">' +
      '<div class="eco-out-row">' +
      '<div><span class="eco-out-label">Enquiries a month</span><p class="eco-out-value" id="eco-leads">125<small> leads</small></p></div>' +
      '<div><span class="eco-out-label">Deals a month</span><p class="eco-out-value" id="eco-deals">25<small> won</small></p></div>' +
      '</div>' +
      '<div class="eco-bar" aria-hidden="true"><i id="eco-bar"></i></div>' +
      '<p class="eco-bar-note" id="eco-bar-note">1 in 5 enquiries closes at this setting.</p>' +
      '<div class="eco-out-main">' +
      '<span class="eco-out-label">Revenue a month</span>' +
      '<p class="eco-out-value eco-out-big" id="eco-revenue">\u20B96,25,000<small> /mo</small></p>' +
      '<p class="eco-out-sub" id="eco-revenue-year">\u20B975,00,000 a year at this volume.</p>' +
      '</div>' +
      '<p class="eco-callout" id="eco-callout">One more deal a month is <b>\u20B93,00,000</b> a year.</p>' +
      '<a class="btn btn-primary eco-cta" href="/contact/">Get these numbers checked ' + ICON.arrow + '</a>' +
      '</div></div></div></section>';
  }

  /* ---------------------------------------------------------- behaviours */
  function initStack(root) {
    var selected = { crm4u: true, website4u: true, whatsapp4u: true };
    var summary = root.querySelector('#eco-summary');
    if (!summary) { return; }
    var toggles = Array.prototype.slice.call(root.querySelectorAll('.eco-toggle'));

    function render() {
      var on = SERVICES.filter(function (s) { return selected[s.id]; });
      var count = on.length;

      var pills = SERVICES.filter(function (s) { return selected[s.id]; })
        .sort(function (a, b) { return a.order - b.order; })
        .map(function (s) { return '<span class="eco-pill">' + s.name + '</span>'; })
        .join('<span class="eco-arrow">' + ICON.arrow + '</span>');

      var pairs = HANDOFFS.filter(function (p) { return selected[p[0]] && selected[p[1]]; }).slice(0, 4);
      var list = pairs.length
        ? pairs.map(function (p) { return '<div class="eco-handoff">' + ICON.check + '<span>' + p[2] + '</span></div>'; }).join('')
        : '<p class="eco-empty">Switch on at least two services to see how they hand off.</p>';

      summary.innerHTML =
        '<div class="eco-summary-top"><div><span class="eco-out-label">Connected modules</span>' +
        '<p class="eco-count">' + count + '<span> of 6</span></p></div>' +
        '<span class="eco-eyebrow">' + (count > 1 ? 'Handoffs wired' : 'Standalone') + '</span></div>' +
        '<div class="eco-meter"><i style="width:' + Math.round((count / 6) * 100) + '%"></i></div>' +
        '<div class="eco-pills">' + (pills || '<span class="eco-empty">No services selected.</span>') + '</div>' +
        '<div class="eco-handoffs">' + list + '</div>' +
        '<a class="btn btn-primary eco-cta" href="/contact/">Talk to us about this stack ' + ICON.arrow + '</a>';

      toggles.forEach(function (btn) {
        btn.setAttribute('aria-pressed', String(!!selected[btn.getAttribute('data-svc')]));
      });
    }

    toggles.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var id = btn.getAttribute('data-svc');
        var on = Object.keys(selected).filter(function (k) { return selected[k]; });
        // Keep at least one service on so the panel always explains something.
        if (selected[id] && on.length === 1) { return; }
        selected[id] = !selected[id];
        render();
      });
    });

    root.querySelector('[data-eco="all"]').addEventListener('click', function () {
      SERVICES.forEach(function (s) { selected[s.id] = true; });
      render();
    });
    root.querySelector('[data-eco="reset"]').addEventListener('click', function () {
      selected = { crm4u: true, website4u: true, whatsapp4u: true };
      render();
    });

    render();
  }

  function initSim(root) {
    var button = root.querySelector('#eco-run');
    if (!button) { return; }
    var log = root.querySelector('#eco-log');
    var state = root.querySelector('#eco-state');
    var steps = STEPS.map(function (s, i) { return root.querySelector('#eco-step-' + i); });
    var running = false;

    button.addEventListener('click', function () {
      if (running) { return; }
      running = true;
      button.disabled = true;
      state.textContent = 'running';
      log.innerHTML = '';
      steps.forEach(function (s) { s.classList.remove('is-on'); });

      STEPS.forEach(function (step, i) {
        window.setTimeout(function () {
          steps[i].classList.add('is-on');
          var line = el('p', { class: 'is-new' });
          line.textContent = '> ' + step.log;
          log.appendChild(line);
          if (i === STEPS.length - 1) {
            state.textContent = 'lead created';
            running = false;
            button.disabled = false;
            button.innerHTML = ICON.play + 'Run again';
          }
        }, i * 650);
      });
    });
  }

  function initCompare(root) {
    var oldBtn = root.querySelector('#eco-old');
    if (!oldBtn) { return; }
    var newBtn = root.querySelector('#eco-new');
    var oldPanel = root.querySelector('#eco-old-panel');
    var newPanel = root.querySelector('#eco-new-panel');

    function set(mode) {
      var isNew = mode === 'new';
      oldBtn.setAttribute('aria-pressed', String(!isNew));
      newBtn.setAttribute('aria-pressed', String(isNew));
      oldPanel.hidden = isNew;
      newPanel.hidden = !isNew;
    }
    oldBtn.addEventListener('click', function () { set('old'); });
    newBtn.addEventListener('click', function () { set('new'); });
  }

  function initRoi(root) {
    var visitors = root.querySelector('#eco-visitors');
    if (!visitors) { return; }
    var deal = root.querySelector('#eco-deal');
    var rate = root.querySelector('#eco-rate');
    var visitorsOut = root.querySelector('#eco-visitors-out');
    var dealOut = root.querySelector('#eco-deal-out');
    var rateOut = root.querySelector('#eco-rate-out');
    var leadsOut = root.querySelector('#eco-leads');
    var dealsOut = root.querySelector('#eco-deals');
    var revenueOut = root.querySelector('#eco-revenue');
    var revenueYear = root.querySelector('#eco-revenue-year');
    var bar = root.querySelector('#eco-bar');
    var barNote = root.querySelector('#eco-bar-note');
    var callout = root.querySelector('#eco-callout');

    function render() {
      var v = Number(visitors.value);
      var d = Number(deal.value);
      var r = Number(rate.value) / 100;
      var leads = Math.round(v * 0.025);
      var deals = Math.round(leads * r);
      var revenue = deals * d;
      var yearly = revenue * 12;

      visitorsOut.textContent = v.toLocaleString('en-IN');
      dealOut.textContent = rupees(d);
      rateOut.textContent = rate.value + '%';
      leadsOut.innerHTML = leads.toLocaleString('en-IN') + '<small> leads</small>';
      dealsOut.innerHTML = deals.toLocaleString('en-IN') + '<small> won</small>';
      revenueOut.innerHTML = rupees(revenue) + '<small> /mo</small>';
      revenueYear.textContent = rupees(yearly) + ' a year at this volume.';
      bar.style.width = Math.max(4, Math.round(r * 100)) + '%';
      barNote.textContent = 'Roughly 1 in ' + Math.round(1 / r) + ' enquiries closes at this setting.';
      callout.innerHTML = 'One more deal a month is <b>' + rupees(d * 12) + '</b> a year.';
    }
    [visitors, deal, rate].forEach(function (input) { input.addEventListener('input', render); });
    render();
  }

  /* -------------------------------------------------------------- mount */
  var BUILDERS = {
    stack: buildStack,
    flow: buildSim,
    compare: buildCompare,
    estimate: buildRoi
  };

  // Which blocks go where. The home page gets all four, spread through the
  // page; the services index gets the two that fit its story. Every rule is
  // anchored to an existing section, so nothing is ever stacked at the end
  // unless the anchor is missing.
  var LAYOUTS = {
    home: [
      { key: 'stack', after: '#services' },
      { key: 'flow', after: '#crm-connection' },
      { key: 'compare', after: '#solutions' },
      { key: 'estimate', before: '#faq' }
    ],
    services: [
      { key: 'stack', before: '#problems' },
      { key: 'compare', after: '#automation' }
    ],
    // Individual service pages: the comparison lands before the FAQ, the
    // builder right after the "works with the rest of the ecosystem" section.
    service: [
      { key: 'compare', before: '#faq' },
      { key: 'stack', before: '.section.tight' }
    ]
  };

  var SECTION_ID = { stack: 'build-your-stack', flow: 'lead-flow', compare: 'compare', estimate: 'estimate' };

  function pickLayout(main) {
    if (main.querySelector('#services') && main.querySelector('#faq')) { return LAYOUTS.home; }
    if (main.querySelector('.svc-grid') && main.querySelector('#automation')) { return LAYOUTS.services; }
    if (main.querySelector('.service-hero') && main.querySelector('#usp')) { return LAYOUTS.service; }
    return [];
  }

  function mount() {
    var main = document.querySelector('#root main') || document.querySelector('main');
    if (!main || main.children.length === 0) { return false; }
    if (document.getElementById('build-your-stack')) { return true; }

    var plan = pickLayout(main);
    if (!plan.length) { return true; }

    plan.forEach(function (rule) {
      if (document.getElementById(SECTION_ID[rule.key])) { return; }
      var holder = el('div');
      holder.innerHTML = BUILDERS[rule.key]();
      var node = holder.firstElementChild;
      var selector = rule.after || rule.before;
      var anchor = main.querySelector(selector);
      if (!anchor) { main.appendChild(node); return; }
      if (rule.after) {
        anchor.parentNode.insertBefore(node, anchor.nextSibling);
      } else {
        anchor.parentNode.insertBefore(node, anchor);
      }
    });

    initStack(main);
    initSim(main);
    initCompare(main);
    initRoi(main);
    return true;
  }

  // The markup is prerendered, so <main> already has children before React
  // hydrates. Wait for the document to finish loading (React has claimed the
  // tree by then) before appending, then confirm the blocks survived.
  function afterLoad(callback) {
    var fired = false;
    function fire() {
      if (fired) { return; }
      fired = true;
      window.requestAnimationFrame(function () {
        window.requestAnimationFrame(callback);
      });
    }
    if (document.readyState === 'complete') {
      fire();
    } else {
      window.addEventListener('load', fire, { once: true });
      window.setTimeout(fire, 1500);
    }
  }

  afterLoad(function () {
    if (!mount()) {
      var tries = 0;
      (function retry() {
        if (mount() || tries > 120) { return; }
        tries += 1;
        window.requestAnimationFrame(retry);
      })();
    }
    // If a late re-render ever drops the appended sections, put them back.
    window.setTimeout(function () {
      if (!document.getElementById('build-your-stack')) { mount(); }
    }, 2500);
  });
})();
