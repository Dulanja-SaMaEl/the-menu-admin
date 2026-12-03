/**
 * MENU — Universal Bounded-VRAM Scene 4 Gourmet Box Engine
 * - Lazy-fetches 1 single `box-1080p.pack` ONLY when scrolled near
 * - Bounded LRU `SlidingBitmapCache` (`6–16` GPU bitmaps max) + `bitmap.close()`
 * - Purges GPU VRAM automatically when scrolled away
 */
import { fetchPackBlobs, SlidingBitmapCache } from './pack-loader';
import { getDeviceProfile } from './device-tier';

function clamp(v, min, max) {
  return v < min ? min : (v > max ? max : v);
}

export function initBoxScrollEngine() {
  const containers = Array.from(document.querySelectorAll('[data-box-scrub]'));
  if (!containers.length) return;

  const profile = getDeviceProfile();

  containers.forEach((container) => {
    const canvas = container.querySelector('canvas');
    const poster = container.querySelector('img[data-box-poster]');
    const packUrl = container.getAttribute('data-pack-src');
    if (!canvas || !packUrl) return;

    const ctx = canvas.getContext('2d', { alpha: false, desynchronized: true });
    if (!ctx) return;

    const TOTAL_FRAMES = 60;
    let targetProgress = 0;
    let currentProgress = 0;
    let lastProgress = 0;
    let scrollDir = 1;
    let lastDrawn = -1;
    let visible = false;
    let loaded = false;
    let rafId = null;
    let decodeTarget = { width: 1280, height: 720 };

    const cache = new SlidingBitmapCache({
      totalFrames: TOTAL_FRAMES,
      maxBitmaps: profile.boxMaxBitmaps,
      maxConcurrent: profile.maxConcurrentDecodes,
      getTargetSize: () => decodeTarget,
      onFrameReady: (idx) => {
        if (idx === 0 && poster && poster.style.opacity !== '0') {
          draw(Math.round(currentProgress * (TOTAL_FRAMES - 1)));
          poster.style.opacity = '0';
        } else {
          const curIdx = Math.round(currentProgress * (TOTAL_FRAMES - 1));
          if (Math.abs(idx - curIdx) <= 2) {
            draw(curIdx);
          }
        }
      },
    });

    let lastW = 0;
    function resize(force = false) {
      const rect = container.getBoundingClientRect();
      if (!force && Math.abs(rect.width - lastW) < 4) return;
      lastW = rect.width;
      const dpr = Math.min(window.devicePixelRatio || 1, profile.maxDpr);
      const cw = Math.min(1440, Math.max(320, Math.round(rect.width * dpr)));
      const ch = Math.min(900, Math.max(200, Math.round(rect.height * dpr)));
      canvas.width = cw;
      canvas.height = ch;

      const coverScale = Math.max(cw / 1920, ch / 1080);
      decodeTarget = {
        width: Math.min(1440, Math.max(480, Math.round(1920 * coverScale))),
        height: Math.min(810, Math.max(270, Math.round(1080 * coverScale))),
      };

      ctx.imageSmoothingEnabled = true;
      ctx.imageSmoothingQuality = 'high';
      lastDrawn = -1;
      draw(Math.round(currentProgress * (TOTAL_FRAMES - 1)));
    }
    resize(true);
    let rTimer = null;
    window.addEventListener('resize', () => {
      clearTimeout(rTimer);
      rTimer = setTimeout(() => resize(false), 150);
    }, { passive: true });

    function draw(idx) {
      const clamped = clamp(idx, 0, TOTAL_FRAMES - 1);
      cache.prioritizeWindow(clamped, scrollDir, profile.lookAhead, profile.lookBehind);
      const bmp = cache.getNearest(clamped);
      if (!bmp) return;

      const cw = canvas.width;
      const ch = canvas.height;
      const iw = bmp.width || bmp.naturalWidth || 1280;
      const ih = bmp.height || bmp.naturalHeight || 720;
      const ratio = Math.max(cw / iw, ch / ih);
      const nw = iw * ratio;
      const nh = ih * ratio;
      ctx.drawImage(bmp, (cw - nw) / 2, (ch - nh) / 2, nw, nh);
    }

    function readProgress() {
      const rect = container.getBoundingClientRect();
      const vh = window.innerHeight || 900;
      const startY = vh * 0.88;
      const endY = vh * 0.16 - rect.height * 0.35;
      return clamp((startY - rect.top) / Math.max(1, startY - endY), 0, 1);
    }

    function wake() {
      if (!visible) return;
      if (!rafId) rafId = requestAnimationFrame(tick);
    }

    function tick() {
      rafId = null;
      if (!visible) return;
      targetProgress = readProgress();
      if (Math.abs(targetProgress - lastProgress) > 0.001) {
        scrollDir = targetProgress >= lastProgress ? 1 : -1;
        lastProgress = targetProgress;
      }

      const lerp = profile.tier === 'potato' ? 0.4 : 0.28;
      const diff = targetProgress - currentProgress;
      currentProgress += diff * lerp;
      if (Math.abs(diff) < 0.001) currentProgress = targetProgress;

      const idx = Math.round(currentProgress * (TOTAL_FRAMES - 1));
      if (idx !== lastDrawn) {
        lastDrawn = idx;
        draw(idx);
      }
      if (Math.abs(targetProgress - currentProgress) > 0.001) {
        rafId = requestAnimationFrame(tick);
      }
    }

    async function startPack() {
      if (loaded) return;
      loaded = true;
      try {
        const blobs = await fetchPackBlobs(packUrl);
        cache.mountBlobs(0, blobs);
        cache.request(0, true);
        draw(Math.round(currentProgress * (TOTAL_FRAMES - 1)));
      } catch (_) {}
    }

    window.addEventListener('scroll', () => {
      if (visible) wake();
    }, { passive: true });

    if ('IntersectionObserver' in window) {
      const obs = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          visible = entry.isIntersecting;
          if (visible) {
            startPack();
            wake();
          } else {
            if (rafId) {
              cancelAnimationFrame(rafId);
              rafId = null;
            }
            cache.purgeAll(Math.round(currentProgress * (TOTAL_FRAMES - 1)));
          }
        });
      }, { rootMargin: '420px 0px 420px 0px' });
      obs.observe(container);
    } else {
      startPack();
    }
  });
}
