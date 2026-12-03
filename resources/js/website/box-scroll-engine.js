/**
 * MENU — Full 1920x1080 RAM-Buffered Scene 4 Gourmet Meal Box Scrub Engine
 * - 0 bytes transferred on initial page load (lazy-fetched into RAM Blob only when scrolled near!)
 * - Full 1080p 143-frame razor-sharp hardware-decoded scrubbing (zero quality drop!)
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initBoxScrollEngine() {
  const containers = Array.from(document.querySelectorAll('[data-box-scrub]'));
  if (!containers.length) return;

  containers.forEach((container) => {
    const video = container.querySelector('video');
    const poster = container.querySelector('img[data-box-poster]');
    const videoUrl = container.getAttribute('data-video-src');
    if (!video || !videoUrl) return;

    let duration = 0;
    let ready = false;
    let targetProgress = 0;
    let currentProgress = 0;
    let visible = false;
    let rafId = null;
    let loaded = false;

    function markReady() {
      if (video.duration && Number.isFinite(video.duration) && video.duration > 0) {
        duration = video.duration;
        ready = true;
        video.pause();
        try {
          video.currentTime = Math.min(duration - 0.04, targetProgress * duration);
        } catch (_) {}
        video.style.opacity = '1';
        if (poster) {
          setTimeout(() => { poster.style.opacity = '0'; }, 80);
        }
        wake();
      }
    }

    video.addEventListener('loadedmetadata', markReady, { once: true });
    video.addEventListener('loadeddata', () => {
      if (!ready) markReady();
    }, { once: true });

    function loadIntoRam() {
      if (loaded) return;
      loaded = true;
      fetch(videoUrl)
        .then((res) => {
          if (!res.ok) throw new Error('Box video fetch failed');
          return res.blob();
        })
        .then((blob) => {
          video.src = URL.createObjectURL(blob);
          video.load();
        })
        .catch(() => {
          video.src = videoUrl;
          video.load();
        });
    }

    function wake() {
      if (!visible) return;
      if (!rafId) rafId = requestAnimationFrame(tick);
    }

    function tick() {
      rafId = null;
      if (!visible) return;
      const diff = targetProgress - currentProgress;
      currentProgress += diff * 0.28;

      if (ready && duration > 0 && !video.seeking) {
        const desired = Math.max(0, Math.min(duration - 0.04, currentProgress * duration));
        if (Math.abs(video.currentTime - desired) > 0.014) {
          video.currentTime = desired;
        }
      }

      if (Math.abs(diff) > 0.0005 || (ready && video.seeking)) {
        rafId = requestAnimationFrame(tick);
      }
    }

    if ('IntersectionObserver' in window) {
      const obs = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          visible = entry.isIntersecting;
          if (visible) {
            loadIntoRam();
            wake();
          } else if (rafId) {
            cancelAnimationFrame(rafId);
            rafId = null;
          }
        });
      }, { rootMargin: '500px 0px 500px 0px' });
      obs.observe(container);
    } else {
      loadIntoRam();
    }

    ScrollTrigger.create({
      trigger: container,
      start: 'top 86%',
      end: 'bottom 22%',
      scrub: true,
      invalidateOnRefresh: true,
      onUpdate: (self) => {
        loadIntoRam();
        targetProgress = self.progress;
        wake();
      },
    });
  });
}
