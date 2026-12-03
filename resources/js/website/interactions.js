/**
 * MENU — Ultra-Lean Zero-GC Tactile Interactions
 * - Single RAF-throttled scroll listener for progress bar + smart navbar
 * - gsap.quickTo() magnetic CTAs (zero tween allocations per mousemove)
 * - Lazy-loaded & off-screen auto-paused ambient videos
 * - Animated counters & smooth anchor scroll
 */
import { gsap } from 'gsap';

export function initInteractions() {
  const isDesktop = window.matchMedia('(pointer: fine)').matches && window.innerWidth >= 1024;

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

  // 2. Zero-Allocation Magnetic Buttons (gsap.quickTo — Desktop Only)
  if (isDesktop) {
    document.querySelectorAll('.menu-magnetic').forEach((el) => {
      const xTo = gsap.quickTo(el, 'x', { duration: 0.35, ease: 'power3.out' });
      const yTo = gsap.quickTo(el, 'y', { duration: 0.35, ease: 'power3.out' });

      el.addEventListener('mousemove', (e) => {
        const rect = el.getBoundingClientRect();
        xTo((e.clientX - rect.left - rect.width / 2) * 0.16);
        yTo((e.clientY - rect.top - rect.height / 2) * 0.16);
      }, { passive: true });

      el.addEventListener('mouseleave', () => {
        xTo(0);
        yTo(0);
      });
    });
  }

  // 3. Lazy-Load & Off-Screen Auto-Pause Ambient Videos (0 bytes until scrolled near)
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
    }, { rootMargin: '400px 0px 400px 0px' });
    ambientVideos.forEach((v) => vidObs.observe(v));
  }

  // 4. Smooth Counter Rollup on Viewport Entry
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

        const obj = { val: 0 };
        gsap.to(obj, {
          val: target,
          duration: 1.25,
          ease: 'power3.out',
          onUpdate: () => {
            el.textContent = `${prefix}${obj.val.toFixed(decimals)}${suffix}`;
          },
        });
      });
    }, { threshold: 0.3 });
    counters.forEach((c) => counterObs.observe(c));
  }

  // 5. Smooth Anchor Scroll
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', (e) => {
      const href = anchor.getAttribute('href');
      if (!href || href === '#') return;
      const target = document.querySelector(href);
      if (!target) return;
      e.preventDefault();
      if (window.__menuLenis) {
        window.__menuLenis.scrollTo(target, { offset: -90, duration: 0.95 });
      } else {
        target.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });
}
