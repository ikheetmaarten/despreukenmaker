// De homepage als film: scrollen spoelt beeld voor beeld door de trailer van De Spreukenmaker.
// Elk hoofdstuk (hero, level 1-6) hoort bij een vast beeld; tussen de hoofdstukken loopt de film door.
(() => {
  const cv = document.getElementById('film');
  const reel = document.getElementById('reel');
  if (!cv || !reel) return;
  const ctx = cv.getContext('2d', { alpha: false });
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const bar = document.getElementById('filmbar');

  const NF = 300;                                   // 25 s × 12 beelden per seconde
  const anchors = [...reel.querySelectorAll('.hero, .level')];
  const keys = [10, 96, 142, 163, 189, 207, 250];   // beeld per hoofdstuk: logo, alle figuren, lab, monster, ruimte, toverkracht, première
  const small = Math.min(screen.width, screen.height) < 700 || (navigator.connection && navigator.connection.saveData);
  const dir = `assets/film/${small ? 'm' : 'd'}/`;
  const frames = new Array(NF);

  // Eerst de hoofdstukbeelden, dan grof naar fijn, zodat scrollen meteen iets laat zien.
  const order = [...new Set([...keys, ...Array.from({ length: NF }, (_, i) => i).sort((a, b) => {
    const r = i => (i % 16 === 0 ? 0 : i % 8 === 0 ? 1 : i % 4 === 0 ? 2 : i % 2 === 0 ? 3 : 4);
    return r(a) - r(b) || a - b;
  })])];
  let need = true, queue = 0;
  const load = i => new Promise(res => {
    const im = new Image(); im.decoding = 'async';
    im.onload = () => { frames[i] = im; need = true; res(); }; im.onerror = res;
    im.src = dir + String(i + 1).padStart(3, '0') + '.webp';
  });
  (async () => { const pool = 6; let k = 0; const next = async () => { while (k < order.length) { await load(order[k++]); } }; await Promise.all(Array.from({ length: pool }, next)); })();
  const near = i => { for (let d = 0; d < NF; d++) { if (frames[i - d]) return frames[i - d]; if (frames[i + d]) return frames[i + d]; } return null; };

  let W = 1, H = 1, dpr = 1, narrow = false;
  const size = () => {
    dpr = Math.min(devicePixelRatio || 1, 2); W = cv.clientWidth; H = cv.clientHeight;
    cv.width = Math.round(W * dpr); cv.height = Math.round(H * dpr); narrow = W / H < .9; need = true;
  };
  new ResizeObserver(size).observe(cv); size();

  // Scrollstand -> beeldnummer: een hoofdstuk is 'aan de beurt' als zijn tekst in beeld staat.
  const target = () => {
    const mid = scrollY + innerHeight / 2;
    const c = anchors.map((a, i) => {
      if (narrow && i > 0) { const f = a.querySelector('.fly'); return f.getBoundingClientRect().top + scrollY - .1 * innerHeight; }
      const r = a.getBoundingClientRect(); return r.top + scrollY + r.height / 2;
    });
    if (mid <= c[0]) return Math.max(0, keys[0] * (scrollY / Math.max(1, c[0] - innerHeight / 2)));
    for (let i = 0; i < c.length - 1; i++) if (mid <= c[i + 1]) {
      const f = (mid - c[i]) / (c[i + 1] - c[i]);
      return reduce ? keys[f < .5 ? i : i + 1] : keys[i] + (keys[i + 1] - keys[i]) * f;
    }
    const end = reel.getBoundingClientRect().bottom + scrollY - innerHeight;
    const last = c[c.length - 1] - innerHeight / 2;
    return Math.min(NF - 1, keys[keys.length - 1] + (NF - 1 - keys[keys.length - 1]) * Math.max(0, (scrollY - last) / Math.max(1, end - last)));
  };

  let cur = target(), last = -1, lastFrame = null;
  const draw = im => {
    const iw = im.naturalWidth, ih = im.naturalHeight;
    ctx.fillStyle = '#0d0716'; ctx.fillRect(0, 0, cv.width, cv.height);
    if (narrow) {
      // Telefoon: het beeld vult de bovenkant, de tekst schuift er onderin overheen.
      const s = Math.max(cv.width * 1.15 / iw, (cv.height * .46) / ih), w = iw * s, h = ih * s;
      ctx.drawImage(im, (cv.width - w) / 2, cv.height * .07, w, h);
    } else {
      const s = Math.max(cv.width / iw, cv.height / ih) * 1.12, w = iw * s, h = ih * s;
      ctx.drawImage(im, (cv.width - w) / 2 + cv.width * .06, (cv.height - h) / 2 + cv.height * .06, w, h);
    }
  };
  const tick = () => {
    const t = target();
    cur += (t - cur) * (reduce ? 1 : .18);
    if (Math.abs(t - cur) < .05) cur = t;
    const f = Math.max(0, Math.min(NF - 1, Math.round(cur)));
    const im = frames[f] || near(f);
    if (im && (f !== last || need || im !== lastFrame)) { draw(im); last = f; lastFrame = im; need = false; }
    if (bar) bar.style.transform = `scaleX(${f / (NF - 1)})`;
    requestAnimationFrame(tick);
  };
  requestAnimationFrame(tick);

  // Tekstblokken glijden zacht binnen als ze in beeld komen.
  const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }), { threshold: .2 });
  reel.querySelectorAll('.fly > *').forEach(el => { el.classList.add('rv'); io.observe(el); });
})();
