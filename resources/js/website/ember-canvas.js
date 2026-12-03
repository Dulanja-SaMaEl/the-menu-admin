/**
 * MENU — Subtle Ambient Warm Gold Spice Motes Canvas
 * Restrained luxury atmosphere layered softly over the 3D hero stage.
 * Automatically pauses when scrolled out of view.
 */
export function initGoldEmberCanvas() {
  const canvas = document.getElementById('menu-ember-canvas');
  const stage = document.getElementById('menu-3d-stage');
  if (!canvas || !stage) return;

  const ctx = canvas.getContext('2d');
  if (!ctx) return;

  let width = 0;
  let height = 0;

  function resize() {
    width = canvas.width = stage.clientWidth || window.innerWidth;
    height = canvas.height = stage.clientHeight || window.innerHeight;
  }
  resize();

  let rTimer = null;
  window.addEventListener('resize', () => {
    clearTimeout(rTimer);
    rTimer = setTimeout(resize, 150);
  }, { passive: true });

  const count = window.innerWidth < 768 ? 14 : 26;
  const motes = Array.from({ length: count }, () => ({
    x: Math.random() * width,
    y: Math.random() * height,
    r: 0.9 + Math.random() * 1.9,
    vy: -(0.18 + Math.random() * 0.42),
    vx: (Math.random() - 0.5) * 0.22,
    alpha: 0.16 + Math.random() * 0.42,
    phase: Math.random() * Math.PI * 2,
  }));

  let running = true;
  let rafId = null;

  function render(t) {
    if (!running) return;
    ctx.clearRect(0, 0, width, height);

    for (let i = 0; i < motes.length; i++) {
      const p = motes[i];
      p.y += p.vy;
      p.x += p.vx + Math.sin(t * 0.0009 + p.phase) * 0.2;
      if (p.y < -12) {
        p.y = height + 12;
        p.x = Math.random() * width;
      }
      if (p.x < -12) p.x = width + 12;
      if (p.x > width + 12) p.x = -12;

      const pulse = 0.65 + 0.35 * Math.sin(t * 0.0022 + p.phase);
      const grad = ctx.createRadialGradient(p.x, p.y, 0, p.x, p.y, p.r * 3.0);
      grad.addColorStop(0, `rgba(255, 241, 206, ${(p.alpha * pulse).toFixed(3)})`);
      grad.addColorStop(0.5, `rgba(201, 160, 80, ${(p.alpha * 0.55 * pulse).toFixed(3)})`);
      grad.addColorStop(1, 'rgba(201, 160, 80, 0)');
      ctx.fillStyle = grad;
      ctx.beginPath();
      ctx.arc(p.x, p.y, p.r * 3.0, 0, Math.PI * 2);
      ctx.fill();
    }

    rafId = requestAnimationFrame(render);
  }

  if ('IntersectionObserver' in window) {
    const obs = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        running = entry.isIntersecting;
        if (running) {
          if (!rafId) rafId = requestAnimationFrame(render);
        } else if (rafId) {
          cancelAnimationFrame(rafId);
          rafId = null;
        }
      });
    }, { rootMargin: '160px 0px 160px 0px' });
    obs.observe(stage);
  }

  rafId = requestAnimationFrame(render);
}
