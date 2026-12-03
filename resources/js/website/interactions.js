/**
 * MENU — Ultra-Lean Zero-Dependency Tactile Interactions (Zero GSAP Overhead!)
 * - Single RAF-throttled scroll listener for progress bar + smart navbar
 * - Native lightweight magnetic buttons (high-tier desktop only)
 * - Auto-pauses infinite marquee & ambient videos when off-screen (0% idle GPU!)
 * - Native cubic ease-out counter animations
 */
import { getDeviceProfile } from './device-tier';

export function initInteractions() {
  const profile = getDeviceProfile();

  // 1. Single Consolidated RAF Scroll Handler (Progress Bar + Smart Navbar)
  const progressBar = document.querySelector('.menu-scroll-progress');
  const nav = document.getElementById('website-nav');

  if (progressBar || nav) {
    let lastScroll = 0;
    let ticking = false;

    const onScrollFrame = () => {
      ticking = false;
      const currentScroll = window.scrollY || 0;

      if (progressBar) {
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = height > 0 ? Math.min(1, Math.max(0, currentScroll / height)) : 0;
        progressBar.style.transform = `scaleX(${scrolled.toFixed(4)})`;
      }

      if (nav) {
        if (currentScroll > 36) nav.classList.add('nav-scrolled');
        else nav.classList.remove('nav-scrolled');

        if (currentScroll > 440 && currentScroll > lastScroll + 14) {
          nav.classList.add('nav-hidden');
        } else if (currentScroll < lastScroll - 6 || currentScroll < 120) {
          nav.classList.remove('nav-hidden');
        }
        lastScroll = currentScroll;
      }
    };

    window.addEventListener('scroll', () => {
      if (!ticking) {
        ticking = true;
        requestAnimationFrame(onScrollFrame);
      }
    }, { passive: true });
  }

  // 2. Native Zero-Library Magnetic Buttons (High-tier desktop only)
  if (profile.enableMagnetic) {
    document.querySelectorAll('.menu-magnetic').forEach((el) => {
      el.addEventListener('mousemove', (e) => {
        const rect = el.getBoundingClientRect();
        const x = ((e.clientX - rect.left - rect.width / 2) * 0.14).toFixed(1);
        const y = ((e.clientY - rect.top - rect.height / 2) * 0.14).toFixed(1);
        el.style.transform = `translate3d(${x}px, ${y}px, 0)`;
      }, { passive: true });

      el.addEventListener('mouseleave', () => {
        el.style.transform = 'translate3d(0, 0, 0)';
      });
    });
  }

  // 3. Auto-Pause Marquee CSS Animation When Off-Screen (Saves GPU compositor wakeups!)
  const marquees = document.querySelectorAll('.menu-marquee-track');
  if (marquees.length && 'IntersectionObserver' in window) {
    const mObs = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        entry.target.style.animationPlayState = entry.isIntersecting ? 'running' : 'paused';
      });
    }, { rootMargin: '100px 0px 100px 0px' });
    marquees.forEach((m) => mObs.observe(m));
  }

  // 4. Lazy-Load & Off-Screen Auto-Pause Ambient Videos (0 bytes until scrolled near)
  const ambientVideos = document.querySelectorAll('video[data-ambient-video]');
  if (ambientVideos.length && 'IntersectionObserver' in window) {
    const vidObs = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        const video = entry.target;
        if (entry.isIntersecting) {
          const lazySrc = video.getAttribute('data-video-src');
          if (lazySrc && !video.dataset.loaded) {
            video.dataset.loaded = 'true';
            const srcEl = document.createElement('source');
            srcEl.src = lazySrc;
            srcEl.type = 'video/mp4';
            video.appendChild(srcEl);
            video.load();
          }
          video.play().catch(() => {});
        } else {
          video.pause();
        }
      });
    }, { rootMargin: '360px 0px 360px 0px' });
    ambientVideos.forEach((v) => vidObs.observe(v));
  }

  // 5. Native Cubic Ease-Out Counter Rollup (Zero GSAP dependency!)
  const counters = document.querySelectorAll('[data-counter-target]');
  if (counters.length && 'IntersectionObserver' in window) {
    const counterObs = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        counterObs.unobserve(el);

        const target = parseFloat(el.getAttribute('data-counter-target') || '0');
        const suffix = el.getAttribute('data-counter-suffix') || '';
        const prefix = el.getAttribute('data-counter-prefix') || '';
        const decimals = parseInt(el.getAttribute('data-counter-decimals') || '0', 10);
        const duration = 1100;
        let start = null;

        function step(ts) {
          if (start === null) start = ts;
          const t = Math.min(1, (ts - start) / duration);
          const eased = 1 - Math.pow(1 - t, 3);
          el.textContent = `${prefix}${(target * eased).toFixed(decimals)}${suffix}`;
          if (t < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
      });
    }, { threshold: 0.3 });
    counters.forEach((c) => counterObs.observe(c));
  }

  // 6. Smooth Anchor Scroll
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', (e) => {
      const href = anchor.getAttribute('href');
      if (!href || href === '#') return;
      const target = document.querySelector(href);
      if (!target) return;
      e.preventDefault();
      if (window.__menuLenis) {
        window.__menuLenis.scrollTo(target, { offset: -90, duration: 0.9 });
      } else {
        target.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });
}
