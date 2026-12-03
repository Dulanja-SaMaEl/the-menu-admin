import Lenis from 'lenis';
import { getDeviceProfile } from './device-tier';

let lenisInstance = null;

export function initLenis() {
  const profile = getDeviceProfile();

  // On mobile, tablets, and 2GB-4GB RAM devices, native browser compositor scrolling
  // delivers locked 60/120fps with 0% JS CPU overhead!
  if (!profile.enableLenis) {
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
    if (!document.hidden) {
      lenisInstance.raf(time);
    }
    requestAnimationFrame(raf);
  }
  requestAnimationFrame(raf);

  window.__menuLenis = lenisInstance;
  return lenisInstance;
}

export function getLenis() {
  return lenisInstance;
}
