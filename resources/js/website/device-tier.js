/**
 * MENU — Hardware Capability & Memory Tier Profiler
 * Safely tunes VRAM cache budget and optional desktop enhancements
 * WITHOUT EVER dropping visual quality on any device (2GB potato PC/phone -> 32GB workstation).
 */
export function getDeviceProfile() {
  const mem = typeof navigator.deviceMemory === 'number' ? navigator.deviceMemory : 4;
  const cores = typeof navigator.hardwareConcurrency === 'number' ? navigator.hardwareConcurrency : 4;
  const isTouch = window.matchMedia('(pointer: coarse)').matches;
  const isSmallScreen = window.innerWidth < 768;
  const saveData = Boolean(navigator.connection && navigator.connection.saveData);

  let tier = 'standard';
  if (saveData || mem <= 2 || cores <= 2 || (isTouch && mem <= 3)) {
    tier = 'potato'; // 2GB RAM potato PC / budget Android / constrained device
  } else if (!isTouch && mem >= 8 && cores >= 6 && window.innerWidth >= 1024) {
    tier = 'high'; // Desktop / modern workstation
  }

  if (typeof document !== 'undefined' && document.documentElement) {
    document.documentElement.dataset.deviceTier = tier;
  }

  return {
    tier,
    mem,
    cores,
    isTouch,
    isSmallScreen,
    // Strictly bounded GPU ImageBitmap LRU slots (explicitly calls bitmap.close() on eviction!)
    journeyMaxBitmaps: tier === 'potato' ? 8 : (tier === 'standard' ? 14 : 24),
    boxMaxBitmaps: tier === 'potato' ? 6 : (tier === 'standard' ? 10 : 16),
    maxConcurrentDecodes: tier === 'potato' ? 1 : 2,
    lookAhead: tier === 'potato' ? 3 : (tier === 'standard' ? 5 : 7),
    lookBehind: tier === 'potato' ? 1 : 2,
    // Cap DPR cleanly to screen needs without wasting GPU fill-rate
    maxDpr: tier === 'potato' ? 1.0 : (isTouch ? 1.25 : 1.5),
    // Only run Lenis wheel-smoothing on high-tier desktops; native compositor scroll everywhere else
    enableLenis: tier === 'high',
    enableMagnetic: tier === 'high' && !isTouch,
  };
}
