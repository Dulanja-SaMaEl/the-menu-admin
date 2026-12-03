/**
 * MENU — Refined Monolith Architectural Curtain Preloader & Subpage Veil
 * Clean brand presentation without technical/AI status jargon.
 */
export function initPreloader() {
  const preloader = document.getElementById('menu-preloader');
  const veil = document.getElementById('menu-page-veil');

  const fireDone = () => {
    if (window.__menu_preloader_done) return;
    window.__menu_preloader_done = true;
    window.dispatchEvent(new CustomEvent('menu_preloader_done'));
  };

  if (preloader) {
    const bar = preloader.querySelector('[data-progress-bar]');
    const duration = 680;
    let startTime = null;
    let rafId = null;
    let exited = false;

    const exitCurtain = () => {
      if (exited) return;
      exited = true;
      if (rafId) cancelAnimationFrame(rafId);
      window.removeEventListener('scroll', dismissOnScroll);
      if (bar) bar.style.transform = 'scaleX(1)';

      setTimeout(() => {
        preloader.classList.add('is-exiting');
        setTimeout(fireDone, 140);
        setTimeout(() => preloader.remove(), 700);
      }, 120);
    };

    const dismissOnScroll = () => {
      if ((window.scrollY || window.pageYOffset) > 8) {
        exitCurtain();
      }
    };
    window.addEventListener('scroll', dismissOnScroll, { passive: true });

    const step = (timestamp) => {
      if (exited) return;
      if (startTime === null) startTime = timestamp;
      const elapsed = timestamp - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);

      if (bar) bar.style.transform = `scaleX(${eased.toFixed(4)})`;

      if (progress < 1) {
        rafId = requestAnimationFrame(step);
      } else {
        exitCurtain();
      }
    };

    rafId = requestAnimationFrame(step);
    return;
  }

  if (veil) {
    let dismissed = false;
    const dismissVeil = () => {
      if (dismissed) return;
      dismissed = true;
      veil.classList.add('veil-hidden');
      setTimeout(fireDone, 80);
      setTimeout(() => veil.remove(), 580);
    };
    setTimeout(dismissVeil, 180);
  } else {
    fireDone();
  }
}
