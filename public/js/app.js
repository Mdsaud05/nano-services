/* AnySolution front-end: GSAP + ScrollTrigger cinematic scroll + frame sequences.
   Plain JS so `php artisan serve` works without a Node/Vite build. */

(function () {
  const gsap = window.gsap;
  const ScrollTrigger = window.ScrollTrigger;
  if (!gsap || !ScrollTrigger) return;
  gsap.registerPlugin(ScrollTrigger);

  const prefersReducedMotion =
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isMobile = window.matchMedia && window.matchMedia('(max-width: 640px)').matches;

  const el = (id) => document.getElementById(id);

  // -----------------------------
  // Smooth scroll (Lenis)
  // -----------------------------
  let lenis = null;
  if (window.Lenis && !prefersReducedMotion) {
    try {
      lenis = new window.Lenis({
        lerp: 0.08,
        smoothWheel: true,
        smoothTouch: false,
      });
      lenis.on('scroll', () => ScrollTrigger.update());

      gsap.ticker.add((time) => {
        if (!lenis) return;
        lenis.raf(time * 1000);
      });
      gsap.ticker.lagSmoothing(0);
    } catch (e) {
      lenis = null;
    }
  }

  // -----------------------------
  // Hero parallax + slow waves
  // -----------------------------
  (function initHeroParallax() {
    const left = el('hero-bg-left');
    const right = el('hero-bg-right');
    const wave = el('hero-wave');
    if (!left || !right || !wave) return;
    if (isMobile || prefersReducedMotion) return;

    const setLeftX = gsap.quickTo(left, 'x', { duration: 0.35, ease: 'power3.out' });
    const setLeftY = gsap.quickTo(left, 'y', { duration: 0.35, ease: 'power3.out' });
    const setRightX = gsap.quickTo(right, 'x', { duration: 0.35, ease: 'power3.out' });
    const setRightY = gsap.quickTo(right, 'y', { duration: 0.35, ease: 'power3.out' });
    const setWaveX = gsap.quickTo(wave, 'x', { duration: 0.45, ease: 'power3.out' });
    const setWaveY = gsap.quickTo(wave, 'y', { duration: 0.45, ease: 'power3.out' });

    window.addEventListener(
      'mousemove',
      (e) => {
        const rx = e.clientX / window.innerWidth - 0.5;
        const ry = e.clientY / window.innerHeight - 0.5;
        setLeftX(rx * 16);
        setLeftY(ry * 10);
        setRightX(rx * -10);
        setRightY(ry * 8);
        setWaveX(rx * 22);
        setWaveY(ry * 16);
      },
      { passive: true }
    );
  })();

  // -----------------------------
  // Utilities: canvas image sequence
  // -----------------------------
  function pad2(n) {
    return String(n).padStart(2, '0');
  }

  function drawCover(ctx, img, cw, ch) {
    if (!img || !img.naturalWidth) return;
    const iw = img.naturalWidth;
    const ih = img.naturalHeight;
    const scale = Math.max(cw / iw, ch / ih);
    const drawW = iw * scale;
    const drawH = ih * scale;
    const dx = (cw - drawW) / 2;
    const dy = (ch - drawH) / 2;
    ctx.drawImage(img, dx, dy, drawW, drawH);
  }

  async function loadSequence(urls) {
    const images = urls.map((src) => {
      const img = new Image();
      img.decoding = 'async';
      img.src = src;
      return img;
    });

    // Wait a bit but don't block the whole UI forever.
    const timeoutMs = 6000;
    await Promise.race([
      Promise.all(
        images.map(
          (img) =>
            new Promise((resolve) => {
              if (img.complete && img.naturalWidth) return resolve();
              img.onload = () => resolve();
              img.onerror = () => resolve();
            })
        )
      ),
      new Promise((resolve) => setTimeout(resolve, timeoutMs)),
    ]);

    return images;
  }

  function initCanvasSequence({
    canvas,
    pinEl,
    urls,
    onStep,
    onProgress,
    stepCount,
    placeholderOpacity = 1,
  }) {
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let dpr = 1;
    let cw = 0;
    let ch = 0;

    let images = [];
    let imagesReady = false;

    let latestProgress = 0;
    let rafScheduled = false;
    let lastStep = -1;

    function resize() {
      dpr = Math.max(1, Math.min(2, window.devicePixelRatio || 1));
      const rect = canvas.getBoundingClientRect();
      cw = Math.max(1, Math.floor(rect.width));
      ch = Math.max(1, Math.floor(rect.height));
      canvas.width = Math.floor(cw * dpr);
      canvas.height = Math.floor(ch * dpr);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    function drawAt(progress01) {
      if (!images || images.length === 0) return;
      if (!imagesReady) return;

      const max = images.length - 1;
      const t = Math.max(0, Math.min(1, progress01));
      const f = t * max;
      const idx0 = Math.max(0, Math.min(max, Math.floor(f)));
      const idx1 = Math.max(0, Math.min(max, idx0 + 1));
      const mix = f - idx0;

      // Backfill (keeps canvas crisp on transparent backgrounds).
      ctx.clearRect(0, 0, cw, ch);
      ctx.globalAlpha = 1;

      // Crossfade between adjacent frames for buttery transitions.
      ctx.globalAlpha = 1 - mix;
      drawCover(ctx, images[idx0], cw, ch);

      ctx.globalAlpha = mix;
      drawCover(ctx, images[idx1], cw, ch);
      ctx.globalAlpha = 1;
    }

    function scheduleDraw() {
      if (rafScheduled) return;
      rafScheduled = true;
      requestAnimationFrame(() => {
        rafScheduled = false;
        drawAt(latestProgress);
      });
    }

    // Start loading sequence images.
    resize();
    canvas.style.opacity = placeholderOpacity;
    loadSequence(urls)
      .then((imgs) => {
        images = imgs;
        imagesReady = true;
        // Draw first frame quickly.
        drawAt(0);
      })
      .catch(() => {});

    function setStepFromProgress(progress01) {
      const step = Math.max(0, Math.min(stepCount - 1, Math.floor(progress01 * stepCount)));
      if (step === lastStep) return;
      lastStep = step;
      if (typeof onStep === 'function') onStep(step, progress01);
    }

    // ScrollTrigger pin + progress driver.
    ScrollTrigger.create({
      trigger: canvas.closest('section') || canvas.parentElement,
      start: 'top top',
      end: '+=2400',
      pin: pinEl,
      scrub: true,
      anticipatePin: 1,
      invalidateOnRefresh: true,
      onRefresh: resize,
      onUpdate: (self) => {
        latestProgress = self.progress;
        setStepFromProgress(latestProgress);

        if (typeof onProgress === 'function') onProgress(latestProgress);
        scheduleDraw();
      },
    });

    window.addEventListener('resize', () => {
      resize();
      scheduleDraw();
    });
  }

  // -----------------------------
  // Tiffin sequence: Bowl -> Ingredients -> Full
  // -----------------------------
  (function initTiffin() {
    const section = el('tiffin');
    const canvas = el('tiffin-canvas');
    const pinEl = document.querySelector('.tiffin-pin');
    const animTarget = section.querySelector('.tiffin-viewport');
    const labelEmpty = el('tiffin-label-empty');
    const labelIngredients = el('tiffin-label-ingredients');
    const labelFull = el('tiffin-label-full');
    if (!section || !canvas || !pinEl || !labelEmpty || !labelIngredients || !labelFull) return;

    const fallbackEnabled = isMobile || prefersReducedMotion;

    if (fallbackEnabled) {
      // Lightweight: step-by-step fade using fallback images.
      const emptyImg = el('tiffin-img-empty');
      const ingredientsImg = el('tiffin-img-ingredients');
      const fullImg = el('tiffin-img-full');
      const glow = section.querySelector('.tiffin-glow');

      gsap.set([ingredientsImg, fullImg].filter(Boolean), { autoAlpha: 0 });
      gsap.set(emptyImg, { autoAlpha: 1 });

      gsap.set([labelIngredients, labelFull], { autoAlpha: 0 });

      ScrollTrigger.create({
        trigger: '#tiffin',
        start: 'top top',
        end: '+=2400',
        scrub: true,
        onUpdate: (self) => {
          const p = self.progress;
          const step = Math.max(0, Math.min(2, Math.floor(p * 3)));
          if (glow) gsap.set(glow, { opacity: 0.2 + p * 0.8 });

          if (step === 0) {
            gsap.set([emptyImg, labelEmpty], { autoAlpha: 1 });
            gsap.set([ingredientsImg, fullImg, labelIngredients, labelFull], { autoAlpha: 0 });
          } else if (step === 1) {
            gsap.set([emptyImg, labelEmpty], { autoAlpha: 0 });
            gsap.set([ingredientsImg, labelIngredients], { autoAlpha: 1 });
            gsap.set([fullImg, labelFull], { autoAlpha: 0 });
          } else {
            gsap.set([emptyImg, ingredientsImg, labelEmpty, labelIngredients], { autoAlpha: 0 });
            gsap.set([fullImg, labelFull], { autoAlpha: 1 });
          }
        },
      });

      return;
    }

    // Desktop cinematic sequence.
    gsap.set(labelEmpty, { autoAlpha: 1, y: 0, filter: 'blur(0px)' });
    gsap.set([labelIngredients, labelFull], { autoAlpha: 0, y: 16, filter: 'blur(10px)' });

    const urls = Array.from({ length: 13 }, (_, i) => `/images/tiffin/tiffin-seq-${pad2(i)}.jpg`);

    initCanvasSequence({
      canvas,
      pinEl,
      urls,
      stepCount: 3,
      onStep: (step, p) => {
        if (step === 0) {
          gsap.to(labelEmpty, { autoAlpha: 1, y: 0, filter: 'blur(0px)', duration: 0.25, overwrite: true });
          gsap.to([labelIngredients, labelFull], { autoAlpha: 0, y: 16, filter: 'blur(10px)', duration: 0.25, overwrite: true });
        } else if (step === 1) {
          gsap.to(labelEmpty, { autoAlpha: 0, y: -10, filter: 'blur(10px)', duration: 0.25, overwrite: true });
          gsap.to(labelIngredients, { autoAlpha: 1, y: 0, filter: 'blur(0px)', duration: 0.25, overwrite: true });
          gsap.to(labelFull, { autoAlpha: 0, y: 16, filter: 'blur(10px)', duration: 0.25, overwrite: true });
        } else {
          gsap.to([labelEmpty, labelIngredients], { autoAlpha: 0, y: -10, filter: 'blur(10px)', duration: 0.25, overwrite: true });
          gsap.to(labelFull, { autoAlpha: 1, y: 0, filter: 'blur(0px)', duration: 0.25, overwrite: true });
        }
      },
      onProgress: (p) => {
        // Parallax + cinematic zoom/rotate
        const scale = 1 + p * 0.2;
        const y = (1 - p) * 14;
        const rot = (p - 0.5) * 2.5;
        if (animTarget) {
          animTarget.style.transform = `translate3d(0, ${y}px, 0) scale(${scale}) rotate(${rot}deg)`;
        }

        // Warm glow ramps with progress.
        const glow = section.querySelector('.tiffin-glow');
        if (glow) gsap.set(glow, { opacity: 0.15 + p * 0.85 });

        // Text content drifts slightly at a different speed (Apple-like parallax feel).
        const drift = (1 - p) * 10;
        gsap.set(section.querySelector('.tiffin-text'), { y: drift * 0.25 });
      },
    });
  })();

  // -----------------------------
  // Electrical sequence: Wire -> Spark -> Explosion
  // -----------------------------
  (function initElectrical() {
    const section = el('electrical');
    const canvas = el('electrical-canvas');
    const pinEl = document.querySelector('.electrical-pin');
    const wirePath = el('electrical-wire-path');
    const glow = el('electrical-glow');

    const labelWire = el('electrical-label-wire');
    const labelSpark = el('electrical-label-spark');
    const labelExplosion = el('electrical-label-explosion');
    const icons = ['icon-fan', 'icon-switch', 'icon-wiring', 'icon-repair'].map((id) => el(id)).filter(Boolean);
    const animTarget = section.querySelector('.electrical-viewport');

    if (!section || !canvas || !pinEl || !wirePath || !labelWire || !labelSpark || !labelExplosion) return;

    const fallbackEnabled = isMobile || prefersReducedMotion;
    if (fallbackEnabled) {
      const imgWire = el('electrical-img-wire');
      const imgPulse = el('electrical-img-pulse');
      const imgRepair = el('electrical-img-repair');

      gsap.set([imgPulse, imgRepair].filter(Boolean), { autoAlpha: 0 });
      gsap.set(imgWire, { autoAlpha: 1 });
      icons.forEach((icon) => gsap.set(icon, { autoAlpha: 0 }));

      ScrollTrigger.create({
        trigger: '#electrical',
        start: 'top top',
        end: '+=2400',
        scrub: true,
        onUpdate: (self) => {
          const p = self.progress;
          const step = Math.max(0, Math.min(2, Math.floor(p * 3)));
          gsap.set(glow, { opacity: 0.15 + p * 0.85 });

          if (step === 0) {
            gsap.set([imgWire, labelWire], { autoAlpha: 1 });
            gsap.set([imgPulse, imgRepair, labelSpark, labelExplosion], { autoAlpha: 0 });
            if (icons[0]) gsap.set(icons[0], { autoAlpha: 1 });
          } else if (step === 1) {
            gsap.set([imgWire, labelWire], { autoAlpha: 0 });
            gsap.set([imgPulse, labelSpark], { autoAlpha: 1 });
            gsap.set([imgRepair, labelExplosion], { autoAlpha: 0 });
            if (icons[1]) gsap.set(icons[1], { autoAlpha: 1 });
          } else {
            gsap.set([imgWire, imgPulse, labelWire, labelSpark], { autoAlpha: 0 });
            gsap.set([imgRepair, labelExplosion], { autoAlpha: 1 });
            icons.forEach((icon, idx) => gsap.set(icon, { autoAlpha: idx <= 2 ? 1 : 0 }));
          }
        },
      });
      return;
    }

    // SVG wire dash setup for electricity flow.
    gsap.set([labelWire, labelSpark, labelExplosion], { autoAlpha: 0, y: 16, filter: 'blur(10px)' });
    gsap.set(labelWire, { autoAlpha: 1, y: 0, filter: 'blur(0px)' });

    const length = typeof wirePath.getTotalLength === 'function' ? wirePath.getTotalLength() : 1200;
    gsap.set(wirePath, {
      strokeDasharray: length,
      strokeDashoffset: length,
    });
    if (glow) gsap.set(glow, { opacity: 0 });
    icons.forEach((icon) => gsap.set(icon, { autoAlpha: 0, y: 18, filter: 'blur(12px)' }));

    const urls = Array.from({ length: 13 }, (_, i) => `/images/electrical/electrical-seq-${pad2(i)}.jpg`);

    let lastIconIdx = -1;

    initCanvasSequence({
      canvas,
      pinEl,
      urls,
      stepCount: 3,
      onStep: (step) => {
        const map = {
          0: labelWire,
          1: labelSpark,
          2: labelExplosion,
        };
        const active = map[step];
        [labelWire, labelSpark, labelExplosion].forEach((lbl) => {
          if (!lbl) return;
          gsap.to(lbl, {
            autoAlpha: lbl === active ? 1 : 0,
            y: lbl === active ? 0 : 16,
            filter: 'blur(' + (lbl === active ? 0 : 10) + 'px)',
            duration: 0.25,
            overwrite: true,
          });
        });
      },
      onProgress: (p) => {
        // Electricity flow: stroke follows scroll progress.
        const offset = length * (1 - p);
        wirePath.style.strokeDashoffset = String(offset);

        // Neon glow.
        if (glow) {
          const op = 0.15 + p * 0.85;
          gsap.set(glow, { opacity: op });
          glow.style.transform = `scale(${1 + p * 0.03})`;
        }

        // Zoom-in + slight downward drift.
        const scale = 1 + p * 0.15;
        const y = (1 - p) * 10;
        const rot = (p - 0.5) * -2.2;
        if (animTarget) {
          animTarget.style.transform = `translate3d(0, ${y}px, 0) scale(${scale}) rotate(${rot}deg)`;
        }

        // Parallax for text (slower than the pinned image).
        const text = section.querySelector('.electrical-text');
        if (text) gsap.set(text, { y: (1 - p) * 10 * 0.18 });

        // Icon sequence (fan -> switch -> wiring -> repair)
        const iconIdx = Math.max(0, Math.min(3, Math.floor(p * 4)));
        if (iconIdx !== lastIconIdx) {
          lastIconIdx = iconIdx;
          icons.forEach((icon, idx) => {
            const show = idx <= iconIdx;
            gsap.to(icon, {
              autoAlpha: show ? 1 : 0,
              y: show ? 0 : 18,
              filter: 'blur(' + (show ? 0 : 12) + 'px)',
              duration: 0.25,
              overwrite: true,
            });
          });
        }
      },
    });
  })();

  // -----------------------------
  // Service cards reveal
  // -----------------------------
  (function initCards() {
    const cards = document.querySelectorAll('.nano-service-card');
    if (!cards || cards.length === 0) return;
    if (prefersReducedMotion) return;

    ScrollTrigger.batch('.nano-service-card', {
      start: 'top 85%',
      onEnter: (batch) => {
        gsap.fromTo(
          batch,
          { autoAlpha: 0, y: 22, filter: 'blur(10px)' },
          { autoAlpha: 1, y: 0, filter: 'blur(0px)', duration: 0.7, stagger: 0.12, overwrite: true }
        );
      },
    });
  })();

  // -----------------------------
  // Immersive canvas: particles + sparks
  // -----------------------------
  (function initImmersiveCanvas() {
    const canvas = el('immersive-canvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let w = 0;
    let h = 0;
    let dpr = 1;

    const rand = (a, b) => a + Math.random() * (b - a);
    const clamp = (v, a, b) => Math.max(a, Math.min(b, v));

    let intensity = 0.1; // 0..1
    let last = performance.now();
    let particles = [];
    let sparks = [];
    let rafId = 0;

    function resize() {
      dpr = Math.max(1, Math.min(2, window.devicePixelRatio || 1));
      const rect = canvas.getBoundingClientRect();
      w = Math.max(1, Math.floor(rect.width));
      h = Math.max(1, Math.floor(rect.height));
      canvas.width = Math.floor(w * dpr);
      canvas.height = Math.floor(h * dpr);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    function spawnFoodParticle() {
      const isYellow = Math.random() > 0.45;
      const color = isYellow ? '255,195,0' : '255,153,51';
      return {
        x: rand(0, w),
        y: rand(0, h),
        vx: rand(-0.18, 0.22),
        vy: rand(-0.16, 0.18),
        r: rand(1.2, 3.2),
        color,
        life: rand(0.4, 1.0),
        wobble: rand(0, Math.PI * 2),
      };
    }

    function spawnSpark() {
      const startX = rand(0.1 * w, 0.9 * w);
      const startY = rand(0.15 * h, 0.85 * h);
      const angle = rand(-Math.PI * 0.45, -Math.PI * 0.9);
      const speed = rand(1.8, 3.6) * (0.6 + intensity);
      return {
        x: startX,
        y: startY,
        vx: Math.cos(angle) * speed,
        vy: Math.sin(angle) * speed,
        len: rand(14, 28),
        age: 0,
        maxAge: rand(0.25, 0.55),
      };
    }

    function init() {
      resize();

      const baseCount = Math.floor((w * h) / 18000);
      const count = clamp(baseCount, 60, 190);
      particles = [];
      sparks = [];

      for (let i = 0; i < count; i++) particles.push(spawnFoodParticle());

      ScrollTrigger.create({
        trigger: '#immersive',
        start: 'top top',
        end: 'bottom bottom',
        onUpdate: (self) => {
          intensity = self.progress;
        },
      });
    }

    function drawParticles(dt) {
      // Slow trail effect.
      ctx.globalCompositeOperation = 'source-over';
      ctx.fillStyle = 'rgba(13,13,13,0.18)';
      ctx.fillRect(0, 0, w, h);

      ctx.globalCompositeOperation = 'lighter';

      const flow = 0.5 + intensity * 1.8;

      for (let i = 0; i < particles.length; i++) {
        const p = particles[i];
        p.wobble += dt * 1.8;
        p.x += p.vx * flow * dt * 60;
        p.y += (p.vy + Math.sin(p.wobble) * 0.08) * flow * dt * 60;

        // Soft wrap.
        if (p.x < -10) p.x = w + 10;
        if (p.x > w + 10) p.x = -10;
        if (p.y < -10) p.y = h + 10;
        if (p.y > h + 10) p.y = -10;

        const alpha = clamp(0.15 + intensity * 0.65, 0, 0.95) * p.life;
        ctx.beginPath();
        ctx.fillStyle = `rgba(${p.color},${alpha})`;
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fill();
      }

      // Sparks
      ctx.strokeStyle = `rgba(0,229,255,${clamp(0.05 + intensity * 0.55, 0, 0.9)})`;
      ctx.lineWidth = 1.4;

      for (let i = sparks.length - 1; i >= 0; i--) {
        const s = sparks[i];
        s.age += dt;
        s.x += s.vx * dt * 60;
        s.y += s.vy * dt * 60;

        const t = s.age / s.maxAge;
        const a = clamp(1 - t, 0, 1) * (0.35 + intensity * 0.65);
        ctx.globalAlpha = a;

        const dx = -s.vx;
        const dy = -s.vy;
        const len = Math.max(6, s.len * (0.4 + intensity));
        const mag = Math.max(0.001, Math.hypot(dx, dy));
        const ux = dx / mag;
        const uy = dy / mag;

        ctx.beginPath();
        ctx.moveTo(s.x, s.y);
        ctx.lineTo(s.x + ux * len, s.y + uy * len);
        ctx.stroke();

        ctx.globalAlpha = 1;

        if (s.age >= s.maxAge) sparks.splice(i, 1);
      }
    }

    function frame(now) {
      const dt = Math.min(0.05, (now - last) / 1000);
      last = now;

      if (!prefersReducedMotion) {
        const spawnChance = 0.012 + intensity * 0.11;
        if (Math.random() < spawnChance) sparks.push(spawnSpark());
      }

      drawParticles(dt);
      rafId = window.requestAnimationFrame(frame);
    }

    init();

    // Draw one initial frame so there isn't an empty canvas flash.
    ctx.fillStyle = 'rgba(13,13,13,0.2)';
    ctx.fillRect(0, 0, w, h);

    rafId = window.requestAnimationFrame(frame);

    window.addEventListener('resize', () => {
      init();
    });
  })();
})();

