// Sterrenhemel die versnelt als je scrollt, en de stapel tekening -> illustratie -> film.
{
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const c = document.getElementById('sky');
  if (c) {
    const ctx = c.getContext('2d');
    let W = 0, H = 0, stars = [], speed = 0.6, lastY = scrollY;
    const resize = () => {
      W = c.width = innerWidth * devicePixelRatio; H = c.height = innerHeight * devicePixelRatio;
      stars = Array.from({ length: Math.min(320, Math.round(innerWidth / 4)) }, () => ({ x: (Math.random() - .5) * W, y: (Math.random() - .5) * H, z: Math.random() * W }));
    };
    resize(); addEventListener('resize', resize);
    const draw = () => {
      if (document.documentElement.classList.contains('w3d')) { requestAnimationFrame(draw); return; }
      const dy = Math.abs(scrollY - lastY); lastY = scrollY;
      speed += ((reduce ? 0 : 0.6 + Math.min(dy, 120) * 0.35) - speed) * 0.08;
      ctx.clearRect(0, 0, W, H);
      for (const s of stars) {
        const pz = s.z; s.z -= speed * devicePixelRatio * 4;
        if (s.z < 1) { s.x = (Math.random() - .5) * W; s.y = (Math.random() - .5) * H; s.z = W; continue; }
        const k = W / 2 / s.z, pk = W / 2 / pz;
        const x = s.x * k + W / 2, y = s.y * k + H / 2, px = s.x * pk + W / 2, py = s.y * pk + H / 2;
        const a = Math.min(1, 1.4 - s.z / W);
        ctx.strokeStyle = `rgba(251,175,213,${a})`; ctx.lineWidth = Math.max(1, 2.2 * (1 - s.z / W)) * devicePixelRatio;
        ctx.beginPath(); ctx.moveTo(px, py); ctx.lineTo(x, y); ctx.stroke();
      }
      requestAnimationFrame(draw);
    };
    requestAnimationFrame(draw);
  }

  // Elke stapel: knoppen 1-2-3 en klikken op het beeld gaan een stap verder.
  for (const st of document.querySelectorAll('[data-stack]')) {
    const layers = [...st.querySelectorAll('.layer')];
    const btns = [...st.parentElement.querySelectorAll('.steps button')];
    let cur = 0;
    const go = i => {
      cur = (i + layers.length) % layers.length;
      layers.forEach((l, j) => {
        l.classList.toggle('on', j === cur); l.classList.toggle('past', j < cur);
        const v = l.querySelector('video');
        if (v) { if (j === cur) { v.currentTime = 0; v.play().catch(() => {}); } else v.pause(); }
      });
      btns.forEach((b, j) => b.setAttribute('aria-pressed', j === cur));
    };
    btns.forEach((b, j) => b.addEventListener('click', () => go(j)));
    st.addEventListener('click', e => { if (e.target.closest('video[controls]')) return; go(cur + 1); });
    go(0);
  }

  // Levels vliegen in beeld: schaal, helderheid en het pad aan de zijkant volgen het scrollen.
  const lv = [...document.querySelectorAll('.level')];
  const dots = [...document.querySelectorAll('.rail a')];
  const fill = document.getElementById('railfill');
  if (lv.length) {
    const tick = () => {
      const mid = innerHeight / 2; let active = -1;
      lv.forEach((s, i) => {
        const r = s.getBoundingClientRect();
        const d = Math.max(-1, Math.min(1, (r.top + r.height / 2 - mid) / innerHeight));
        const inner = s.querySelector('.fly');
        if (inner && !reduce && !document.documentElement.classList.contains('w3d')) {
          inner.style.transform = `perspective(1400px) translateZ(${-Math.abs(d) * 500}px) rotateX(${d * 14}deg)`;
          inner.style.opacity = String(1 - Math.min(1, Math.abs(d) * 1.4));
        }
        if (r.top < mid) active = i;
      });
      dots.forEach((a, i) => a.classList.toggle('done', i <= active));
      if (fill) fill.style.height = `${Math.max(0, active) / Math.max(1, lv.length - 1) * 100}%`;
      requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  }
}

// Zwart gat: links met data-hole zuigen je de ruimte in en spugen je uit bij de inlog (of de downloads).
{
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fall = (done) => {
    if (reduce) { done(); return () => {}; }
    const cv = document.createElement('canvas');
    cv.setAttribute('aria-hidden', 'true');
    cv.style.cssText = 'position:fixed;inset:0;width:100%;height:100%;z-index:50;pointer-events:none';
    document.body.appendChild(cv);
    const ctx = cv.getContext('2d'), dpr = devicePixelRatio || 1;
    const W = cv.width = innerWidth * dpr, H = cv.height = innerHeight * dpr, cx = W / 2, cy = H / 2, R = Math.hypot(cx, cy);
    const cols = ['#fbafd5', '#e50c7e', '#ffffff', '#f67cb8', '#8f5cff'];
    const ps = Array.from({ length: 700 }, () => ({ a: Math.random() * Math.PI * 2, r: R * (0.25 + Math.random() * 0.9), c: cols[(Math.random() * cols.length) | 0], w: (0.6 + Math.random() * 1.8) * dpr }));
    const T = 1900; let t0 = 0, called = false;
    const frame = (now) => {
      if (!t0) t0 = now;
      const k = Math.min(1, (now - t0) / T), e = k * k;
      ctx.fillStyle = `rgba(8,5,14,${0.18 + 0.5 * e})`; ctx.fillRect(0, 0, W, H);
      const hole = R * (0.02 + 1.05 * Math.pow(k, 3.2));
      for (const p of ps) {
        const a0 = p.a, r0 = p.r;
        p.r *= 0.985 - 0.03 * e; p.a += (0.02 + 18 * dpr / Math.max(p.r, 8)) * (1 + 2 * e);
        if (p.r < hole) { p.r = R * (0.7 + Math.random() * 0.5); continue; }
        ctx.strokeStyle = p.c; ctx.lineWidth = p.w; ctx.globalAlpha = Math.min(1, p.r / (hole * 3 + 1));
        ctx.beginPath(); ctx.moveTo(cx + Math.cos(a0) * r0, cy + Math.sin(a0) * r0 * 0.62); ctx.lineTo(cx + Math.cos(p.a) * p.r, cy + Math.sin(p.a) * p.r * 0.62); ctx.stroke();
      }
      ctx.globalAlpha = 1;
      const g = ctx.createRadialGradient(cx, cy, hole * 0.9, cx, cy, hole * 1.6 + 30 * dpr);
      g.addColorStop(0, 'rgba(229,12,126,0.9)'); g.addColorStop(1, 'rgba(229,12,126,0)');
      ctx.fillStyle = g; ctx.beginPath(); ctx.arc(cx, cy, hole * 1.6 + 30 * dpr, 0, 7); ctx.fill();
      ctx.fillStyle = '#000'; ctx.beginPath(); ctx.arc(cx, cy, hole, 0, 7); ctx.fill();
      if (k < 1) requestAnimationFrame(frame);
      else if (!called) { called = true; done(); }
    };
    requestAnimationFrame(frame);
    return () => { cv.style.transition = 'opacity .9s ease'; cv.style.opacity = '0'; setTimeout(() => cv.remove(), 1000); };
  };
  for (const a of document.querySelectorAll('a[data-hole]')) {
    a.addEventListener('click', ev => {
      ev.preventDefault();
      const href = a.getAttribute('href');
      let out = () => {};
      out = fall(() => {
        if (href.startsWith('#')) {
          const naar = document.querySelector('input[name=naar]');
          if (naar) naar.value = a.dataset.naar || '';
          const h = document.querySelector(href + ' h2'); if (h && !h.dataset.orig) h.dataset.orig = h.textContent; if (h) h.textContent = a.dataset.naar === 'downloads' ? 'Naar de downloads' : a.dataset.naar === 'premiere' ? 'Naar de première' : h.dataset.orig;
          const gate = document.querySelector(href);
          document.documentElement.style.scrollBehavior = 'auto';
          gate.scrollIntoView();
          document.documentElement.style.scrollBehavior = '';
          gate.classList.remove('arrive'); void gate.offsetWidth; gate.classList.add('arrive');
          out();
          const pw = gate.querySelector('input[type=password]'); if (pw) setTimeout(() => pw.focus({ preventScroll: true }), 600);
        } else {
          location.href = href;
        }
      });
    });
  }
}

// Wachtwoord tonen/verbergen
(() => {
  const b = document.getElementById('toon'), i = document.getElementById('pw');
  if (!b || !i) return;
  b.addEventListener('click', () => {
    const zie = i.type === 'password';
    i.type = zie ? 'text' : 'password';
    b.textContent = zie ? 'Verberg' : 'Toon';
    b.setAttribute('aria-pressed', String(zie));
    i.focus();
  });
})();
