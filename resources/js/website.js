import Alpine from 'alpinejs';
import { initPreloader } from './website/preloader';
import { initLenis } from './website/lenis';
import { initGoldEmberCanvas } from './website/ember-canvas';
import { init3DScrollEngine } from './website/3d-scroll-engine';
import { initBoxScrollEngine } from './website/box-scroll-engine';
import { initScrollReveal } from './website/scroll-reveal';
import { initInteractions } from './website/interactions';

window.Alpine = Alpine;
Alpine.start();

let websiteBooted = false;

function bootWebsite() {
  if (websiteBooted) return;
  websiteBooted = true;

  const runners = [
    ['preloader', initPreloader],
    ['lenis', initLenis],
    ['emberCanvas', initGoldEmberCanvas],
    ['3dScrollEngine', init3DScrollEngine],
    ['boxScrollEngine', initBoxScrollEngine],
    ['scrollReveal', initScrollReveal],
    ['interactions', initInteractions],
  ];

  runners.forEach(([name, fn]) => {
    try {
      fn();
    } catch (err) {
      console.error(`[MENU Website] ${name} failed:`, err);
    }
  });
}

// Guaranteed execution whether Vite deferred module loads before or after DOMContentLoaded!
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', bootWebsite, { once: true });
} else {
  bootWebsite();
}
