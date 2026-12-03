/**
 * MENU — Scene 4 Scroll-Scrubbed Gourmet Meal Box Reveal Engine
 * Clean 72-frame WebP scrubbing without synthetic telemetry badges
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initBoxScrollEngine() {
  const containers = Array.from(document.querySelectorAll('[data-box-scrub]'));
  if (!containers.length) return;

  const TOTAL_FRAMES = 72;

  containers.forEach((container) => {
    const canvas = container.querySelector('canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d', { alpha: false, desynchronized: true });
    if (!ctx) return;

    const baseUrl = (container.getAttribute('data-frames-base') || '/website/frames/box').replace(/\/$/, '');
    const frames = new Array(TOTAL_FRAMES);
    const status = new Uint8Array(TOTAL_FRAMES);
    let currentFrame = 0;
    let targetFrame = 0;
    let visible = false;
    let rafId = null;

    function srcFor(i) {
      return `${baseUrl}/frame_${String(i).padStart(3, '0')}.webp`;
    }

    function loadFrame(i, high = false) {
      if (i < 0 || i >= TOTAL_FRAMES || status[i] !== 0) return;
      status[i] = 1;
      const img = new Image();
      if (high) img.fetchPriority = 'high';
      img.decoding = 'async';
      img.onload = () => {
        frames[i] = img;
        status[i] = 2;
        if (i === Math.round(currentFrame) || i === 0) draw(Math.round(currentFrame));
      };
      img.onerror = () => { status[i] = 3; };
      img.src = srcFor(i);
    }

    function bestFrame(idx) {
      if (frames[idx]?.complete && frames[idx].naturalWidth > 0) return frames[idx];
      for (let d = 1; d < TOTAL_FRAMES; d++) {
        if (idx - d >= 0 && frames[idx - d]?.complete && frames[idx - d].naturalWidth > 0) return frames[idx - d];
        if (idx + d < TOTAL_FRAMES && frames[idx + d]?.complete && frames[idx + d].naturalWidth > 0) return frames[idx + d];
      }
      return frames[0];
    }

    function draw(idx) {
      const img = bestFrame(Math.max(0, Math.min(TOTAL_FRAMES - 1, idx)));
      if (!img) return;
      const cw = canvas.width;
      const ch = canvas.height;
      const iw = img.naturalWidth || 1280;
      const ih = img.naturalHeight || 720;
      const ratio = Math.max(cw / iw, ch / ih);
      const nw = iw * ratio;
      const nh = ih * ratio;
      ctx.drawImage(img, (cw - nw) / 2, (ch - nh) / 2, nw, nh);
    }

    let lastW = 0;
    function resize(force = false) {
      const rect = container.getBoundingClientRect();
      if (!force && Math.abs(rect.width - lastW) < 4) return;
      lastW = rect.width;
      const maxDpr = window.innerWidth < 1024 ? 1.5 : 2;
      const dpr = Math.min(window.devicePixelRatio || 1, maxDpr);
      canvas.width = Math.max(300, Math.round(rect.width * dpr));
      canvas.height = Math.max(200, Math.round(rect.height * dpr));
      ctx.imageSmoothingEnabled = true;
      ctx.imageSmoothingQuality = 'high';
      draw(Math.round(currentFrame));
    }

    resize(true);
    let rTimer = null;
    window.addEventListener('resize', () => {
      clearTimeout(rTimer);
      rTimer = setTimeout(() => resize(false), 120);
    }, { passive: true });

    loadFrame(0, true);
    let hasLoadedBatch = false;
    function loadAllFrames() {
      if (hasLoadedBatch) return;
      hasLoadedBatch = true;
      for (let i = 0; i < TOTAL_FRAMES; i += 3) loadFrame(i, true);
      setTimeout(() => {
        for (let i = 0; i < TOTAL_FRAMES; i++) loadFrame(i, false);
      }, 220);
    }

    function tick() {
      if (!visible) return;
      const prev = Math.round(currentFrame);
      currentFrame += (targetFrame - currentFrame) * 0.16;
      const next = Math.round(currentFrame);
      if (next !== prev) draw(next);
      rafId = requestAnimationFrame(tick);
    }

    if ('IntersectionObserver' in window) {
      const obs = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          visible = entry.isIntersecting;
          if (visible) {
            loadAllFrames();
            if (!rafId) rafId = requestAnimationFrame(tick);
          } else if (rafId) {
            cancelAnimationFrame(rafId);
            rafId = null;
          }
        });
      }, { rootMargin: '450px 0px 450px 0px' });
      obs.observe(container);
    } else {
      loadAllFrames();
    }

    ScrollTrigger.create({
      trigger: container,
      start: 'top 88%',
      end: 'bottom 20%',
      scrub: 0.4,
      invalidateOnRefresh: true,
      onUpdate: (self) => {
        targetFrame = self.progress * (TOTAL_FRAMES - 1);
      },
    });
  });
}
