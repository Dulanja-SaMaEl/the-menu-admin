/**
 * MENU — Glaciar × Monolith Tactile Interactions
 * - Top gold scroll progress hairline
 * - Smart hide/show frosted navbar
 * - Magnetic CTA springs (desktop)
 * - Subtle 3D tilt depth cards (desktop)
 * - Specular gold shimmer sweep on viewport entry
 * - Off-screen auto-pause for ambient background videos
 * - Animated numeric counters
 */
import { gsap } from 'gsap';

export function initInteractions() {
  const isDesktop = window.matchMedia('(pointer: fine)').matches && window.innerWidth >= 1024;
  const reducedMotion = false;

  // 1. Top Gold Scroll Progress Bar
  const progressBar = document.querySelector('.menu-scroll-progress');
  if (progressBar) {
    window.addEventListener('scroll', () => {
      const winScroll = document.documentElement.scrollTop || document.body.scrollTop;
      const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      const scrolled = height > 0 ? Math.min(1, Math.max(0, winScroll / height)) : 0;
      progressBar.style.transform = `scaleX(${scrolled})`;
    }, { passive: true });
  }

  // 2. Smart Floating Navbar (Transparent -> Frosted -> Hide on fast down -> Show on up)
  const nav = document.getElementById('website-nav');
  if (nav) {
    let lastScroll = 0;
    window.addEventListener('scroll', () => {
      const currentScroll = window.scrollY || 0;
      if (currentScroll > 36) {
        nav.classList.add('nav-scrolled');
      } else {
        nav.classList.remove('nav-scrolled');
      }

      if (currentScroll > 420 && currentScroll > lastScroll + 12) {
        nav.classList.add('nav-hidden');
      } else if (currentScroll < lastScroll - 6 || currentScroll < 120) {
        nav.classList.remove('nav-hidden');
      }
      lastScroll = currentScroll;
    }, { passive: true });
  }

  // 3. Magnetic Buttons (Glaciar Spring Physics)
  if (isDesktop && !reducedMotion) {
    const magnetics = document.querySelectorAll('.menu-magnetic');
    magnetics.forEach((el) => {
      el.addEventListener('mousemove', (e) => {
        const rect = el.getBoundingClientRect();
        const relX = e.clientX - rect.left - rect.width / 2;
        const relY = e.clientY - rect.top - rect.height / 2;
        gsap.to(el, {
          x: relX * 0.2,
          y: relY * 0.2,
          duration: 0.3,
          ease: 'power2.out',
          overwrite: 'auto',
        });
      });

      el.addEventListener('mouseleave', () => {
        gsap.to(el, {
          x: 0,
          y: 0,
          duration: 0.65,
          ease: 'elastic.out(1, 0.42)',
          overwrite: 'auto',
        });
      });
    });
  }

  // 4. Subtle 3D Tilt Cards (Desktop)
  if (isDesktop && !reducedMotion) {
    const tiltCards = document.querySelectorAll('.menu-card-3d');
    tiltCards.forEach((card) => {
      const img = card.querySelector('.menu-card-img');

      card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left - rect.width / 2;
        const y = e.clientY - rect.top - rect.height / 2;
        const rotX = (y / (rect.height / 2)) * -3.5;
        const rotY = (x / (rect.width / 2)) * 3.5;

        gsap.to(card, {
          rotateX: rotX,
          rotateY: rotY,
          transformPerspective: 950,
          duration: 0.35,
          ease: 'power1.out',
          overwrite: 'auto',
        });

        if (img) {
          gsap.to(img, {
            scale: 1.06,
            x: (x / rect.width) * 7,
            y: (y / rect.height) * 7,
            duration: 0.4,
            ease: 'power1.out',
            overwrite: 'auto',
          });
        }
      });

      card.addEventListener('mouseleave', () => {
        gsap.to(card, {
          rotateX: 0,
          rotateY: 0,
          duration: 0.65,
          ease: 'power3.out',
          overwrite: 'auto',
        });
        if (img) {
          gsap.to(img, {
            scale: 1,
            x: 0,
            y: 0,
            duration: 0.65,
            ease: 'power3.out',
            overwrite: 'auto',
          });
        }
      });
    });
  }

  // 5. Specular Shimmer Sweep on Scroll Entry
  const shimmerCards = document.querySelectorAll('.menu-shimmer-card');
  if (shimmerCards.length && 'IntersectionObserver' in window && !reducedMotion) {
    const shimmerObs = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('shimmer-active');
          shimmerObs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.25 });
    shimmerCards.forEach((card) => shimmerObs.observe(card));
  }

  // 6. Lazy-Load & Auto-Pause Ambient Videos When Off-Screen (0 bytes transferred until scrolled near!)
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

  // 7. Smooth Counter Rollup on Viewport Entry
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

        if (reducedMotion) {
          el.textContent = `${prefix}${target.toFixed(decimals)}${suffix}`;
          return;
        }

        const obj = { val: 0 };
        gsap.to(obj, {
          val: target,
          duration: 1.5,
          ease: 'power3.out',
          onUpdate: () => {
            el.textContent = `${prefix}${obj.val.toFixed(decimals)}${suffix}`;
          },
        });
      });
    }, { threshold: 0.3 });
    counters.forEach((c) => counterObs.observe(c));
  }

  // 8. Smooth Anchor Scroll via Lenis
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', (e) => {
      const href = anchor.getAttribute('href');
      if (!href || href === '#') return;
      const target = document.querySelector(href);
      if (!target) return;
      e.preventDefault();
      if (window.__menuLenis) {
        window.__menuLenis.scrollTo(target, { offset: -90, duration: 1.15 });
      } else {
        target.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });
}
