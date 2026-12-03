/**
 * MENU — Priority Strided 3D Scroll-Driven Culinary Engine
 * Smooth 60/120fps across desktop, tablet, and mobile:
 * - Zero AI telemetry HUDs or debug counters
 * - Adaptive DPR & mobile address-bar resize immunity
 * - Pure GPU opacity/transform beat choreography (zero scrub blur bottlenecks)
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
  const TOTAL_FRAMES = 240;
  const frames = new Array(TOTAL_FRAMES);
  const loadingStatus = new Uint8Array(TOTAL_FRAMES);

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

  function requestFrame(i, highPriority = false) {
    if (i < 0 || i >= TOTAL_FRAMES || loadingStatus[i] !== 0) return;
    loadingStatus[i] = 1;

    const img = new Image();
    if (highPriority) img.fetchPriority = 'high';
    img.decoding = 'async';

    img.onload = () => {
      frames[i] = img;
      loadingStatus[i] = 2;
      if (i === 0 && posterFallback) {
        posterFallback.style.opacity = '0';
      }
      if (i === Math.round(currentFrame) || i === 0) {
        drawFrame(Math.round(currentFrame));
      }
    };
    img.onerror = () => {
      loadingStatus[i] = 3;
    };
    img.src = getFrameSrc(i);
  }

  let lastW = 0;
  let lastH = 0;

  function resizeCanvas(force = false) {
    const w = window.innerWidth;
    const h = window.innerHeight;
    // Ignore minor mobile URL bar height shifts to prevent scroll jitter
    if (!force && w === lastW && Math.abs(h - lastH) < 120) return;
    lastW = w;
    lastH = h;

    const maxDpr = w < 1024 ? 1.5 : 2;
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
    resizeTimer = setTimeout(() => resizeCanvas(false), 120);
  }, { passive: true });

  // 1. Frame 0 instant paint
  requestFrame(0, true);
  resizeCanvas(true);

  // 2. 40-frame Priority Keyframe Backbone (<300ms full timeline coverage)
  for (let i = 0; i < TOTAL_FRAMES; i += 6) {
    requestFrame(i, true);
  }
  requestFrame(TOTAL_FRAMES - 1, true);

  // 3. Direction-aware sliding window prefetch
  let lastRequestedCenter = -1;
  function requestWindowAround(centerIdx, direction = 1) {
    if (Math.abs(centerIdx - lastRequestedCenter) < 2) return;
    lastRequestedCenter = centerIdx;

    const ahead = direction >= 0 ? 18 : 8;
    const behind = direction >= 0 ? 6 : 16;
    const start = Math.max(0, centerIdx - behind);
    const end = Math.min(TOTAL_FRAMES - 1, centerIdx + ahead);

    for (let i = start; i <= end; i++) {
      if (loadingStatus[i] === 0) {
        requestFrame(i, true);
      }
    }
  }

  // 4. Micro-batched idle background fill
  let idleIdx = 0;
  function fillNextIdleFrames() {
    let count = 0;
    while (idleIdx < TOTAL_FRAMES && count < 3) {
      if (loadingStatus[idleIdx] === 0) {
        requestFrame(idleIdx, false);
        count++;
      }
      idleIdx++;
    }
    if (idleIdx < TOTAL_FRAMES) {
      if ('requestIdleCallback' in window) {
        window.requestIdleCallback(fillNextIdleFrames, { timeout: 120 });
      } else {
        setTimeout(fillNextIdleFrames, 20);
      }
    }
  }
  setTimeout(fillNextIdleFrames, 300);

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
    const iw = img.naturalWidth || 1440;
    const ih = img.naturalHeight || 810;

    const ratio = Math.max(cw / iw, ch / ih);
    const nw = iw * ratio;
    const nh = ih * ratio;

    // On portrait mobile screens, gently frame the focal bowl on Act I
    let nx = (cw - nw) / 2;
    if (cw / ch < 1.0 && idx < 80) {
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

  if (isDesktop) {
    window.addEventListener('pointermove', (e) => {
      mouseTargetX = ((e.clientX / window.innerWidth) - 0.5) * 6.0;
      mouseTargetY = ((e.clientY / window.innerHeight) - 0.5) * -4.2;
    }, { passive: true });
  }

  function renderLoop() {
    if (!isStageVisible) return;

    const prevFrame = Math.round(currentFrame);
    currentProgress += (targetProgress - currentProgress) * 0.16;
    currentFrame = currentProgress * (TOTAL_FRAMES - 1);
    const newFrame = Math.round(currentFrame);

    if (newFrame !== prevFrame || needsInitialPaint) {
      needsInitialPaint = false;
      drawFrame(newFrame);
    }

    if (canvasWrap && isDesktop) {
      currentTiltX += (mouseTargetY - currentTiltX) * 0.07;
      currentTiltY += (mouseTargetX - currentTiltY) * 0.07;
      const scrollZoom = 1.025 + Math.sin(currentProgress * Math.PI) * 0.03;
      canvasWrap.style.transform = `perspective(1200px) rotateX(${currentTiltX.toFixed(2)}deg) rotateY(${currentTiltY.toFixed(2)}deg) scale3d(${scrollZoom.toFixed(4)}, ${scrollZoom.toFixed(4)}, 1)`;
    }

    animId = requestAnimationFrame(renderLoop);
  }

  if ('IntersectionObserver' in window) {
    const stageObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        isStageVisible = entry.isIntersecting;
        if (isStageVisible) {
          if (!animId) animId = requestAnimationFrame(renderLoop);
        } else if (animId) {
          cancelAnimationFrame(animId);
          animId = null;
        }
      });
    }, { rootMargin: '250px 0px 250px 0px' });
    stageObserver.observe(stage);
  }

  animId = requestAnimationFrame(renderLoop);

  const pinDistance = window.innerWidth < 768 ? '+=1800' : (window.innerWidth < 1024 ? '+=2400' : '+=3000');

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
        targetProgress = self.progress;
        const dir = self.progress >= lastScrollProgress ? 1 : -1;
        lastScrollProgress = self.progress;
        requestWindowAround(Math.round(self.progress * (TOTAL_FRAMES - 1)), dir);
      },
    },
  });

  setTimeout(() => ScrollTrigger.refresh(), 280);

  // Beat 0: Hero Arrival (0.00 -> 0.16) — Pure GPU transform/opacity
  if (beat0) {
    gsap.set(beat0, { opacity: 1, y: 0, scale: 1 });
    masterTL.to(beat0, {
      opacity: 0,
      y: -44,
      scale: 0.96,
      duration: 0.15,
      ease: 'power2.in',
    }, 0.05);
  }

  // Beat 1: Act I — The Heritage Bowl (0.20 -> 0.42)
  if (beat1) {
    gsap.set(beat1, { opacity: 0, y: 28, scale: 0.96, pointerEvents: 'none' });
    masterTL.to(beat1, {
      opacity: 1,
      y: 0,
      scale: 1,
      pointerEvents: 'auto',
      duration: 0.08,
      ease: 'power2.out',
    }, 0.20);
    masterTL.to(beat1, {
      opacity: 0,
      y: -20,
      scale: 0.97,
      pointerEvents: 'none',
      duration: 0.08,
      ease: 'power2.in',
    }, 0.38);
  }

  // Beat 2: Act II — Ceylon Spice Craft (0.46 -> 0.68)
  if (beat2) {
    gsap.set(beat2, { opacity: 0, y: 28, scale: 0.96, pointerEvents: 'none' });
    masterTL.to(beat2, {
      opacity: 1,
      y: 0,
      scale: 1,
      pointerEvents: 'auto',
      duration: 0.08,
      ease: 'power2.out',
    }, 0.46);
    masterTL.to(beat2, {
      opacity: 0,
      y: -20,
      scale: 0.97,
      pointerEvents: 'none',
      duration: 0.08,
      ease: 'power2.in',
    }, 0.65);
  }

  // Beat 3: Act III — Signature Spread Climax (0.73 -> 0.96)
  if (beat3) {
    gsap.set(beat3, { opacity: 0, y: 30, scale: 0.95, pointerEvents: 'none' });
    masterTL.to(beat3, {
      opacity: 1,
      y: 0,
      scale: 1,
      pointerEvents: 'auto',
      duration: 0.09,
      ease: 'power3.out',
    }, 0.73);
    masterTL.to(beat3, {
      opacity: 0,
      y: -16,
      pointerEvents: 'none',
      duration: 0.06,
      ease: 'power1.in',
    }, 0.93);
  }
}
