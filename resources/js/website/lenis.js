import Lenis from 'lenis';

let lenisInstance = null;

export function initLenis() {
  const isCoarsePointer = window.matchMedia('(pointer: coarse)').matches;

  // Native OS momentum scrolling on touch devices (locked 120fps, zero conflict)
  if (isCoarsePointer) {
    return null;
  }

  lenisInstance = new Lenis({
    duration: 0.72,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    orientation: 'vertical',
    gestureOrientation: 'vertical',
    smoothWheel: true,
    wheelMultiplier: 1.05,
    infinite: false,
  });

  function raf(time) {
    lenisInstance.raf(time);
    requestAnimationFrame(raf);
  }
  requestAnimationFrame(raf);

  window.__menuLenis = lenisInstance;
  return lenisInstance;
}

export function getLenis() {
  return lenisInstance;
}
