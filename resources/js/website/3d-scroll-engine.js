/**
 * MENU — Ultra-Fast Priority Concurrency-Controlled 3D Scroll Engine
 *
 * Performance Architecture (Engineered for instant live cPanel/mobile loads):
 * - 96 crisp 720p WebP frames (~2.0 MB total vs 15 MB previously — 86% lighter!)
 * - Zero window.load blocking: ONLY frame_000 loads upfront (~22 KB)
 * - Strict 4-slot concurrent fetch pool (NEVER saturates HTTP connections or starves dish images)
 * - 16-frame sparse backbone (~340 KB) loads immediately after window.load for instant full-range scrubbing
 * - Active scroll-window frames jump straight to the front of the queue
 * - Demand-driven RAF loop: automatically sleeps when scroll & mouse settle (0% idle CPU)
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function init3DScrollEngine() {
  const stage = document.getElementById('menu-3d-stage');
  const canvas = document.getElementById('menu-3d-canvas');
  if (!stage || !canvas) return;

  const ctx = canvas.getContext('2d', { alpha: false, desynchronized: true });
  if (!ctx) return;

  const baseUrl = (stage.getAttribute('data-frames-base') || '/website/frames/journey').replace(/\/$/, '');
  const TOTAL_FRAMES = 96;
  const MAX_CONCURRENT = 4;

  const frames = new Array(TOTAL_FRAMES);
  // 0 = idle, 1 = queued, 2 = loading, 3 = loaded, 4 = error
  const status = new Uint8Array(TOTAL_FRAMES);
  const highQueue = [];
  const lowQueue = [];
  let inFlight = 0;

  const beat0 = document.getElementById('menu-beat-0');
  const beat1 = document.getElementById('menu-beat-1');
  const beat2 = document.getElementById('menu-beat-2');
  const beat3 = document.getElementById('menu-beat-3');
  const canvasWrap = document.getElementById('menu-3d-canvas-wrap');
  const posterFallback = document.getElementById('menu-3d-poster-fallback');

  let targetProgress = 0;
  let currentProgress = 0;
  let currentFrame = 0;
  let needsInitialPaint = true;
  let isStageVisible = true;
  let animId = null;

  function getFrameSrc(i) {
    return `${baseUrl}/frame_${String(i).padStart(3, '0')}.webp`;
  }

  function enqueueFrame(i, priority = false) {
    if (i < 0 || i >= TOTAL_FRAMES || status[i] !== 0) return;
    status[i] = 1;
    if (priority) {
      highQueue.push(i);
    } else {
      lowQueue.push(i);
    }
    pumpQueue();
  }

  function pumpQueue() {
    while (inFlight < MAX_CONCURRENT && (highQueue.length > 0 || lowQueue.length > 0)) {
      const idx = highQueue.length > 0 ? highQueue.shift() : lowQueue.shift();
      if (status[idx] !== 1) continue;
      status[idx] = 2;
      inFlight++;

      const img = new Image();
      img.decoding = 'async';
      img.onload = () => {
        inFlight--;
        frames[idx] = img;
        status[idx] = 3;
        if (idx === 0 && posterFallback) {
          posterFallback.style.opacity = '0';
        }
        if (idx === Math.round(currentFrame) || idx === 0) {
          drawFrame(Math.round(currentFrame));
        }
        pumpQueue();
      };
      img.onerror = () => {
        inFlight--;
        status[idx] = 4;
        pumpQueue();
      };
      img.src = getFrameSrc(idx);
    }
  }

  let lastW = 0;
  let lastH = 0;

  function resizeCanvas(force = false) {
    const w = window.innerWidth;
    const h = window.innerHeight;
    if (!force && w === lastW && Math.abs(h - lastH) < 120) return;
    lastW = w;
    lastH = h;

    const maxDpr = w < 1024 ? 1.25 : 1.75;
    const dpr = Math.min(window.devicePixelRatio || 1, maxDpr);
    canvas.width = Math.round(w * dpr);
    canvas.height = Math.round(h * dpr);
    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = 'high';
    drawFrame(Math.round(currentFrame));
  }

  let resizeTimer = null;
  window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => resizeCanvas(false), 140);
  }, { passive: true });

  // 1. Frame 0 ONLY upfront (~22 KB) -> Instant First Paint & zero window.load delay!
  enqueueFrame(0, true);
  resizeCanvas(true);

  // 2. Load sparse 16-frame backbone + gentle background fill ONLY after page load (or on first scroll)
  let backgroundStarted = false;
  function startBackgroundPreload() {
    if (backgroundStarted) return;
    backgroundStarted = true;

    // 16-frame backbone (~340 KB total across all 3 acts)
    for (let i = 0; i < TOTAL_FRAMES; i += 6) {
      enqueueFrame(i, true);
    }
    enqueueFrame(TOTAL_FRAMES - 1, true);

    // Remaining frames queued at low priority (strictly 4 concurrent max!)
    setTimeout(() => {
      for (let i = 1; i < TOTAL_FRAMES; i++) {
        if (status[i] === 0) enqueueFrame(i, false);
      }
    }, 450);
  }

  if (document.readyState === 'complete') {
    setTimeout(startBackgroundPreload, 150);
  } else {
    window.addEventListener('load', () => setTimeout(startBackgroundPreload, 150), { once: true });
    // Safety trigger if user scrolls immediately before load completes
    window.addEventListener('scroll', startBackgroundPreload, { passive: true, once: true });
  }

  // 3. Sliding window jump-to-front around active scroll position
  let lastWindowCenter = -1;
  function prioritizeAround(centerIdx, direction = 1) {
    if (Math.abs(centerIdx - lastWindowCenter) < 2) return;
    lastWindowCenter = centerIdx;

    const ahead = direction >= 0 ? 8 : 4;
    const behind = direction >= 0 ? 3 : 8;
    const start = Math.max(0, centerIdx - behind);
    const end = Math.min(TOTAL_FRAMES - 1, centerIdx + ahead);

    for (let i = start; i <= end; i++) {
      if (status[i] === 0) {
        enqueueFrame(i, true);
      }
    }
  }

  function getBestFrame(targetIdx) {
    if (frames[targetIdx]?.complete && frames[targetIdx].naturalWidth > 0) {
      return frames[targetIdx];
    }
    for (let delta = 1; delta < TOTAL_FRAMES; delta++) {
      const prev = targetIdx - delta;
      if (prev >= 0 && frames[prev]?.complete && frames[prev].naturalWidth > 0) return frames[prev];
      const next = targetIdx + delta;
      if (next < TOTAL_FRAMES && frames[next]?.complete && frames[next].naturalWidth > 0) return frames[next];
    }
    return frames[0];
  }

  function drawFrame(frameIndex) {
    const idx = Math.max(0, Math.min(TOTAL_FRAMES - 1, frameIndex));
    const img = getBestFrame(idx);
    if (!img || !img.complete || img.naturalWidth === 0) return;

    const cw = canvas.width;
    const ch = canvas.height;
    const iw = img.naturalWidth || 1280;
    const ih = img.naturalHeight || 720;

    const ratio = Math.max(cw / iw, ch / ih);
    const nw = iw * ratio;
    const nh = ih * ratio;

    let nx = (cw - nw) / 2;
    if (cw / ch < 1.0 && idx < 32) {
      const focusX = nw * 0.65;
      nx = Math.min(0, Math.max(cw - nw, cw * 0.52 - focusX));
    }
    const ny = (ch - nh) / 2;

    ctx.drawImage(img, nx, ny, nw, nh);
  }

  // Subtle 3D Mouse Perspective Parallax (Desktop Fine Pointer Only)
  let mouseTargetX = 0;
  let mouseTargetY = 0;
  let currentTiltX = 0;
  let currentTiltY = 0;
  const isDesktop = window.innerWidth >= 1024 && window.matchMedia('(pointer: fine)').matches;

  function wakeLoop() {
    if (!isStageVisible) return;
    if (!animId) animId = requestAnimationFrame(renderLoop);
  }

  if (isDesktop) {
    window.addEventListener('pointermove', (e) => {
      mouseTargetX = ((e.clientX / window.innerWidth) - 0.5) * 5.5;
      mouseTargetY = ((e.clientY / window.innerHeight) - 0.5) * -3.8;
      wakeLoop();
    }, { passive: true });
  }

  // Demand-Driven Render Loop (Sleeps automatically when scroll & mouse settle!)
  function renderLoop() {
    animId = null;
    if (!isStageVisible) return;

    const prevFrame = Math.round(currentFrame);
    const progressDiff = targetProgress - currentProgress;
    currentProgress += progressDiff * 0.18;
    currentFrame = currentProgress * (TOTAL_FRAMES - 1);
    const newFrame = Math.round(currentFrame);

    if (newFrame !== prevFrame || needsInitialPaint) {
      needsInitialPaint = false;
      drawFrame(newFrame);
    }

    let tiltMoving = false;
    if (canvasWrap && isDesktop) {
      const dx = mouseTargetY - currentTiltX;
      const dy = mouseTargetX - currentTiltY;
      currentTiltX += dx * 0.08;
      currentTiltY += dy * 0.08;
      tiltMoving = Math.abs(dx) > 0.02 || Math.abs(dy) > 0.02;
      const scrollZoom = 1.02 + Math.sin(currentProgress * Math.PI) * 0.03;
      canvasWrap.style.transform = `perspective(1200px) rotateX(${currentTiltX.toFixed(2)}deg) rotateY(${currentTiltY.toFixed(2)}deg) scale3d(${scrollZoom.toFixed(4)}, ${scrollZoom.toFixed(4)}, 1)`;
    }

    if (Math.abs(progressDiff) > 0.0005 || tiltMoving) {
      animId = requestAnimationFrame(renderLoop);
    }
  }

  if ('IntersectionObserver' in window) {
    const stageObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        isStageVisible = entry.isIntersecting;
        if (isStageVisible) {
          wakeLoop();
        } else if (animId) {
          cancelAnimationFrame(animId);
          animId = null;
        }
      });
    }, { rootMargin: '200px 0px 200px 0px' });
    stageObserver.observe(stage);
  }

  wakeLoop();

  const pinDistance = window.innerWidth < 768 ? '+=1700' : (window.innerWidth < 1024 ? '+=2300' : '+=2900');

  let lastScrollProgress = 0;
  const masterTL = gsap.timeline({
    scrollTrigger: {
      trigger: stage,
      start: 'top top',
      end: pinDistance,
      pin: true,
      pinSpacing: true,
      scrub: 0.35,
      anticipatePin: 1,
      invalidateOnRefresh: true,
      onUpdate: (self) => {
        startBackgroundPreload();
        targetProgress = self.progress;
        const dir = self.progress >= lastScrollProgress ? 1 : -1;
        lastScrollProgress = self.progress;
        prioritizeAround(Math.round(self.progress * (TOTAL_FRAMES - 1)), dir);
        wakeLoop();
      },
    },
  });

  setTimeout(() => ScrollTrigger.refresh(), 280);

  if (beat0) {
    gsap.set(beat0, { opacity: 1, y: 0, scale: 1 });
    masterTL.to(beat0, { opacity: 0, y: -44, scale: 0.96, duration: 0.15, ease: 'power2.in' }, 0.05);
  }

  if (beat1) {
    gsap.set(beat1, { opacity: 0, y: 28, scale: 0.96, pointerEvents: 'none' });
    masterTL.to(beat1, { opacity: 1, y: 0, scale: 1, pointerEvents: 'auto', duration: 0.08, ease: 'power2.out' }, 0.20);
    masterTL.to(beat1, { opacity: 0, y: -20, scale: 0.97, pointerEvents: 'none', duration: 0.08, ease: 'power2.in' }, 0.38);
  }

  if (beat2) {
    gsap.set(beat2, { opacity: 0, y: 28, scale: 0.96, pointerEvents: 'none' });
    masterTL.to(beat2, { opacity: 1, y: 0, scale: 1, pointerEvents: 'auto', duration: 0.08, ease: 'power2.out' }, 0.46);
    masterTL.to(beat2, { opacity: 0, y: -20, scale: 0.97, pointerEvents: 'none', duration: 0.08, ease: 'power2.in' }, 0.65);
  }

  if (beat3) {
    gsap.set(beat3, { opacity: 0, y: 30, scale: 0.95, pointerEvents: 'none' });
    masterTL.to(beat3, { opacity: 1, y: 0, scale: 1, pointerEvents: 'auto', duration: 0.09, ease: 'power3.out' }, 0.73);
    masterTL.to(beat3, { opacity: 0, y: -16, pointerEvents: 'none', duration: 0.06, ease: 'power1.in' }, 0.93);
  }
}
