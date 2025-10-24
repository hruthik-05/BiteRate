(function () {
  // Theme persistence
  const THEME_KEY = 'biterate-theme';
  const root = document.documentElement;
  const body = document.body;
  const saved = localStorage.getItem(THEME_KEY);
  // Default to light theme if nothing saved
  if (saved === 'light' || saved === null) {
    body.classList.add('theme-light');
  } else {
    body.classList.remove('theme-light');
  }

  // Toggle handler
  function applyTheme(next) {
    if (next === 'light') body.classList.add('theme-light');
    else body.classList.remove('theme-light');
    localStorage.setItem(THEME_KEY, next);
  }

  const toggleBtn = document.getElementById('themeToggle');
  if (toggleBtn) {
    // Set initial state
    toggleBtn.setAttribute('aria-pressed', body.classList.contains('theme-light') ? 'true' : 'false');
    toggleBtn.addEventListener('click', () => {
      const next = body.classList.contains('theme-light') ? 'dark' : 'light';
      applyTheme(next);
      toggleBtn.setAttribute('aria-pressed', next === 'light' ? 'true' : 'false');
    });
  }

  // Entry animation for hero 3D text
  const heroTitle = document.getElementById('heroTitle');
  if (heroTitle) {
    requestAnimationFrame(() => heroTitle.classList.add('in'));
  }

  // Simple particles background (lightweight)
  const canvas = document.getElementById('particlesCanvas');
  const ctx = canvas ? canvas.getContext('2d') : null;
  let particles = [];
  function resize() {
    if (!canvas) return;
    canvas.width = canvas.offsetWidth;
    canvas.height = canvas.offsetHeight;
  }
  function makeParticles() {
    if (!canvas) return;
    const count = Math.floor((canvas.width * canvas.height) / 22000);
    particles = Array.from({ length: count }, () => ({
      x: Math.random() * canvas.width,
      y: Math.random() * canvas.height,
      r: Math.random() * 1.8 + 0.6,
      vx: (Math.random() - 0.5) * 0.3,
      vy: (Math.random() - 0.5) * 0.3,
      a: Math.random() * 0.5 + 0.2,
    }));
  }
  function step() {
    if (!ctx || !canvas) return;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.fillStyle = 'rgba(232,93,42,0.5)';
    particles.forEach(p => {
      p.x += p.vx; p.y += p.vy;
      if (p.x < 0 || p.x > canvas.width) p.vx *= -1;
      if (p.y < 0 || p.y > canvas.height) p.vy *= -1;
      ctx.globalAlpha = p.a;
      ctx.beginPath();
      ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
      ctx.fill();
    });
    requestAnimationFrame(step);
  }
  if (canvas) {
    const ro = new ResizeObserver(() => { resize(); makeParticles(); });
    ro.observe(canvas);
    resize();
    makeParticles();
    step();
  }

  // Floating shapes parallax
  const shapes = document.querySelectorAll('.floating-shapes .shape');
  window.addEventListener('mousemove', (e) => {
    const mx = (e.clientX / window.innerWidth) - 0.5;
    const my = (e.clientY / window.innerHeight) - 0.5;
    shapes.forEach((el, i) => {
      const depth = (i + 1) * 5;
      el.style.transform = `translate3d(${mx * depth}px, ${my * depth}px, 0)`;
    });
  });

  // Scroll reveal
  const io = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add('reveal-in');
    });
  }, { threshold: 0.15 });
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));

  // 3D Tilt interactions
  // Prefer VanillaTilt if present; otherwise use a lightweight fallback
  const tiltSelectors = ['.feature-card', '.card', '.dish-card'];
  if (window.VanillaTilt) {
    const elements = document.querySelectorAll(tiltSelectors.join(','));
    if (elements.length) {
      window.VanillaTilt.init(elements, {
        max: 10,
        speed: 300,
        glare: true,
        'max-glare': 0.15,
        scale: 1.02,
        perspective: 900,
      });
    }
  } else {
    // Fallback tilt: pointer-based transform with requestAnimationFrame
    const ease = (a, b, n) => (1 - n) * a + n * b;
    const clamp = (v, min, max) => Math.max(min, Math.min(max, v));
    document.querySelectorAll(tiltSelectors.join(',')).forEach(el => {
      let rx = 0, ry = 0, orx = 0, ory = 0; // target and rendered
      let raf = null;
      const max = 10; // degrees
      const scale = 1.02;
      function animate() {
        orx = ease(orx, rx, 0.14);
        ory = ease(ory, ry, 0.14);
        el.style.transform = `perspective(900px) rotateX(${orx}deg) rotateY(${ory}deg) scale(${scale})`;
        raf = requestAnimationFrame(animate);
      }
      function onEnter() {
        if (raf == null) raf = requestAnimationFrame(animate);
        el.style.willChange = 'transform';
      }
      function onMove(e) {
        const rect = el.getBoundingClientRect();
        const px = (e.clientX - rect.left) / rect.width;  // 0..1
        const py = (e.clientY - rect.top) / rect.height; // 0..1
        ry = clamp((px - 0.5) * (max * 2), -max, max);
        rx = clamp((0.5 - py) * (max * 2), -max, max);
      }
      function onLeave() {
        rx = 0; ry = 0;
        el.style.willChange = '';
        if (raf) { cancelAnimationFrame(raf); raf = null; }
        el.style.transform = '';
      }
      el.addEventListener('mouseenter', onEnter);
      el.addEventListener('mousemove', onMove);
      el.addEventListener('mouseleave', onLeave);
      // Touch support
      el.addEventListener('touchstart', (e) => { if (e.touches[0]) onEnter(); });
      el.addEventListener('touchmove', (e) => { if (e.touches[0]) onMove(e.touches[0]); });
      el.addEventListener('touchend', onLeave);
    });
  }
})();
