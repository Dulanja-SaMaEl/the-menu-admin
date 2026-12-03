/**
 * MENU — The Monolith Bidirectional 3D ScrollReveal Engine
 * - Mirrors Monolith's exact viewport trigger discipline:
 *   PC triggers cleanly inside the active 75% viewing zone so you WATCH
 *   the bold 3D card-lift, card-flip, split-mask, and curtain-expand animations play!
 * - Bidirectional: resets gracefully when scrolled back below viewport
 *   (unless `data-reveal-once="true"` is set) so scrolling up & down stays alive!
 * - Bottom-of-page guarantee: elements near page footer always reveal completely.
 */
export function initScrollReveal() {
  const elements = Array.from(document.querySelectorAll('[data-reveal]'));
  if (!elements.length) return;

  elements.forEach((el) => {
    const delay = el.getAttribute('data-delay');
    const duration = el.getAttribute('data-duration');
    if (delay) el.style.setProperty('--reveal-delay', `${delay}ms`);
    if (duration) el.style.setProperty('--reveal-duration', `${duration}ms`);
  });

  let ticking = false;

  function evaluateAll() {
    const vh = window.innerHeight || document.documentElement.clientHeight;
    const vw = window.innerWidth || document.documentElement.clientWidth;
    const scrollY = window.scrollY || window.pageYOffset || 0;
    const docHeight = Math.max(document.body.scrollHeight, document.documentElement.scrollHeight);
    const remainingScroll = Math.max(0, docHeight - (scrollY + vh));

    const baseTriggerRatio = vw >= 768 ? 0.78 : 0.88;
    let triggerLine = vh * baseTriggerRatio;

    // Smoothly expand trigger line down to viewport floor as user nears page bottom
    if (remainingScroll < 320) {
      const bottomFactor = 1 - remainingScroll / 320;
      triggerLine = triggerLine + (vh - 10 - triggerLine) * bottomFactor;
    }

    elements.forEach((el) => {
      const rect = el.getBoundingClientRect();
      const once = el.getAttribute('data-reveal-once') === 'true';
      const alreadyRevealed = el.classList.contains('is-revealed');

      const entryOffset = vw >= 768 ? Math.min(rect.height * 0.14, 48) : 0;
      const inView = (rect.top + entryOffset <= triggerLine && rect.bottom >= 20) || remainingScroll < 60;

      if (inView) {
        if (!alreadyRevealed) {
          el.classList.remove('is-resetting');
          el.classList.add('is-revealed');
        }
      } else if (!once && alreadyRevealed && rect.top >= vh * 0.96) {
        // Bidirectional Monolith reset when scrolled back above the element
        el.classList.add('is-resetting');
        el.classList.remove('is-revealed');
      }
    });
  }

  function requestEval() {
    if (!ticking) {
      ticking = true;
      requestAnimationFrame(() => {
        ticking = false;
        evaluateAll();
      });
    }
  }

  function cascadeEvaluate() {
    requestEval();
    [80, 240, 520, 950].forEach((ms) => setTimeout(evaluateAll, ms));
  }

  window.addEventListener('scroll', requestEval, { passive: true, capture: true });
  window.addEventListener('resize', requestEval, { passive: true });

  if (window.__menu_preloader_done) {
    cascadeEvaluate();
  } else {
    window.addEventListener('menu_preloader_done', cascadeEvaluate, { once: true });
    setTimeout(cascadeEvaluate, 1300);
  }
}
