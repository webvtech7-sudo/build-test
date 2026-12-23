(() => {
  'use strict';
  const gsap = window.gsap;
  if (!gsap) return;
  if (window.ScrollTrigger) gsap.registerPlugin(window.ScrollTrigger);

  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
  const finePointer = window.matchMedia('(pointer: fine)').matches;
  const lenis = window.Lenis ? new window.Lenis({ duration: 1.1, smoothWheel: true }) : null;
  if (lenis) {
    lenis.on('scroll', () => window.ScrollTrigger?.update());
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);
    new MutationObserver(() => {
      if (document.body.classList.contains('drawer-open') || document.body.classList.contains('modal-open')) lenis.stop();
      else lenis.start();
    }).observe(document.body, { attributes: true, attributeFilter: ['class'] });
    $$('a[href^="#"]').forEach((link) => link.addEventListener('click', (event) => {
      const href = link.getAttribute('href');
      const target = href && href.length > 1 ? $(href) : null;
      if (target && href !== '#contact') { event.preventDefault(); lenis.scrollTo(target, { offset: -72, duration: 1.2 }); }
    }));
  }
  const zone = $('#commandZone');
  const diagram = $('#diagram');

  // Hero copy and connected-system diagram entrance, matching 3.html.
  gsap.from('[data-hero]', { y: 32, opacity: 0, duration: 0.6, ease: 'power3.out', stagger: 0.1, delay: 0.1 });
  if (zone) gsap.from(zone, { y: 48, opacity: 0, duration: 0.6, ease: 'power3.out', delay: 0.4 });

  // Count-up stats.
  $$('[data-count]').forEach((el) => {
    const end = Number.parseFloat(el.dataset.count) || 0;
    const value = { n: 0 };
    gsap.to(value, {
      n: end, duration: 1.2, ease: 'power2.out',
      onUpdate: () => { el.textContent = `${el.dataset.prefix || ''}${Math.round(value.n)}${el.dataset.suffix || ''}`; },
      onComplete: () => { if (el.dataset.final) el.textContent = el.dataset.final; }
    });
  });

  // Flow pulses move along every connection into the shared business hub.
  const nodes = [
    { key: 'seo', cx: 180, cy: 190, path: 'conn-seo' },
    { key: 'web', cx: 550, cy: 120, path: 'conn-web' },
    { key: 'mkt', cx: 920, cy: 190, path: 'conn-mkt' },
    { key: 'wa', cx: 920, cy: 338, path: 'conn-wa' },
    { key: 'smo', cx: 180, cy: 338, path: 'conn-smo' },
    { key: 'suite', cx: 550, cy: 388, path: 'conn-suite' }
  ];
  $$('.pulse-dot').forEach((dot, index) => {
    const path = document.getElementById(dot.dataset.path);
    if (!path || !path.getTotalLength) return;
    const length = path.getTotalLength();
    const forward = dot.dataset.path === 'conn-suite';
    const start = path.getPointAtLength(forward ? 0 : length);
    dot.setAttribute('cx', start.x);
    dot.setAttribute('cy', start.y);
    const progress = { t: 0 };
    gsap.to(progress, {
      t: 1, duration: 2.6 + (index % 3) * 0.35, repeat: -1, delay: index * 0.42, ease: 'none',
      onUpdate: () => {
        const point = path.getPointAtLength((forward ? progress.t : 1 - progress.t) * length);
        dot.setAttribute('cx', point.x);
        dot.setAttribute('cy', point.y);
      },
      onRepeat: () => gsap.fromTo('#hubIcon', { opacity: 0.55 }, { opacity: 1, duration: 0.3 })
    });
  });

  // Small data particles follow real SVG routes, instead of drifting off the canvas.
  const particleLayer = $('#particleLayer');
  if (particleLayer) {
    const ns = 'http://www.w3.org/2000/svg';
    const routes = nodes.map((node) => document.getElementById(node.path)).filter((path) => path?.getTotalLength);
    for (let i = 0; i < 8; i += 1) {
      const particle = document.createElementNS(ns, 'circle');
      particle.setAttribute('r', (1.3 + Math.random() * .8).toFixed(1));
      particle.setAttribute('class', 'particle');
      particleLayer.appendChild(particle);
      const travel = () => {
        const path = routes[Math.floor(Math.random() * routes.length)];
        if (!path) return;
        const length = path.getTotalLength();
        const forward = path.id === 'conn-suite';
        const progress = { t: 0 };
        const point = path.getPointAtLength(forward ? 0 : length);
        particle.setAttribute('cx', point.x);
        particle.setAttribute('cy', point.y);
        gsap.to(particle, { opacity: .7, duration: .2 });
        gsap.to(progress, {
          t: 1, duration: 1.8 + Math.random() * 1.3, ease: 'power1.inOut',
          onUpdate: () => {
            const current = path.getPointAtLength((forward ? progress.t : 1 - progress.t) * length);
            particle.setAttribute('cx', current.x);
            particle.setAttribute('cy', current.y);
          },
          onComplete: () => {
            gsap.to(particle, { opacity: 0, duration: .25 });
            gsap.delayedCall(.35 + Math.random() * 1.8, travel);
          }
        });
      };
      gsap.delayedCall(Math.random() * 2.2, travel);
    }
  }

  // Premium service card opens on hover and keyboard focus; the card itself remains clickable.
  const tip = $('#diagramTip');
  const wrap = $('#diagramWrap');
  const tipTitle = $('.diagram-tip-title', tip || document);
  const tipCopy = $('.diagram-tip-copy', tip || document);
  const tipLink = $('.diagram-tip-link', tip || document);
  let tipTimer;
  const cancelTipHide = () => window.clearTimeout(tipTimer);
  const hideTip = () => {
    if (!tip) return;
    tipTimer = window.setTimeout(() => {
      if (tip.contains(document.activeElement) || tip.matches(':hover')) return;
      tip.classList.remove('show');
      tip.setAttribute('aria-hidden', 'true');
      $$('.node').forEach((other) => gsap.to(other, { opacity: 1, scale: 1, duration: 0.22 }));
      $$('.conn').forEach((path) => { gsap.killTweensOf(path, 'strokeDashoffset'); gsap.to(path, { opacity: 0.6, strokeDashoffset: 0, duration: 0.22 }); });
    }, 220);
  };
  if (tip) {
    tip.addEventListener('mouseenter', cancelTipHide);
    tip.addEventListener('mouseleave', hideTip);
    tip.addEventListener('focusin', cancelTipHide);
    tip.addEventListener('focusout', hideTip);
  }
  $$('.node').forEach((node) => {
    const path = document.getElementById(`conn-${node.dataset.node}`);
    const enter = () => {
      cancelTipHide();
      if (path) {
        gsap.to(node, { scale: 1.045, duration: 0.32, ease: 'power3.out' });
        gsap.to(path, { opacity: 1, strokeDashoffset: -14, duration: 0.32, ease: 'power2.out' });
      }
      $$('.node').forEach((other) => { if (other !== node) gsap.to(other, { opacity: 0.48, duration: 0.25 }); });
      if (tip && wrap) {
        tipTitle.textContent = node.dataset.title || node.getAttribute('aria-label') || 'Build4U service';
        tipCopy.textContent = node.dataset.detail || '';
        tipLink.href = node.dataset.link || '#pillars-title';
        tipLink.querySelector('span').textContent = node.dataset.cta || 'Learn more';
        tip.classList.add('show');
        tip.setAttribute('aria-hidden', 'false');
        tip.style.left = '50%';
        tip.style.top = '0px';
        const wrapRect = wrap.getBoundingClientRect();
        const nodeRect = node.getBoundingClientRect();
        const centerX = nodeRect.left + nodeRect.width / 2 - wrapRect.left;
        const topAbove = nodeRect.top - wrapRect.top - tip.offsetHeight - 12;
        const top = topAbove >= 8 ? topAbove : nodeRect.bottom - wrapRect.top + 12;
        tip.style.left = `${Math.min(Math.max(centerX, tip.offsetWidth / 2 + 8), wrapRect.width - tip.offsetWidth / 2 - 8)}px`;
        tip.style.top = `${Math.min(Math.max(top, 8), wrapRect.height - tip.offsetHeight - 8)}px`;
      }
    };
    node.addEventListener('mouseenter', enter);
    node.addEventListener('mouseleave', hideTip);
    node.addEventListener('focus', enter);
    node.addEventListener('blur', hideTip);
  });

  // Restrained desktop parallax gives the connected system a little depth without shifting its cards.
  if (finePointer && zone && diagram) {
    const moveX = gsap.quickTo(diagram, 'rotationY', { duration: .5, ease: 'power3.out' });
    const moveY = gsap.quickTo(diagram, 'rotationX', { duration: .5, ease: 'power3.out' });
    zone.addEventListener('pointermove', (event) => {
      const rect = diagram.getBoundingClientRect();
      const x = ((event.clientX - rect.left) / rect.width - .5) * 2;
      const y = ((event.clientY - rect.top) / rect.height - .5) * 2;
      moveX(x * 1.1); moveY(-y * 1.1);
    });
    zone.addEventListener('pointerleave', () => { moveX(0); moveY(0); });
  }

  // Live ticker rotation from 3.html.
  const messages = [
    ['#i-zap', 'New lead from Website4U → CRM'],
    ['#i-user-check', 'Auto-assigned to Riya (Sales)'],
    ['#i-chat', 'Follow-up sent on WhatsApp • 42s'],
    ['#i-star', 'Deal won • ₹85,000']
  ];
  const ticker = $('#tickerMsg');
  const tickerIcon = $('#tickerIconUse');
  const tickerText = $('#tickerText');
  if (ticker && tickerIcon && tickerText) {
    let index = 0;
    window.setInterval(() => {
      index = (index + 1) % messages.length;
      gsap.to(ticker, {
        y: -8, opacity: 0, duration: 0.3, ease: 'power2.in',
        onComplete: () => {
          tickerIcon.setAttribute('href', messages[index][0]);
          tickerText.textContent = messages[index][1];
          gsap.fromTo(ticker, { y: 8, opacity: 0 }, { y: 0, opacity: 1, duration: 0.3, ease: 'power2.out' });
        }
      });
    }, 2500);
  }
})();