import Lenis from 'lenis';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);
ScrollTrigger.config({ ignoreMobileResize: true });

let lenisInstance = null;

export function initLenis() {
  const isCoarsePointer = window.matchMedia('(pointer: coarse)').matches;

  if (isCoarsePointer) {
    window.ScrollTrigger = ScrollTrigger;
    return null;
  }

  lenisInstance = new Lenis({
    duration: 0.78,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    orientation: 'vertical',
    gestureOrientation: 'vertical',
    smoothWheel: true,
    wheelMultiplier: 1.05,
    infinite: false,
  });

  lenisInstance.on('scroll', ScrollTrigger.update);

  gsap.ticker.add((time) => {
    lenisInstance.raf(time * 1000);
  });

  gsap.ticker.lagSmoothing(500, 33);

  window.__menuLenis = lenisInstance;
  window.ScrollTrigger = ScrollTrigger;

  return lenisInstance;
}

export function getLenis() {
  return lenisInstance;
}
