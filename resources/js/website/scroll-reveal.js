/**
 * MENU — Ultra-Light Native IntersectionObserver Content Reveal
 * - Releases GPU `will-change` immediately after reveal completes (saves huge VRAM on 2GB devices!)
 */
export function initScrollReveal() {
  const elements = Array.from(document.querySelectorAll('[data-reveal]'));
  if (!elements.length) return;

  elements.forEach((el) => {
    const delay = el.getAttribute('data-delay');
    const duration = el.getAttribute('data-duration');
    if (delay) el.style.setProperty('--reveal-delay', `${Math.min(parseInt(delay, 10) || 0, 240)}ms`);
    if (duration) el.style.setProperty('--reveal-duration', `${duration}ms`);
  });

  function reveal(el, observer) {
    if (el.classList.contains('is-revealed')) return;
    el.classList.add('is-revealed');
    if (observer) observer.unobserve(el);
    // Drop compositor layer promotion once transition finishes so 2GB devices reclaim layer VRAM!
    setTimeout(() => {
      el.style.willChange = 'auto';
    }, 950);
  }

  function startObserver() {
    if (!('IntersectionObserver' in window)) {
      elements.forEach((el) => reveal(el, null));
      return;
    }

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          reveal(entry.target, observer);
        }
      });
    }, {
      root: null,
      rootMargin: '0px 0px -6% 0px',
      threshold: 0.01,
    });

    elements.forEach((el) => observer.observe(el));

    // Bottom-of-page safety net
    let ticking = false;
    window.addEventListener('scroll', () => {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(() => {
        ticking = false;
        const vh = window.innerHeight || document.documentElement.clientHeight;
        const scrollY = window.scrollY || 0;
        const docH = Math.max(document.body.scrollHeight, document.documentElement.scrollHeight);
        if (docH - (scrollY + vh) < 120) {
          elements.forEach((el) => reveal(el, observer));
        }
      });
    }, { passive: true });
  }

  if (window.__menu_preloader_done) {
    startObserver();
  } else {
    window.addEventListener('menu_preloader_done', startObserver, { once: true });
    setTimeout(startObserver, 950);
  }
}
