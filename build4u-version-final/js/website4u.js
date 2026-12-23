/* Website4U interactive modules: cursor-following glassy spotlights, container-transform morph cards, parallax, and lead flowchart. */
(() => {
  'use strict';

  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));
  const finePointer = window.matchMedia('(pointer: fine)');
  const isPaused = () => document.body.classList.contains('motion-paused');

  let lenisInstance = null;

  function initScrollAndTilt() {
    const gsap = window.gsap;
    if (gsap && window.ScrollTrigger) {
      gsap.registerPlugin(window.ScrollTrigger);
    }

    if (gsap && window.Lenis) {
      // No `prevent` for cover-flow tracks: vertical wheel must stay on Lenis
      // so scrolling through the case-studies section stays smooth. The
      // track's own wheel handler still intercepts horizontal deltaX, and
      // card dragging uses pointer events, which Lenis never touches.
      lenisInstance = new window.Lenis({
        duration: 1.0,
        smoothWheel: true
      });
      lenisInstance.on('scroll', () => {
        window.ScrollTrigger?.update();
      });
      gsap.ticker.add((time) => lenisInstance.raf(time * 1000));
      gsap.ticker.lagSmoothing(0);

      new MutationObserver(() => {
        if (document.body.classList.contains('drawer-open') || document.body.classList.contains('modal-open')) lenisInstance.stop();
        else lenisInstance.start();
      }).observe(document.body, { attributes: true, attributeFilter: ['class'] });

      $$('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (event) => {
          const href = link.getAttribute('href');
          const target = href && href.length > 1 ? $(href) : null;
          if (target && href !== '#contact') {
            event.preventDefault();
            lenisInstance.scrollTo(target, { offset: -78, duration: 1.05 });
          }
        });
      });
    }

    if (gsap && window.ScrollTrigger) {
      $$('[data-parallax-media] img').forEach((img) => {
        const trigger = img.closest('[data-parallax-media]');
        gsap.fromTo(
          img,
          { scale: 1.06, yPercent: -4 },
          {
            scale: 1.06,
            yPercent: 4,
            ease: 'none',
            scrollTrigger: {
              trigger,
              start: 'top bottom',
              end: 'bottom top',
              scrub: true
            }
          }
        );
      });
    }

    if (finePointer.matches) {
      $$('.w4u-tilt').forEach((card) => {
        card.addEventListener('pointermove', (event) => {
          if (isPaused() || card.closest('[data-coverflow].is-cf-ready')) return;
          const rect = card.getBoundingClientRect();
          const x = (event.clientX - rect.left) / rect.width - 0.5;
          const y = (event.clientY - rect.top) / rect.height - 0.5;
          card.style.setProperty('--rx', `${(-y * 4.2).toFixed(2)}deg`);
          card.style.setProperty('--ry', `${(x * 4.2).toFixed(2)}deg`);
        });
        card.addEventListener('pointerleave', () => {
          card.style.setProperty('--rx', '0deg');
          card.style.setProperty('--ry', '0deg');
        });
      });
    }
  }

  /* Section 01 & 02: 60fps Cursor-Following Inner & Rim Spotlight */
  function initCursorSpotlights() {
    $$('[data-spot-group]').forEach((group) => {
      const cards = $$('.w4u-spot', group);
      if (!cards.length) return;

      let rafId = 0;
      let lastX = 0;
      let lastY = 0;

      const updateSpots = () => {
        rafId = 0;
        cards.forEach((card) => {
          const rect = card.getBoundingClientRect();
          const x = lastX - rect.left;
          const y = lastY - rect.top;
          card.style.setProperty('--spot-x', `${x.toFixed(1)}px`);
          card.style.setProperty('--spot-y', `${y.toFixed(1)}px`);
          card.style.setProperty('--spot-o', '1');
        });
      };

      group.addEventListener('pointermove', (event) => {
        if (event.pointerType === 'touch') return;
        lastX = event.clientX;
        lastY = event.clientY;
        if (!rafId) rafId = window.requestAnimationFrame(updateSpots);
      });

      group.addEventListener('pointerleave', () => {
        if (rafId) {
          window.cancelAnimationFrame(rafId);
          rafId = 0;
        }
        cards.forEach((card) => card.style.setProperty('--spot-o', '0'));
      });
    });
  }

  /* Section 02: Zero-Jump 3-Card Container-Transform (Card 01 Open by Default on Desktop, Always-Open on Mobile) */
  function initMorphCards() {
    const stage = $('[data-morph]');
    if (!stage) return;

    const cards = $$('[data-morph-card]', stage);
    if (!cards.length) return;

    const isDesktopHoverMode = () => window.innerWidth >= 1025 && finePointer.matches;
    let activeCard = cards.find((card) => card.classList.contains('is-active')) || cards[0];

    const applyActive = (targetCard) => {
      if (targetCard) activeCard = targetCard;
      stage.classList.toggle('has-active', Boolean(targetCard));
      cards.forEach((card) => {
        card.classList.toggle('is-active', card === targetCard);
      });
    };

    const syncMode = () => {
      if (isDesktopHoverMode()) {
        applyActive(activeCard || cards[0]);
      } else {
        stage.classList.remove('has-active');
        cards.forEach((card) => card.classList.remove('is-active'));
      }
    };

    syncMode();
    let hoverTimer = 0;

    cards.forEach((card) => {
      card.addEventListener('pointerenter', (event) => {
        if (event.pointerType === 'touch' || !isDesktopHoverMode()) return;
        window.clearTimeout(hoverTimer);
        hoverTimer = window.setTimeout(() => {
          applyActive(card);
        }, 28);
      });

      card.addEventListener('pointerleave', () => {
        window.clearTimeout(hoverTimer);
      });

      card.addEventListener('focusin', () => {
        if (!isDesktopHoverMode()) return;
        window.clearTimeout(hoverTimer);
        applyActive(card);
      });

      card.addEventListener('click', (event) => {
        if (!isDesktopHoverMode()) return;
        if (!event.target.closest('a[href]')) applyActive(card);
      });
    });

    window.addEventListener('resize', syncMode, { passive: true });
  }

  /* Section 04: Continuous Smooth End-to-End Lead Flowchart (Zero Jumping, 60fps Sub-Pixel Wave) */
  function initHubFlow() {
    const section = $('#connected');
    if (!section) return;

    // Per-page captions: templates declare data-fc-default on #connected and
    // data-fc-step-caption on each stage node. Website4U keeps its original
    // hardcoded fallbacks so its behaviour is unchanged.
    const defaultCaption =
      section.dataset.fcDefault ||
      '<strong>Automated pipeline:</strong> Hover or tap any stage above — every website enquiry syncs to Zoho / CRM, creates a Deal and assigns your salesperson automatically.';

    const captions = [];
    $$('[data-fc-step-caption]', section).forEach((node) => {
      const idx = Number(node.dataset.fcStep);
      if (idx >= 0 && !captions[idx]) captions[idx] = node.dataset.fcStepCaption;
    });
    const fallbackCaptions = [
      '<strong>01 · SEO &amp; AI Discovery:</strong> Clean semantic HTML and structured schema help Google rank your pages and AI tools recommend your business.',
      '<strong>02 · Website Form Submit:</strong> Visitor submits your fast native enquiry form — spam-checked and tagged with exact service &amp; source page.',
      '<strong>03 · Zoho / CRM Auto-Sync:</strong> Verified enquiry syncs immediately to Zoho / CRM and creates a Contact &amp; Deal record automatically.',
      '<strong>04 · Salesperson Auto-Assign:</strong> Routing rules match service or city and assign the Deal to the right salesperson automatically.',
      '<strong>05 · Parallel Follow-Up Alerts:</strong> Instant WhatsApp/email confirmation goes to the buyer while a live alert &amp; CRM task notifies your salesperson.'
    ];
    for (let i = 0; i < fallbackCaptions.length; i++) {
      if (!captions[i]) captions[i] = fallbackCaptions[i];
    }

    const desktopNodes = $$('.w4u-fc-desktop [data-fc-step]', section);
    const allNodes = $$('[data-fc-step]', section);
    const captionEl = $('[data-fc-caption]', section);
    const packetA = $('#w4uFcPacketA', section);
    const packetB = $('#w4uFcPacketB', section);
    const wire1 = $('#w4u-fc-wire-1', section);
    const wire2 = $('#w4u-fc-wire-2', section);
    const wire3 = $('#w4u-fc-wire-3', section);
    const wire4a = $('#w4u-fc-wire-4a', section);
    const wire4b = $('#w4u-fc-wire-4b', section);

    const halosByStep = [0, 1, 2, 3, 4].map((stepIdx) =>
      desktopNodes
        .filter((n) => Number(n.dataset.fcStep) === stepIdx)
        .map((n) => $('.w4u-fc-halo', n))
        .filter(Boolean)
    );

    let inspectedStep = -1;
    let captionTimer = 0;

    const crossfadeCaption = (html) => {
      if (!captionEl || captionEl.dataset.currentHtml === html) return;
      captionEl.dataset.currentHtml = html;
      window.clearTimeout(captionTimer);
      captionEl.style.opacity = '0';
      captionTimer = window.setTimeout(() => {
        captionEl.innerHTML = html;
        captionEl.style.opacity = '1';
      }, 150);
    };

    allNodes.forEach((node) => {
      const idx = Number(node.dataset.fcStep);
      const onInspect = () => {
        inspectedStep = idx;
        crossfadeCaption(captions[idx] || defaultCaption);
      };
      const onLeave = () => {
        inspectedStep = -1;
        crossfadeCaption(defaultCaption);
      };
      node.addEventListener('pointerenter', onInspect);
      node.addEventListener('focus', onInspect);
      node.addEventListener('click', onInspect);
      node.addEventListener('pointerleave', onLeave);
      node.addEventListener('blur', onLeave);
    });

    let cachedLengths = null;
    const ensureLengths = () => {
      if (cachedLengths || !wire1 || !wire2 || !wire3 || !wire4a || !wire4b) return cachedLengths;
      try {
        const l1 = wire1.getTotalLength();
        if (l1 > 0) {
          cachedLengths = {
            w1: l1,
            w2: wire2.getTotalLength(),
            w3: wire3.getTotalLength(),
            w4a: wire4a.getTotalLength(),
            w4b: wire4b.getTotalLength()
          };
        }
      } catch (_e) {
        cachedLengths = null;
      }
      return cachedLengths;
    };

    const bellWindow = (t, start, end) => {
      if (t <= start || t >= end) return 0;
      const p = (t - start) / (end - start);
      return Math.sin(p * Math.PI);
    };

    const easeCosine = (p) => 0.5 - 0.5 * Math.cos(p * Math.PI);

    const setHalos = (vals) => {
      halosByStep.forEach((list, idx) => {
        const op = vals[idx].toFixed(3);
        list.forEach((h) => h.setAttribute('opacity', op));
      });
    };

    let visibleInViewport = true;
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(
        (entries) => {
          visibleInViewport = entries.some((e) => e.isIntersecting);
        },
        { rootMargin: '120px' }
      ).observe(section);
    }

    const CYCLE_MS = 10400;

    const renderFrame = (now) => {
      window.requestAnimationFrame(renderFrame);
      if (!visibleInViewport || document.hidden) return;

      if (isPaused() || window.innerWidth <= 980) {
        packetA?.setAttribute('opacity', '0');
        packetB?.setAttribute('opacity', '0');
        return;
      }

      if (inspectedStep >= 0) {
        packetA?.setAttribute('opacity', '0');
        packetB?.setAttribute('opacity', '0');
        setHalos([0, 1, 2, 3, 4].map((i) => (i === inspectedStep ? 0.95 : 0)));
        [wire1, wire2, wire3, wire4a, wire4b].forEach((w, i) => {
          const on = (i < 3 && i === inspectedStep - 1) || (i >= 3 && inspectedStep === 4);
          w?.setAttribute('opacity', on ? '0.9' : '0');
        });
        return;
      }

      const lens = ensureLengths();
      if (!lens || !packetA || !packetB) return;

      const t = (now % CYCLE_MS) / CYCLE_MS;

      const h0 = Math.max(bellWindow(t, 0.0, 0.16), bellWindow(t + 1, 0.96, 1.16));
      const h1 = bellWindow(t, 0.17, 0.37);
      const h2 = bellWindow(t, 0.38, 0.58);
      const h3 = bellWindow(t, 0.59, 0.79);
      const h4 = bellWindow(t, 0.81, 0.99);
      setHalos([h0, h1, h2, h3, h4]);

      const segs = [
        { start: 0.08, end: 0.23, wireA: wire1, lenA: lens.w1, wireB: null, lenB: 0 },
        { start: 0.29, end: 0.44, wireA: wire2, lenA: lens.w2, wireB: null, lenB: 0 },
        { start: 0.50, end: 0.65, wireA: wire3, lenA: lens.w3, wireB: null, lenB: 0 },
        { start: 0.71, end: 0.90, wireA: wire4a, lenA: lens.w4a, wireB: wire4b, lenB: lens.w4b }
      ];

      wire1.setAttribute('opacity', bellWindow(t, 0.08, 0.23).toFixed(3));
      wire2.setAttribute('opacity', bellWindow(t, 0.29, 0.44).toFixed(3));
      wire3.setAttribute('opacity', bellWindow(t, 0.50, 0.65).toFixed(3));
      const forkGlow = bellWindow(t, 0.71, 0.90).toFixed(3);
      wire4a.setAttribute('opacity', forkGlow);
      wire4b.setAttribute('opacity', forkGlow);

      const activeSeg = segs.find((s) => t > s.start && t < s.end);
      if (!activeSeg) {
        packetA.setAttribute('opacity', '0');
        packetB.setAttribute('opacity', '0');
      } else {
        const rawP = (t - activeSeg.start) / (activeSeg.end - activeSeg.start);
        const easedP = easeCosine(rawP);
        const orbOpacity = Math.sin(rawP * Math.PI).toFixed(3);

        const ptA = activeSeg.wireA.getPointAtLength(easedP * activeSeg.lenA);
        packetA.setAttribute('transform', `translate(${ptA.x.toFixed(2)},${ptA.y.toFixed(2)})`);
        packetA.setAttribute('opacity', orbOpacity);

        if (activeSeg.wireB) {
          const ptB = activeSeg.wireB.getPointAtLength(easedP * activeSeg.lenB);
          packetB.setAttribute('transform', `translate(${ptB.x.toFixed(2)},${ptB.y.toFixed(2)})`);
          packetB.setAttribute('opacity', orbOpacity);
        } else {
          packetB.setAttribute('opacity', '0');
        }
      }
    };

    window.requestAnimationFrame(renderFrame);
  }

  /* Expandable Case Study & Outcome Drawers (Delegated so mobile Cover Flow clones also work) */
  function initDrawers() {
    document.addEventListener('click', (event) => {
      const btn = event.target.closest('[data-case-toggle], [data-outcome-toggle]');
      if (!btn) return;
      const drawer = btn.nextElementSibling;
      if (!drawer) return;
      const open = drawer.hidden;
      drawer.hidden = !open;
      btn.setAttribute('aria-expanded', String(open));
    });
  }

  /* Unified Zero-Lag GPU Virtual Infinite 3D Cover Flow
   * - Case Studies (data-coverflow="cases"): 5-card Cover Flow on Desktop/Tablet (center sharp + 2 left & 2 right blurred)
   *   and 95% / 2.5%-left-right Cover Flow on Mobile (<= 768px), infinite in both directions.
   * - Architecture Morph (data-coverflow="morph"): 95% / 2.5%-left-right infinite Cover Flow on Mobile (<= 768px),
   *   unmounted cleanly above 768px so desktop hover-morph operates undisturbed.
   */
  function initCoverFlow() {
    const tracks = $$('[data-coverflow]');
    if (!tracks.length) return;

    const mobileMQ = window.matchMedia('(max-width: 768px)');
    const pad2 = (n) => String(n).padStart(2, '0');

    const circularDelta = (index, pos, count) => {
      const wrappedPos = ((pos % count) + count) % count;
      let d = index - wrappedPos;
      if (d > count * 0.5) d -= count;
      if (d <= -count * 0.5) d += count;
      return d;
    };

    tracks.forEach((track) => {
      const key = track.dataset.coverflow;
      const bar = key ? $(`[data-cf-bar="${key}"]`) : null;
      const prevBtn = bar ? $('[data-cf-prev]', bar) : null;
      const nextBtn = bar ? $('[data-cf-next]', bar) : null;
      const countEl = bar ? $('[data-cf-count]', bar) : null;
      const dotsWrap = bar ? $('[data-cf-dots]', bar) : null;

      const realCards = Array.from(track.children).filter((el) => el.tagName === 'ARTICLE');
      const total = realCards.length;
      if (total < 2) return;

      realCards.forEach((card, idx) => {
        card.setAttribute('data-cf-real-index', String(idx));
      });

      const getMode = () => {
        if (key === 'cases') return mobileMQ.matches ? 'mobile-95' : 'desktop-5';
        return mobileMQ.matches ? 'mobile-95' : 'off';
      };

      let mode = 'off';
      let position = 0;
      let targetPosition = 0;
      let activeRealIdx = 0;
      let stageW = 0;
      let cardW = 0;
      let step1 = 260;
      let step2 = 470;
      let renderRaf = 0;
      let springRaf = 0;
      let lastSpringTime = 0;
      let wheelSnapTimer = 0;
      let autoplayTimer = 0;
      let inViewport = false;
      let isMouseHovered = false;
      const AUTOPLAY_MS = 1500;
      const hiddenCache = new Array(total).fill(false);

      // Pointer / Touch drag state
      let isPointerDown = false;
      let activePointerId = -1;
      let dragLocked = false;
      let verticalLocked = false;
      let suppressClick = false;
      let startX = 0;
      let startY = 0;
      let startPos = 0;
      let lastX = 0;
      let lastMoveTime = 0;
      let velocityX = 0;

      const dotButtons = [];
      if (dotsWrap) {
        dotsWrap.innerHTML = '';
        for (let i = 0; i < total; i++) {
          const dot = document.createElement('button');
          dot.type = 'button';
          dot.className = `w4u-cf-dot${i === 0 ? ' is-active' : ''}`;
          dot.setAttribute('aria-label', `Go to slide ${i + 1} of ${total}`);
          dot.addEventListener('click', () => {
            if (mode === 'off') return;
            const base = Math.round(targetPosition);
            const delta = Math.round(circularDelta(i, base, total));
            animateTo(base + delta);
            resetAutoplay();
          });
          dotsWrap.appendChild(dot);
          dotButtons.push(dot);
        }
      }

      const updateHud = (realIdx) => {
        const norm = ((realIdx % total) + total) % total;
        if (norm === activeRealIdx && countEl?.dataset.synced === '1') return;
        activeRealIdx = norm;
        if (countEl) {
          countEl.textContent = `${pad2(norm + 1)} / ${pad2(total)}`;
          countEl.dataset.synced = '1';
        }
        dotButtons.forEach((dot, idx) => {
          dot.classList.toggle('is-active', idx === norm);
        });
        syncStageHeight();
      };

      let lastStageH = 0;
      const syncStageHeight = () => {
        if (mode === 'off') return;
        let targetH = 0;
        if (mode === 'desktop-5') {
          for (let i = 0; i < total; i++) {
            const h = realCards[i].offsetHeight;
            if (h > targetH) targetH = h;
          }
          targetH = targetH > 0 ? targetH + 36 : 0;
        } else {
          const activeCard = realCards[activeRealIdx] || realCards[0];
          targetH = activeCard && activeCard.offsetHeight > 0 ? activeCard.offsetHeight + 12 : 0;
        }
        // Only write when the height actually changes: repeated writes restart
        // the track's height transition and make the stage jitter while scrolling.
        if (targetH > 0 && targetH !== lastStageH) {
          lastStageH = targetH;
          track.style.setProperty('--cf-stage-h', `${targetH}px`);
        }
      };

      const measureMetrics = () => {
        if (mode === 'off') return;
        const vw = window.innerWidth || 390;
        stageW = track.clientWidth || (mode === 'mobile-95' ? vw : vw * 0.95);
        cardW =
          realCards[0].offsetWidth ||
          (mode === 'mobile-95' ? vw * 0.95 : Math.min(580, Math.max(320, vw * 0.315)));

        if (mode === 'desktop-5') {
          // Spread all 5 cards across the full 95vw desktop stage right out to the 2.5vw left/right margins
          const outerHalfCard = cardW * 0.36;
          const maxSpan = Math.max(cardW * 0.82, stageW * 0.5 - outerHalfCard);
          step2 = Math.min(cardW * 1.54, maxSpan);
          step1 = step2 * 0.54;
        }
        syncStageHeight();
      };

      const render = () => {
        renderRaf = 0;
        if (mode === 'off') return;
        if (!cardW) measureMetrics();

        let closestIdx = 0;
        let minAbs = Infinity;

        for (let i = 0; i < total; i++) {
          const card = realCards[i];
          const d = circularDelta(i, position, total);
          const abs = Math.abs(d);
          const sign = d < 0 ? -1 : 1;

          if (abs < minAbs) {
            minAbs = abs;
            closestIdx = i;
          }

          if (mode === 'desktop-5') {
            // 5 visible cards: [-2, -1, 0, +1, +2], center sharp, 2 left + 2 right slightly blurred
            if (abs >= 2.48) {
              if (!hiddenCache[i]) {
                hiddenCache[i] = true;
                card.style.opacity = '0';
                card.style.visibility = 'hidden';
                card.style.pointerEvents = 'none';
                card.classList.remove('is-cf-center');
              }
              continue;
            }
            hiddenCache[i] = false;
            const tx = abs <= 1 ? d * step1 : sign * (step1 + (abs - 1) * (step2 - step1));
            const scale = Math.max(0.68, 1 - abs * 0.115);
            const rotY = Math.max(-26, Math.min(26, -d * 13));
            const tz = -abs * 46;
            const opacity =
              abs <= 2.02
                ? 1 - abs * 0.19
                : Math.max(0, 0.616 * (1 - (abs - 2.02) / 0.46));
            const rawBlur = abs < 0.18 ? 0 : Math.min(3.4, (abs - 0.15) * 1.5);
            const qBlur = Math.round(rawBlur * 5) / 5;
            const zIndex = Math.max(1, Math.round(30 - abs * 8));

            card.style.visibility = 'visible';
            card.style.pointerEvents = 'auto';
            card.style.opacity = opacity.toFixed(3);
            card.style.zIndex = String(zIndex);
            card.style.filter = qBlur <= 0.1 ? 'none' : `blur(${qBlur.toFixed(1)}px)`;
            card.style.transform = `translate3d(calc(-50% + ${tx.toFixed(2)}px), 0, ${tz.toFixed(1)}px) rotateY(${rotY.toFixed(2)}deg) scale(${scale.toFixed(3)})`;
          } else {
            // Mobile 95% card width + 2.5% left & 2.5% right peek, zero per-frame blur reallocation
            if (abs >= 1.44) {
              if (!hiddenCache[i]) {
                hiddenCache[i] = true;
                card.style.opacity = '0';
                card.style.visibility = 'hidden';
                card.style.pointerEvents = 'none';
                card.classList.remove('is-cf-center');
              }
              continue;
            }
            hiddenCache[i] = false;
            const tx = d * (cardW * 0.918);
            const scale = Math.max(0.84, 1 - abs * 0.08);
            const rotY = Math.max(-18, Math.min(18, -d * 11));
            const opacity =
              abs <= 1.08
                ? 1 - abs * 0.2
                : Math.max(0, 0.784 * (1 - (abs - 1.08) / 0.36));
            const zIndex = Math.max(1, Math.round(20 - abs * 7));

            card.style.visibility = 'visible';
            card.style.pointerEvents = 'auto';
            card.style.opacity = opacity.toFixed(3);
            card.style.zIndex = String(zIndex);
            card.style.filter = abs < 0.42 ? 'none' : 'blur(1.2px)';
            card.style.transform = `translate3d(calc(-50% + ${tx.toFixed(2)}px), 0, 0px) rotateY(${rotY.toFixed(2)}deg) scale(${scale.toFixed(3)})`;
          }
        }

        for (let i = 0; i < total; i++) {
          if (!hiddenCache[i]) {
            realCards[i].classList.toggle('is-cf-center', i === closestIdx);
          }
        }
        updateHud(closestIdx);
      };

      const scheduleRender = () => {
        if (mode === 'off') return;
        if (!renderRaf) renderRaf = window.requestAnimationFrame(render);
      };

      const stopSpring = () => {
        if (springRaf) {
          window.cancelAnimationFrame(springRaf);
          springRaf = 0;
        }
      };

      const springTick = (now) => {
        if (mode === 'off' || isPointerDown) {
          springRaf = 0;
          return;
        }
        const dt = Math.min(34, Math.max(8, now - (lastSpringTime || now - 16)));
        lastSpringTime = now;
        const diff = targetPosition - position;

        if (Math.abs(diff) < 0.0014) {
          position = targetPosition;
          springRaf = 0;
          render();
          return;
        }

        const alpha = 1 - Math.pow(0.00035, dt / 1000);
        position += diff * alpha;
        render();
        springRaf = window.requestAnimationFrame(springTick);
      };

      const startSpring = () => {
        if (mode === 'off') return;
        if (!springRaf) {
          lastSpringTime = performance.now();
          springRaf = window.requestAnimationFrame(springTick);
        }
      };

      const animateTo = (nextTarget) => {
        if (mode === 'off') return;
        targetPosition = nextTarget;
        startSpring();
      };

      const hasOpenActiveDrawer = () => {
        const activeCard = realCards[activeRealIdx];
        return Boolean(activeCard?.querySelector('[data-case-toggle][aria-expanded="true"]'));
      };

      const stopAutoplay = () => {
        if (autoplayTimer) {
          window.clearInterval(autoplayTimer);
          autoplayTimer = 0;
        }
      };

      const canAutoplay = () =>
        mode !== 'off' &&
        inViewport &&
        !document.hidden &&
        !isPointerDown &&
        !isMouseHovered &&
        !isPaused() &&
        !hasOpenActiveDrawer();

      const syncAutoplay = () => {
        if (!canAutoplay()) {
          stopAutoplay();
          return;
        }
        if (!autoplayTimer) {
          autoplayTimer = window.setInterval(() => {
            if (!canAutoplay()) {
              stopAutoplay();
              return;
            }
            animateTo(Math.round(targetPosition) + 1);
          }, AUTOPLAY_MS);
        }
      };

      const resetAutoplay = () => {
        stopAutoplay();
        syncAutoplay();
      };

      const mountMode = (nextMode) => {
        const prevMode = mode;
        mode = nextMode;
        hiddenCache.fill(false);

        if (mode === 'off') {
          stopAutoplay();
          stopSpring();
          if (renderRaf) {
            window.cancelAnimationFrame(renderRaf);
            renderRaf = 0;
          }
          track.classList.remove('is-cf-ready', 'is-cf-dragging');
          track.style.removeProperty('--cf-stage-h');
          realCards.forEach((card) => {
            card.classList.remove('is-cf-center');
            card.style.removeProperty('transform');
            card.style.removeProperty('opacity');
            card.style.removeProperty('filter');
            card.style.removeProperty('z-index');
            card.style.removeProperty('visibility');
            card.style.removeProperty('pointer-events');
          });
          return;
        }

        track.classList.add('is-cf-ready');
        if (prevMode === 'off') {
          position = Math.round(position);
          targetPosition = position;
        }
        if (countEl) countEl.dataset.synced = '0';

        window.requestAnimationFrame(() => {
          if (mode === 'off') return;
          measureMetrics();
          render();
          syncAutoplay();
        });
      };

      const syncViewportMode = () => {
        const desired = getMode();
        if (desired !== mode) {
          mountMode(desired);
        } else if (mode !== 'off') {
          measureMetrics();
          scheduleRender();
        }
      };

      // Prevent native image drag ghosting inside Cover Flow cards
      track.addEventListener('dragstart', (event) => {
        if (mode !== 'off') event.preventDefault();
      });

      // Prevent mobile WebView touch hijack once horizontal swipe is locked
      track.addEventListener(
        'touchmove',
        (event) => {
          if (mode !== 'off' && dragLocked && event.cancelable) {
            event.preventDefault();
          }
        },
        { passive: false }
      );

      track.addEventListener('pointerdown', (event) => {
        if (mode === 'off') return;
        if (event.pointerType === 'mouse' && event.button !== 0) return;

        stopAutoplay();
        stopSpring();
        isPointerDown = true;
        activePointerId = event.pointerId;
        dragLocked = false;
        verticalLocked = false;
        suppressClick = false;
        startX = event.clientX;
        startY = event.clientY;
        lastX = event.clientX;
        lastMoveTime = performance.now();
        velocityX = 0;
        targetPosition = position;
        startPos = position;
      });

      window.addEventListener(
        'pointermove',
        (event) => {
          if (!isPointerDown || event.pointerId !== activePointerId || mode === 'off' || verticalLocked) return;

          const dx = event.clientX - startX;
          const dy = event.clientY - startY;

          if (!dragLocked) {
            if (Math.abs(dy) > Math.abs(dx) * 1.15 && Math.abs(dy) > 5) {
              verticalLocked = true;
              isPointerDown = false;
              return;
            }
            if (Math.abs(dx) > 4) {
              dragLocked = true;
              suppressClick = true;
              track.classList.add('is-cf-dragging');
            } else {
              return;
            }
          }

          const now = performance.now();
          const dt = Math.max(1, now - lastMoveTime);
          const instVx = (event.clientX - lastX) / dt;
          velocityX = velocityX * 0.35 + instVx * 0.65;
          lastX = event.clientX;
          lastMoveTime = now;

          const dragSpan =
            mode === 'mobile-95' ? Math.max(175, cardW * 0.62) : Math.max(165, step1 * 0.95);
          position = startPos - dx / dragSpan;
          targetPosition = position;
          scheduleRender();
        },
        { passive: true }
      );

      const finishPointer = (event) => {
        if (!isPointerDown || event.pointerId !== activePointerId) return;
        isPointerDown = false;
        track.classList.remove('is-cf-dragging');

        if (!dragLocked || mode === 'off') {
          syncAutoplay();
          return;
        }
        dragLocked = false;

        const dx = event.clientX - startX;
        const stale = performance.now() - lastMoveTime > 90;
        const releaseVx = stale ? 0 : velocityX;
        const dragSpan =
          mode === 'mobile-95' ? Math.max(175, cardW * 0.62) : Math.max(165, step1 * 0.95);
        const maxJump = mode === 'mobile-95' ? 2 : 3;
        const momentum = Math.max(-maxJump, Math.min(maxJump, -(releaseVx * 185) / dragSpan));
        let snapped = Math.round(position + momentum);
        const startRound = Math.round(startPos);

        // Instant response on light thumb flick or short swipe so revealing the 2nd card never lags
        if (snapped === startRound && (Math.abs(dx) > 20 || Math.abs(releaseVx) > 0.13)) {
          snapped = startRound + (dx < 0 ? 1 : -1);
        }

        animateTo(snapped);
        resetAutoplay();
        window.setTimeout(() => {
          suppressClick = false;
        }, 60);
      };

      window.addEventListener('pointerup', finishPointer, { passive: true });
      window.addEventListener('pointercancel', finishPointer, { passive: true });

      // Suppress ghost clicks after drag; tap/click any side card to glide it smoothly to center
      track.addEventListener(
        'click',
        (event) => {
          if (mode === 'off') return;
          if (suppressClick) {
            event.preventDefault();
            event.stopPropagation();
            suppressClick = false;
            return;
          }
          const card = event.target.closest('article');
          if (!card || !track.contains(card)) return;
          if (!card.classList.contains('is-cf-center')) {
            event.preventDefault();
            event.stopPropagation();
            const cardIdx = Number(card.getAttribute('data-cf-real-index') || 0);
            const delta = circularDelta(cardIdx, position, total);
            animateTo(Math.round(position + delta));
            resetAutoplay();
          } else {
            window.requestAnimationFrame(syncAutoplay);
          }
        },
        true
      );

      // Pause autoplay only during fine-mouse hover (never sticky on touch)
      const onHoverEnter = (event) => {
        if (event.pointerType === 'mouse') {
          isMouseHovered = true;
          stopAutoplay();
        }
      };
      const onHoverLeave = (event) => {
        if (event.pointerType === 'mouse') {
          isMouseHovered = false;
          resetAutoplay();
        }
      };
      track.addEventListener('pointerenter', onHoverEnter);
      track.addEventListener('pointerleave', onHoverLeave);
      bar?.addEventListener('pointerenter', onHoverEnter);
      bar?.addEventListener('pointerleave', onHoverLeave);

      // Horizontal trackpad wheel scrubbing
      track.addEventListener(
        'wheel',
        (event) => {
          if (mode === 'off') return;
          if (Math.abs(event.deltaX) <= Math.abs(event.deltaY) || Math.abs(event.deltaX) < 3) return;
          event.preventDefault();
          stopAutoplay();
          const span = mode === 'mobile-95' ? Math.max(200, cardW * 0.75) : Math.max(210, step1 * 1.1);
          targetPosition += event.deltaX / span;
          startSpring();
          window.clearTimeout(wheelSnapTimer);
          wheelSnapTimer = window.setTimeout(() => {
            animateTo(Math.round(targetPosition));
            resetAutoplay();
          }, 130);
        },
        { passive: false }
      );

      prevBtn?.addEventListener('click', () => {
        if (mode === 'off') return;
        animateTo(Math.round(targetPosition) - 1);
        resetAutoplay();
      });

      nextBtn?.addEventListener('click', () => {
        if (mode === 'off') return;
        animateTo(Math.round(targetPosition) + 1);
        resetAutoplay();
      });

      document.addEventListener('visibilitychange', syncAutoplay);

      // Keep stage height synced when drawers expand or cards resize
      if ('ResizeObserver' in window) {
        const ro = new ResizeObserver(() => {
          if (mode !== 'off') syncStageHeight();
        });
        realCards.forEach((card) => ro.observe(card));
      }

      if ('IntersectionObserver' in window) {
        let wasInViewport = false;
        new IntersectionObserver(
          (entries) => {
            for (const entry of entries) {
              inViewport = entry.isIntersecting && entry.intersectionRatio >= 0.15;
            }
            // Re-measure only when entering the viewport, not on every
            // threshold crossing while scrolling through the section.
            if (inViewport && !wasInViewport && mode !== 'off') {
              measureMetrics();
              scheduleRender();
            }
            wasInViewport = inViewport;
            syncAutoplay();
          },
          { threshold: [0, 0.15, 0.35] }
        ).observe(track);
      } else {
        inViewport = true;
        syncAutoplay();
      }

      if (typeof mobileMQ.addEventListener === 'function') {
        mobileMQ.addEventListener('change', syncViewportMode);
      }
      // Coalesce resize bursts (mobile address-bar show/hide fires several)
      // into a single rAF so the stage is not re-measured mid-scroll.
      let resizeRaf = 0;
      window.addEventListener(
        'resize',
        () => {
          if (resizeRaf) return;
          resizeRaf = window.requestAnimationFrame(() => {
            resizeRaf = 0;
            syncViewportMode();
          });
        },
        { passive: true }
      );
      window.addEventListener(
        'load',
        () => {
          if (mode !== 'off') {
            measureMetrics();
            render();
          }
        },
        { once: true }
      );

      syncViewportMode();
    });
  }

  /* Standards Card Checklist Toggles */
  function initStandardsCards() {
    const section = $('#device-lab');
    if (!section) return;

    $$('[data-std-card]', section).forEach((card) => {
      const btn = $('[data-std-btn]', card);
      const list = $('.w4u-std-list', card);
      if (!btn || !list) return;

      btn.addEventListener('click', () => {
        const open = list.hidden;
        list.hidden = !open;
        btn.setAttribute('aria-expanded', String(open));
        btn.textContent = open ? 'Hide standard' : 'View standard';
      });
    });
  }

  /* Interactive Project Scope Planner */
  function initScopeBuilder() {
    const planner = $('#scope-planner');
    if (!planner) return;

    const baseOut = $('[data-scope-base-out]', planner);
    const listOut = $('[data-scope-list]', planner);
    const waLink = $('[data-scope-wa]', planner);

    let foundation = 'Business Website';
    const addons = new Set(['Native CRM Lead Sync', 'WhatsApp Hand-off']);

    const updateBrief = () => {
      if (baseOut) baseOut.textContent = foundation;
      const items = ['Mobile-first responsive architecture', ...Array.from(addons)];
      if (listOut) {
        listOut.innerHTML = items
          .map((item) => `<li><svg aria-hidden="true"><use href="#i-check"/></svg>${item}</li>`)
          .join('');
      }
      if (waLink) {
        const msg = [
          "Hello Build4U team, I'd like a scoped Website4U proposal.",
          `Foundation: ${foundation}`,
          `Capabilities: ${addons.size ? Array.from(addons).join(', ') : 'Core website setup'}`
        ].join('\n');
        waLink.setAttribute('href', `https://wa.me/917007607191?text=${encodeURIComponent(msg)}`);
      }
    };

    $$('[data-scope-base]', planner).forEach((btn) => {
      btn.addEventListener('click', () => {
        foundation = btn.dataset.scopeBase;
        $$('[data-scope-base]', planner).forEach((item) => {
          const on = item === btn;
          item.classList.toggle('is-selected', on);
          item.setAttribute('aria-pressed', String(on));
        });
        updateBrief();
      });
    });

    $$('[data-scope-addon]', planner).forEach((btn) => {
      btn.addEventListener('click', () => {
        const val = btn.dataset.scopeAddon;
        const on = !addons.has(val);
        if (on) addons.add(val);
        else addons.delete(val);
        btn.classList.toggle('is-selected', on);
        btn.setAttribute('aria-pressed', String(on));
        updateBrief();
      });
    });
  }

  /* Filterable FAQ Glossary */
  function initKnowledgeDeck() {
    const section = $('#faq');
    if (!section) return;

    const faqs = $$('[data-faq-list] .faq', section);
    const filters = $$('[data-faq-cat]', section);

    const setFaqOpen = (targetItem, open) => {
      faqs.forEach((faq) => {
        const trigger = $('.faq-q', faq);
        const answer = $('.faq-a', faq);
        const active = faq === targetItem && open;
        faq.classList.toggle('open', active);
        trigger?.setAttribute('aria-expanded', String(active));
        if (answer) {
          answer.setAttribute('aria-hidden', String(!active));
          answer.inert = !active;
        }
      });
    };

    section.addEventListener(
      'click',
      (event) => {
        const btn = event.target.closest('.faq-q');
        if (!btn || !section.contains(btn)) return;
        event.stopPropagation();
        const item = btn.closest('.faq');
        setFaqOpen(item, !item.classList.contains('open'));
      },
      true
    );

    filters.forEach((filter) => {
      filter.addEventListener('click', () => {
        const cat = filter.dataset.faqCat;
        filters.forEach((item) => {
          const on = item === filter;
          item.classList.toggle('is-active', on);
          item.setAttribute('aria-selected', String(on));
        });

        let firstVisible = null;
        faqs.forEach((faq) => {
          const match = cat === 'all' || faq.dataset.cat === cat;
          faq.hidden = !match;
          if (match && !firstVisible) firstVisible = faq;
        });

        if (firstVisible && !faqs.some((f) => !f.hidden && f.classList.contains('open'))) {
          setFaqOpen(firstVisible, true);
        }
      });
    });
  }

  function init() {
    initScrollAndTilt();
    initCursorSpotlights();
    initMorphCards();
    initCoverFlow();
    initHubFlow();
    initDrawers();
    initStandardsCards();
    initScopeBuilder();
    initKnowledgeDeck();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
  } else {
    init();
  }
})();
