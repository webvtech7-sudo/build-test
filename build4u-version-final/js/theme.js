/* Build4U native theme interactions. No framework or build step required. */
(() => {
  'use strict';
  const $ = (selector, scope = document) => scope.querySelector(selector);
  const $$ = (selector, scope = document) => Array.from(scope.querySelectorAll(selector));

  function clearLegacyThemePreference() {
    document.documentElement.setAttribute('data-theme', 'light');
    try { localStorage.removeItem('build4u-theme'); } catch (error) {}
  }
  function initDesktopMenu() {
    const desktopMq = window.matchMedia('(min-width: 961px)');
    $$('[data-services-menu]').forEach((menu) => {
      const trigger = $('[data-menu-trigger]', menu), panel = document.getElementById(trigger?.getAttribute('aria-controls') || '');
      const header = menu.closest('.site-header');
      if (!trigger || !panel || !header) return;
      let dismissed = false, closeTimer, hoverOpenedAt = 0;
      const setOpen = (open) => {
        clearTimeout(closeTimer);
        menu.classList.toggle('is-open', open);
        panel.classList.toggle('is-open', open);
        header.classList.toggle('menu-open', !!$('.nav-dd.is-open', header));
        trigger.setAttribute('aria-expanded', String(open));
        panel.setAttribute('aria-hidden', String(!open));
        panel.inert = !open;
      };
      const scheduleClose = () => {
        clearTimeout(closeTimer);
        closeTimer = setTimeout(() => {
          if (!menu.matches(':hover') && !panel.matches(':hover') && !menu.contains(document.activeElement) && !panel.contains(document.activeElement)) setOpen(false);
        }, 180);
      };
      setOpen(false);
      /* Touch & click toggle: opens/closes the mega menu instead of navigating straight away */
      trigger.addEventListener('click', (event) => {
        if (!desktopMq.matches) return;
        event.preventDefault();
        dismissed = false;
        menu.classList.remove('is-dismissed');
        panel.classList.remove('is-dismissed');
        const isOpen = menu.classList.contains('is-open');
        if (isOpen && performance.now() - hoverOpenedAt < 420) {
          setOpen(true);
          return;
        }
        hoverOpenedAt = 0;
        setOpen(!isOpen);
      });
      [menu, panel].forEach((area) => {
        area.addEventListener('pointerenter', (event) => {
          if (event.pointerType !== 'mouse' || !desktopMq.matches || dismissed) return;
          clearTimeout(closeTimer);
          menu.classList.remove('is-dismissed');
          panel.classList.remove('is-dismissed');
          if (!menu.classList.contains('is-open')) hoverOpenedAt = performance.now();
          setOpen(true);
        });
        area.addEventListener('pointerleave', (event) => {
          if (event.pointerType !== 'mouse') return;
          if (!menu.contains(document.activeElement) && !panel.contains(document.activeElement)) {
            dismissed = false;
            menu.classList.remove('is-dismissed');
            panel.classList.remove('is-dismissed');
          }
          scheduleClose();
        });
        area.addEventListener('focusout', (event) => {
          if (!menu.contains(event.relatedTarget) && !panel.contains(event.relatedTarget)) scheduleClose();
        });
      });
      panel.addEventListener('click', (event) => {
        if (event.target.closest('a[href]')) setOpen(false);
      });
      document.addEventListener('pointerdown', (event) => {
        if (!menu.classList.contains('is-open')) return;
        if (!menu.contains(event.target) && !panel.contains(event.target)) setOpen(false);
      });
      trigger.addEventListener('keydown', (event) => {
        const links = $$('a[href], button:not([disabled])', panel);
        if (event.key === 'ArrowDown' && desktopMq.matches) {
          event.preventDefault();
          if (!menu.classList.contains('is-open')) setOpen(true);
          if (links.length) links[0].focus({ preventScroll: true });
        } else if (event.key === 'Tab' && !event.shiftKey && menu.classList.contains('is-open') && links.length) {
          event.preventDefault(); links[0].focus({ preventScroll: true });
        } else if (event.key === 'ArrowUp' && menu.classList.contains('is-open') && links.length) {
          event.preventDefault(); links[links.length - 1].focus({ preventScroll: true });
        }
      });
      panel.addEventListener('keydown', (event) => {
        if (event.key !== 'Tab') return;
        const links = $$('a[href], button:not([disabled])', panel);
        if (event.shiftKey && document.activeElement === links[0]) { event.preventDefault(); trigger.focus({ preventScroll: true }); }
        else if (!event.shiftKey && document.activeElement === links[links.length - 1]) {
          const next = menu.nextElementSibling?.matches('a, button') ? menu.nextElementSibling : $('.nav-actions a, .nav-actions button', header);
          if (next) { event.preventDefault(); next.focus({ preventScroll: true }); }
        }
      });
      document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !menu.classList.contains('is-open')) return;
        const panelHadFocus = panel.contains(document.activeElement);
        dismissed = true; menu.classList.add('is-dismissed'); panel.classList.add('is-dismissed'); setOpen(false);
        if (panelHadFocus) trigger.focus({ preventScroll: true });
      });
      trigger.addEventListener('blur', () => { if (!panel.contains(document.activeElement)) { dismissed = false; menu.classList.remove('is-dismissed'); panel.classList.remove('is-dismissed'); } });
      window.addEventListener('resize', () => { if (!desktopMq.matches) setOpen(false); }, { passive: true });
    });
  }
  function initDrawer() {
    const drawer = $('.drawer'), backdrop = $('.drawer-backdrop');
    const openButton = $('.site-header .icon-btn[aria-label="Open menu"]');
    const closeButton = $('.drawer .icon-btn[aria-label="Close menu"]');
    if (!drawer || !backdrop || !openButton) return;
    drawer.inert = true;
    const close = () => {
      if (!drawer.classList.contains('open')) return;
      drawer.classList.remove('open'); backdrop.classList.remove('show');
      drawer.setAttribute('aria-hidden', 'true'); drawer.inert = true; openButton.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('drawer-open'); openButton.focus({ preventScroll: true });
    };
    const open = () => {
      drawer.inert = false; drawer.classList.add('open'); backdrop.classList.add('show');
      drawer.setAttribute('aria-hidden', 'false'); openButton.setAttribute('aria-expanded', 'true');
      document.body.classList.add('drawer-open'); closeButton?.focus({ preventScroll: true });
    };
    openButton.addEventListener('click', open);
    closeButton?.addEventListener('click', close);
    backdrop.addEventListener('click', close);
    drawer.addEventListener('click', (event) => { if (event.target.closest('a')) close(); });
    document.addEventListener('keydown', (event) => {
      if (!drawer.classList.contains('open')) return;
      if (event.key === 'Escape') close();
      if (event.key === 'Tab') {
        const focusable = $$('button, a[href]', drawer).filter((item) => !item.disabled);
        const first = focusable[0], last = focusable[focusable.length - 1];
        if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last?.focus(); }
        else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first?.focus(); }
      }
    });
  }
  function initFaqs() {
    $$('.faq-q').forEach((button) => button.addEventListener('click', () => {
      const item = button.closest('.faq'), isOpen = item?.classList.toggle('open') || false;
      button.setAttribute('aria-expanded', String(isOpen));
    }));
  }
  function initScrollEffects() {
    const header = $('.site-header'), progress = $('.scroll-progress'), topButton = $('.bar-top');
    let lastY = 0;
    const setTopVisible = (visible) => {
      if (!topButton) return;
      topButton.classList.toggle('is-visible', visible);
      topButton.setAttribute('aria-hidden', visible ? 'false' : 'true');
      topButton.inert = !visible;
    };
    setTopVisible(false);
    const update = () => {
      const y = Math.max(0, window.scrollY || 0);
      lastY = y;
      header?.classList.toggle('scrolled', y > 24);
      const max = document.documentElement.scrollHeight - window.innerHeight;
      if (progress) progress.style.transform = 'scaleX(' + (max > 0 ? Math.min(1, y / max) : 0) + ')';
      setTopVisible(max > 0 && y >= 320);
    };
    window.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update, { passive: true });
    window.addEventListener('pageshow', update);
    topButton?.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    update();
    const items = $$('.reveal, [data-reveal]');
    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver((entries) => entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible', 'in');
          observer.unobserve(entry.target);
        }
      }), { threshold: 0.12 });
      items.forEach((item) => observer.observe(item));
    } else items.forEach((item) => item.classList.add('visible', 'in'));
  }
  function initModal() {
    const modal = $('.modal-bg');
    if (!modal) return;
    let previousFocus = null;
    const close = () => {
      if (!modal.classList.contains('open')) return;
      modal.classList.remove('show', 'open'); modal.setAttribute('aria-hidden', 'true'); modal.inert = true;
      document.body.classList.remove('modal-open'); previousFocus?.focus({ preventScroll: true });
    };
    modal.inert = true;
    const open = (trigger) => {
      previousFocus = trigger;
      modal.classList.add('show', 'open');
      modal.setAttribute('aria-hidden', 'false');
      modal.inert = false;
      document.body.classList.add('modal-open');
      $('.modal-x', modal)?.focus({ preventScroll: true });
    };
    $$('.modal-x', modal).forEach((button) => button.addEventListener('click', close));
    modal.addEventListener('click', (event) => { if (event.target === modal) close(); });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') close();
      if (event.key === 'Tab' && modal.classList.contains('open')) {
        const focusable = $$('button, input, select, a[href]', modal).filter((item) => !item.disabled);
        const first = focusable[0], last = focusable[focusable.length - 1];
        if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last?.focus(); }
        else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first?.focus(); }
      }
    });
    $$('a[href="#contact"]').forEach((link) => link.addEventListener('click', (event) => {
      event.preventDefault();
      open(link);
    }));
    $$('.nav-cta-desktop, .hero-ctas .btn, .center-cta .btn, .btn-primary').forEach((button) => {
      if (button.closest('.modal-bg') || button.matches('a') || button.type === 'submit') return;
      button.addEventListener('click', () => open(button));
    });
    $('form', modal)?.addEventListener('submit', (event) => {
      event.preventDefault();
      const name = $('#cname', modal)?.value.trim() || '';
      const phone = $('#cphone', modal)?.value.trim() || '';
      const service = $('#cservice', modal)?.value || 'Not sure yet';
      const message = "Hello Build4U team, I'd like a consultation.\nName: " + name + "\nPhone: " + phone + "\nInterested in: " + service;
      window.open('https://wa.me/917007607191?text=' + encodeURIComponent(message), '_blank', 'noopener,noreferrer');
      close();
    });
  }
  function initIndustries() {
    $$('[data-industries]').forEach((section) => {
      const filters = $$('[data-industry-filter]', section), cards = $$('[data-industry-card]', section);
      const announcement = $('[data-industry-results]', section);
      filters.forEach((button) => button.addEventListener('click', () => {
        const selected = button.getAttribute('data-industry-filter');
        filters.forEach((filter) => filter.setAttribute('aria-pressed', String(filter === button)));
        cards.forEach((card) => {
          const match = selected === 'all' || card.getAttribute('data-category') === selected;
          card.hidden = !match;
        });
        if (announcement) announcement.textContent = selected === 'all' ? 'All industries shown.' : button.textContent.trim() + ' shown.';
      }));
    });
  }
  function initContactForm() {
    const form = $('.form-card'); if (!form) return;
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      const value = (selector) => $(selector, form)?.value.trim() || '';
      const lines = ["Hello Build4U team, I'd like a consultation.",
        'Name: ' + value('#c-name'), value('#c-business') && 'Business: ' + value('#c-business'),
        value('#c-industry') && 'Industry: ' + value('#c-industry'),
        'Phone: ' + value('#c-phone'), value('#c-email') && 'Email: ' + value('#c-email'),
        'Interested in: ' + (value('#c-service') || 'Not sure yet'),
        'Preferred contact: ' + (value('#c-method') || 'WhatsApp'),
        value('#c-message') && 'Message: ' + value('#c-message')].filter(Boolean).join('\n');
      window.open('https://wa.me/917007607191?text=' + encodeURIComponent(lines), '_blank', 'noopener,noreferrer');
    });
  }
  function initNewsletter() {
    $$('.news-form, .news form').forEach((form) => form.addEventListener('submit', (event) => {
      event.preventDefault();
      const email = $('input[type="email"]', form)?.value.trim(); if (!email) return;
      const message = 'Please add this email to the Build4U newsletter: ' + email;
      window.open('https://wa.me/917007607191?text=' + encodeURIComponent(message), '_blank', 'noopener,noreferrer');
    }));
  }
  function initStackDeckOffsets() {
    const sections = $$('#main.b4u-final-content .stack-deck > .service-section');
    if (!sections.length) return;
    const desktopMq = window.matchMedia('(min-width: 1101px)');
    const updateOffsets = () => {
      if (!desktopMq.matches) {
        sections.forEach((sec) => {
          sec.style.removeProperty('--stack-top');
          sec.style.removeProperty('--stack-base-top');
        });
        return;
      }
      const adminOffset = document.body.classList.contains('admin-bar') ? 32 : 0;
      const vh = window.innerHeight || document.documentElement.clientHeight || 800;
      sections.forEach((sec, idx) => {
        const baseTop = 92 + adminOffset + idx * 12;
        sec.style.setProperty('--stack-base-top', baseTop + 'px');
        const h = sec.offsetHeight;
        /* If section is taller than viewport below baseTop, let it scroll to its full bottom before pinning */
        const fitTop = vh - h;
        const stickyTop = Math.min(baseTop, fitTop);
        sec.style.setProperty('--stack-top', Math.round(stickyTop) + 'px');
      });
    };
    updateOffsets();
    window.addEventListener('resize', updateOffsets, { passive: true });
    window.addEventListener('load', updateOffsets, { once: true });
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(updateOffsets).catch(() => {});
    }
    if ('ResizeObserver' in window) {
      const ro = new ResizeObserver(updateOffsets);
      sections.forEach((sec) => ro.observe(sec));
    }
  }
  function init() { clearLegacyThemePreference(); initDesktopMenu(); initDrawer(); initFaqs(); initScrollEffects(); initStackDeckOffsets(); initModal(); initIndustries(); initContactForm(); initNewsletter(); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
  else init();
})();
