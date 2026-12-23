(function () {
  'use strict';

  const rangeButtons = Array.from(document.querySelectorAll('[data-range]'));
  const rangeData = {
    '7': {
      website: ['6.2k', '+9.1%'], enquiries: ['32', '+11.4%'], whatsapp: ['14', '+6.2%'],
      seo: ['8', '+12.5%'], social: ['2.1k', '+7.8%'], interactions: ['186', '+8.4%'], email: ['58%', '+2.1%'],
      line: 'M0 105C40 105 48 91 88 95S148 106 188 84 248 91 288 67 350 76 390 49 455 55 520 28',
      area: 'M0 105C40 105 48 91 88 95S148 106 188 84 248 91 288 67 350 76 390 49 455 55 520 28V120H0Z'
    },
    '30': {
      website: ['24.8k', '+14.2%'], enquiries: ['128', '+18.2%'], whatsapp: ['58', '+9.4%'],
      seo: ['21', '+24.6%'], social: ['8.6k', '+12.7%'], interactions: ['742', '+15.1%'], email: ['62%', '+5.3%'],
      line: 'M0 98C35 98 42 79 78 85S130 103 166 72 220 86 256 55 310 68 346 39 402 50 438 24 482 30 520 10',
      area: 'M0 98C35 98 42 79 78 85S130 103 166 72 220 86 256 55 310 68 346 39 402 50 438 24 482 30 520 10V120H0Z'
    },
    '90': {
      website: ['71.4k', '+22.8%'], enquiries: ['376', '+26.4%'], whatsapp: ['171', '+17.9%'],
      seo: ['46', '+31.2%'], social: ['25.3k', '+19.6%'], interactions: ['2,180', '+21.7%'], email: ['64%', '+7.4%'],
      line: 'M0 110C30 110 38 86 72 91S126 101 162 73 214 82 250 49 306 62 342 31 398 42 434 18 480 24 520 6',
      area: 'M0 110C30 110 38 86 72 91S126 101 162 73 214 82 250 49 306 62 342 31 398 42 434 18 480 24 520 6V120H0Z'
    }
  };

  function updateText(element, value) {
    if (!element) return;
    if (element.animate) {
      element.animate([{ opacity: 0, transform: 'translateY(5px)' }, { opacity: 1, transform: 'translateY(0)' }], { duration: 300, easing: 'cubic-bezier(.22,1,.36,1)' });
    }
    element.textContent = value;
  }

  rangeButtons.forEach((button) => {
    button.addEventListener('click', () => {
      const data = rangeData[button.dataset.range];
      if (!data) return;
      rangeButtons.forEach((item) => {
        const active = item === button;
        item.classList.toggle('is-active', active);
        item.setAttribute('aria-pressed', String(active));
      });
      Object.keys(data).forEach((key) => {
        if (key === 'line' || key === 'area') return;
        const value = document.querySelector(`[data-range-value="${key}"]`);
        const change = document.querySelector(`[data-range-change="${key}"]`);
        updateText(value, data[key][0]);
        updateText(change, data[key][1]);
      });
      const line = document.querySelector('.bento-line');
      const area = document.querySelector('.bento-area');
      if (line && area) {
        if (line.animate && area.animate) {
          line.animate([{ opacity: .2 }, { opacity: 1 }], { duration: 450, easing: 'ease-out' });
          area.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 550, easing: 'ease-out' });
        }
        line.setAttribute('d', data.line);
        area.setAttribute('d', data.area);
      }
    });
  });

  const motionToggle = document.querySelector('[data-motion-toggle]');
  if (motionToggle) {
    motionToggle.addEventListener('click', () => {
      const paused = document.body.classList.toggle('motion-paused');
      motionToggle.setAttribute('aria-pressed', String(paused));
      motionToggle.querySelector('span').textContent = paused ? 'Resume animation' : 'Pause animation';
      motionToggle.querySelector('use').setAttribute('href', `#${paused ? 'i-play' : 'i-pause'}`);
    });
  }
})();
