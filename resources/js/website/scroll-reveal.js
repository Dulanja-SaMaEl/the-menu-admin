/**
 * MENU — Crisp, Refined Content Reveal Engine
 * - Uses native IntersectionObserver (zero scroll-event jank!)
 * - Reveals cleanly once when entering bottom 88% of viewport so content NEVER
 *   flashes blank or disappears when reading/scrolling back up.
 */
export function initScrollReveal() {
  const elements = Array.from(document.querySelectorAll('[data-reveal]'));
  if (!elements.length) return;

  elements.forEach((el) => {
    const delay = el.getAttribute('data-delay');
    const duration = el.getAttribute('data-duration');
    if (delay) el.style.setProperty('--reveal-delay', `${Math.min(parseInt(delay, 10) || 0, 260)}ms`);
    if (duration) el.style.setProperty('--reveal-duration', `${duration}ms`);
  });

  function startObserver() {
    if (!('IntersectionObserver' in window)) {
      elements.forEach((el) => el.classList.add('is-revealed'));
      return;
    }

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-revealed');
          observer.unobserve(entry.target);
        }
      });
    }, {
      root: null,
      rootMargin: '0px 0px -8% 0px',
      threshold: 0.01,
    });

    elements.forEach((el) => observer.observe(el));

    // Bottom-of-page & fast-scroll safety net
    window.addEventListener('scroll', () => {
      const vh = window.innerHeight || document.documentElement.clientHeight;
      const scrollY = window.scrollY || 0;
      const docH = Math.max(document.body.scrollHeight, document.documentElement.scrollHeight);
      if (docH - (scrollY + vh) < 120) {
        elements.forEach((el) => {
          if (!el.classList.contains('is-revealed')) {
            el.classList.add('is-revealed');
            observer.unobserve(el);
          }
        });
      }
    }, { passive: true });
  }

  if (window.__menu_preloader_done) {
    startObserver();
  } else {
    window.addEventListener('menu_preloader_done', startObserver, { once: true });
    setTimeout(startObserver, 1100);
  }
}
