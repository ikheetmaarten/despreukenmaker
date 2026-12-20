// De wereld van de spreukenmaker: scrollen = vliegen langs zes zwevende eilanden.
// Valt vanzelf terug op de 2D-versie bij 'minder beweging', zonder WebGL of als het apparaat het niet soepel trekt.
import * as THREE from './assets/three.module.min.js';

const html = document.documentElement;
const force = new URLSearchParams(location.search).has('force3d');
const canvas = document.getElementById('world');
const anchors = ['top', 'l1', 'l2', 'l3', 'l4', 'l5', 'l6', 'inloggen'].map(id => id === 'top' ? document.querySelector('.hero') : document.getElementById(id));

function fallback(why) {
  html.classList.remove('w3d');
  html.classList.add('w2d');
  if (renderer) { renderer.setAnimationLoop(null); renderer.dispose(); }
  if (canvas) canvas.remove();
  if (why) console.info('[wereld] 2D-versie:', why);
}

let renderer;
try {
  renderer = new THREE.WebGLRenderer({ canvas, antialias: devicePixelRatio < 2, alpha: false, powerPreference: 'high-performance' });
} catch (e) { fallback('geen WebGL'); throw e; }
renderer.setPixelRatio(Math.min(devicePixelRatio, 1.75));
renderer.outputColorSpace = THREE.SRGBColorSpace;
renderer.toneMapping = THREE.ACESFilmicToneMapping;
renderer.toneMappingExposure = 1.15;

const scene = new THREE.Scene();
const BG = new THREE.Color('#0f0819');
scene.background = BG;
scene.fog = new THREE.FogExp2(BG, 0.022);
const camera = new THREE.PerspectiveCamera(55, 1, 0.1, 400);

scene.add(new THREE.HemisphereLight('#b9a2ff', '#2a0b2c', 1.1));
const sun = new THREE.DirectionalLight('#ffe4f2', 2.2); sun.position.set(8, 14, 10); scene.add(sun);

// ---------- helpers ----------
const M = (color, extra = {}) => new THREE.MeshStandardMaterial({ color, roughness: .75, metalness: .05, flatShading: true, ...extra });
const glow = (color, i = 2) => M(color, { emissive: color, emissiveIntensity: i, roughness: .4 });
const loader = new THREE.TextureLoader();
const tex = src => { const t = loader.load(src); t.colorSpace = THREE.SRGBColorSpace; t.anisotropy = 4; return t; };

function softSprite(inner, outer) {
  const c = document.createElement('canvas'); c.width = c.height = 128;
  const g = c.getContext('2d'), gr = g.createRadialGradient(64, 64, 0, 64, 64, 64);
  gr.addColorStop(0, inner); gr.addColorStop(1, outer);
  g.fillStyle = gr; g.fillRect(0, 0, 128, 128);
  const t = new THREE.CanvasTexture(c); t.colorSpace = THREE.SRGBColorSpace; return t;
}
const dotTex = softSprite('rgba(255,255,255,1)', 'rgba(255,255,255,0)');

// ---------- sterren & nevels ----------
{
  const n = innerWidth < 700 ? 1400 : 2600, p = new Float32Array(n * 3), col = new Float32Array(n * 3);
  const pal = [new THREE.Color('#ffffff'), new THREE.Color('#fbafd5'), new THREE.Color('#b9a2ff'), new THREE.Color('#f67cb8')];
  for (let i = 0; i < n; i++) {
    p[i * 3] = (Math.random() - .5) * 220; p[i * 3 + 1] = (Math.random() - .5) * 140; p[i * 3 + 2] = 30 - Math.random() * 230;
    const c = pal[(Math.random() * pal.length) | 0]; col.set([c.r, c.g, c.b], i * 3);
  }
  const g = new THREE.BufferGeometry(); g.setAttribute('position', new THREE.BufferAttribute(p, 3)); g.setAttribute('color', new THREE.BufferAttribute(col, 3));
  scene.add(new THREE.Points(g, new THREE.PointsMaterial({ size: .35, map: dotTex, vertexColors: true, transparent: true, depthWrite: false, fog: false })));
  const neb = [['rgba(229,12,126,.55)', -30, 8, -60, 60], ['rgba(143,92,255,.5)', 35, -6, -100, 70], ['rgba(229,12,126,.45)', -25, -10, -150, 80], ['rgba(143,92,255,.45)', 20, 14, -175, 90]];
  for (const [c, x, y, z, s] of neb) {
    const sp = new THREE.Sprite(new THREE.SpriteMaterial({ map: softSprite(c, 'rgba(0,0,0,0)'), transparent: true, depthWrite: false, fog: false, opacity: .9 }));
    sp.position.set(x, y, z); sp.scale.set(s, s, 1); scene.add(sp);
  }
}

// ---------- eilanden ----------
const SPACING = 24;
const islands = [];
function island(i, side) {
  const g = new THREE.Group();
  g.position.set(side * 5.5, Math.sin(i * 1.7) * 1.6, -i * SPACING);
  const rock = new THREE.Mesh(new THREE.ConeGeometry(3.4, 5.2, 7, 2), M('#4a2f6e'));
  rock.rotation.x = Math.PI; rock.position.y = -2.7; g.add(rock);
  const top = new THREE.Mesh(new THREE.CylinderGeometry(3.6, 3.4, .7, 7), M('#7d3c9b'));
  top.position.y = -.25; g.add(top);
  const grass = new THREE.Mesh(new THREE.CylinderGeometry(3.62, 3.62, .18, 7), M('#d8468f'));
  grass.position.y = .15; g.add(grass);
  for (let k = 0; k < 4; k++) {
    const r = new THREE.Mesh(new THREE.DodecahedronGeometry(.35 + Math.random() * .4), M('#5b3a85'));
    const a = Math.random() * Math.PI * 2; r.position.set(Math.cos(a) * 5, -1.5 - Math.random() * 3, Math.sin(a) * 5);
    r.userData.spin = .3 + Math.random() * .6; g.add(r);
  }
  const light = new THREE.PointLight('#ff5fb0', 18, 16, 2); light.position.set(0, 3.5, 2.5); g.add(light);
  g.userData = { base: g.position.y, phase: i * 1.3 };
  scene.add(g); islands.push(g); return g;
}

// 0 · start: een planeet met ring en een vlag met de toverstaf
{
  const g = new THREE.Group(); g.position.set(8, 4.5, -7);
  const planet = new THREE.Mesh(new THREE.IcosahedronGeometry(3.2, 2), M('#6b3fa0', { emissive: '#2a1040', emissiveIntensity: .6 }));
  const ring = new THREE.Mesh(new THREE.TorusGeometry(5, .22, 6, 64), glow('#f67cb8', 1.4));
  ring.rotation.set(1.2, .3, 0); g.add(planet, ring); g.userData = { spinOnly: planet }; scene.add(g); islands.push(g);
}
// 1 · Verwonderen: een groot vraagteken
{
  const g = island(1, 1);
  const q = new THREE.Group();
  const arc = new THREE.Mesh(new THREE.TorusGeometry(1.1, .32, 10, 32, Math.PI * 1.4), glow('#f67cb8', 1.2));
  arc.rotation.z = -Math.PI * .45; arc.position.y = 3.4; q.add(arc);
  const stem = new THREE.Mesh(new THREE.CylinderGeometry(.32, .32, 1.1, 12), glow('#f67cb8', 1.2)); stem.position.set(0, 1.9, 0); q.add(stem);
  const dot = new THREE.Mesh(new THREE.SphereGeometry(.38, 16, 12), glow('#ffffff', 1.5)); dot.position.y = .85; q.add(dot);
  q.userData.spin = .5; g.add(q);
}
// 2 · Agent bouwen: een robot
{
  const g = island(2, -1);
  const r = new THREE.Group();
  const body = new THREE.Mesh(new THREE.BoxGeometry(1.8, 1.9, 1.2), M('#c9c2e6', { metalness: .5, roughness: .35 })); body.position.y = 1.4; r.add(body);
  const head = new THREE.Mesh(new THREE.BoxGeometry(1.5, 1.1, 1.1), M('#e6e0ff', { metalness: .5, roughness: .3 })); head.position.y = 3; r.add(head);
  for (const x of [-.35, .35]) { const e = new THREE.Mesh(new THREE.SphereGeometry(.17, 12, 10), glow('#4dfcff', 3)); e.position.set(x, 3.05, .56); r.add(e); }
  const ant = new THREE.Mesh(new THREE.CylinderGeometry(.05, .05, .7), M('#c9c2e6')); ant.position.y = 3.9; r.add(ant);
  const tip = new THREE.Mesh(new THREE.SphereGeometry(.16, 12, 10), glow('#e50c7e', 3)); tip.position.y = 4.3; r.add(tip);
  const heart = new THREE.Mesh(new THREE.OctahedronGeometry(.28), glow('#e50c7e', 2.5)); heart.position.set(0, 1.5, .62); r.add(heart);
  for (const x of [-1.15, 1.15]) { const a = new THREE.Mesh(new THREE.CapsuleGeometry(.18, .9, 4, 8), M('#c9c2e6', { metalness: .5 })); a.position.set(x, 1.5, 0); a.rotation.z = x * .25; r.add(a); }
  r.userData.spin = .35; g.add(r);
}
// 3 · Onderzoeken: een vergrootglas
{
  const g = island(3, 1);
  const m = new THREE.Group(); m.position.y = 2.4; m.rotation.z = .5;
  const rim = new THREE.Mesh(new THREE.TorusGeometry(1.3, .2, 12, 40), M('#f2c14e', { metalness: .7, roughness: .3 })); m.add(rim);
  const lens = new THREE.Mesh(new THREE.CircleGeometry(1.15, 32), new THREE.MeshStandardMaterial({ color: '#bfe9ff', transparent: true, opacity: .35, roughness: .05, metalness: .2, side: THREE.DoubleSide, emissive: '#6fd0ff', emissiveIntensity: .4 })); m.add(lens);
  const handle = new THREE.Mesh(new THREE.CylinderGeometry(.18, .22, 1.8, 10), M('#7a3a1f')); handle.position.y = -2.2; m.add(handle);
  m.userData.spin = .4; g.add(m);
}
// 4 · Samenvatten: een open toverboek met regels
{
  const g = island(4, -1);
  const b = new THREE.Group(); b.position.y = 1.4; b.scale.setScalar(1.6);
  const cover = M('#a1124f');
  for (const s of [-1, 1]) {
    const half = new THREE.Group(); half.rotation.z = s * -.22;
    const c = new THREE.Mesh(new THREE.BoxGeometry(1.7, .14, 2.3), cover); c.position.x = s * .85; half.add(c);
    const pg = new THREE.Mesh(new THREE.BoxGeometry(1.55, .12, 2.1), M('#fff6ea')); pg.position.set(s * .82, .13, 0); half.add(pg);
    for (let k = 0; k < 4; k++) { const l = new THREE.Mesh(new THREE.BoxGeometry(1.1, .02, .08), glow('#e50c7e', 1.2)); l.position.set(s * .82, .2, -.7 + k * .45); half.add(l); }
    b.add(half);
  }
  const spark = new THREE.Mesh(new THREE.OctahedronGeometry(.3), glow('#ffd36e', 3)); spark.position.y = 1.6; b.add(spark); b.userData.float = spark;
  b.userData.spin = .25; g.add(b);
}
// 5 · Tot leven wekken: tekening, tot leven en film als zwevende lijsten
{
  const g = island(5, 1);
  const pics = ['assets/demo-tekening.jpg', 'assets/demo-tot-leven.jpg', 'assets/demo-film.jpg'];
  pics.forEach((src, k) => {
    const f = new THREE.Group();
    const frame = new THREE.Mesh(new THREE.BoxGeometry(1.9, 1.9 * (k ? .5625 : 1.33), .1), glow('#e50c7e', .6));
    const pic = new THREE.Mesh(new THREE.PlaneGeometry(1.75, 1.75 * (k ? .5625 : 1.33)), new THREE.MeshBasicMaterial({ map: tex(src), toneMapped: false }));
    pic.position.z = .06; f.add(frame, pic);
    const a = (k - 1) * .75; f.position.set(Math.sin(a) * 2.2, 2.3 + (k === 0 ? .4 : 0), Math.cos(a) * 1.2); f.rotation.y = a;
    f.userData.bob = k; g.add(f);
  });
}
// 6 · Presenteren: een bioscoopdoek met spots
{
  const g = island(6, -1);
  const screen = new THREE.Mesh(new THREE.PlaneGeometry(4.6, 2.6), new THREE.MeshBasicMaterial({ map: tex('assets/premiere-logo.jpg'), toneMapped: false }));
  screen.position.set(0, 2.6, -.8); g.add(screen);
  const frame = new THREE.Mesh(new THREE.BoxGeometry(4.9, 2.9, .12), M('#3a1030')); frame.position.set(0, 2.6, -.9); g.add(frame);
  for (const x of [-2.7, 2.7]) { const c = new THREE.Mesh(new THREE.BoxGeometry(.5, 3.2, .3), M('#8d1352')); c.position.set(x, 2.5, -.75); g.add(c); }
  for (const x of [-1.6, 1.6]) {
    const beam = new THREE.Mesh(new THREE.ConeGeometry(1.2, 6, 16, 1, true), new THREE.MeshBasicMaterial({ color: '#ffd9ef', transparent: true, opacity: .09, depthWrite: false, side: THREE.DoubleSide }));
    beam.position.set(x, 4.8, 1.5); beam.rotation.set(-.5, 0, -x * .15); g.add(beam);
  }
}
// 7 · Het zwarte gat bij de inlog
const hole = new THREE.Group();
{
  hole.position.set(0, 0, -7 * SPACING - 4);
  const core = new THREE.Mesh(new THREE.SphereGeometry(2.4, 32, 24), new THREE.MeshBasicMaterial({ color: '#000000' })); hole.add(core);
  const n = 2400, p = new Float32Array(n * 3), c = new Float32Array(n * 3);
  const a1 = new THREE.Color('#ffffff'), a2 = new THREE.Color('#e50c7e'), a3 = new THREE.Color('#8f5cff');
  for (let i = 0; i < n; i++) {
    const r = 2.8 + Math.pow(Math.random(), 1.6) * 9, a = Math.random() * Math.PI * 2 + r * .55;
    p.set([Math.cos(a) * r, (Math.random() - .5) * .35 * (r / 5), Math.sin(a) * r], i * 3);
    const col = r < 4 ? a1 : (Math.random() < .5 ? a2 : a3); c.set([col.r, col.g, col.b], i * 3);
  }
  const g = new THREE.BufferGeometry(); g.setAttribute('position', new THREE.BufferAttribute(p, 3)); g.setAttribute('color', new THREE.BufferAttribute(c, 3));
  const disk = new THREE.Points(g, new THREE.PointsMaterial({ size: .28, map: dotTex, vertexColors: true, transparent: true, depthWrite: false, blending: THREE.AdditiveBlending }));
  disk.rotation.x = 1.15; hole.add(disk); hole.userData.disk = disk;
  const halo = new THREE.Sprite(new THREE.SpriteMaterial({ map: softSprite('rgba(229,12,126,.9)', 'rgba(0,0,0,0)'), transparent: true, depthWrite: false, blending: THREE.AdditiveBlending }));
  halo.scale.set(14, 14, 1); hole.add(halo);
  scene.add(hole);
}

// ---------- camerapad ----------
// Per anker: waar de camera staat en waar hij naar kijkt. De tekstkaart staat aan de andere kant dan het eiland.
let narrow = false;
function keyframes() {
  const pos = [], look = [];
  islands.forEach((g, i) => {
    const p = g.position, side = i === 0 ? 1 : Math.sign(p.x);
    if (i === 0) { pos.push(new THREE.Vector3(0, 1, 12)); look.push(new THREE.Vector3(2, 1, -10)); return; }
    if (narrow) { pos.push(new THREE.Vector3(p.x, p.y + 5.5, p.z + 17)); look.push(new THREE.Vector3(p.x, p.y - 1.2, p.z)); }
    else { pos.push(new THREE.Vector3(p.x - side * 7.5, p.y + 3, p.z + 12)); look.push(new THREE.Vector3(p.x - side * 4.2, p.y + .9, p.z)); }
  });
  pos.push(new THREE.Vector3(0, 1.2, hole.position.z + 13)); look.push(hole.position.clone());
  return { pos: new THREE.CatmullRomCurve3(pos, false, 'centripetal'), look: new THREE.CatmullRomCurve3(look, false, 'centripetal'), n: pos.length };
}
let path;

function resize() {
  const w = innerWidth, h = innerHeight;
  renderer.setSize(w, h, false); camera.aspect = w / h;
  narrow = w / h < .9;
  camera.fov = narrow ? 68 : 55; camera.updateProjectionMatrix();
  path = keyframes();
}
resize(); addEventListener('resize', resize);

// Scrollstand -> positie op het pad (0 .. n-1): elk anker hoort bij het moment dat het midden van het scherm haalt.
function progress() {
  const mid = scrollY + innerHeight / 2;
  const H = innerHeight;
  const c = anchors.map((a, i) => {
    const r = a.getBoundingClientRect();
    // Op een smal scherm staat de tekst onderin: het eiland is 'bereikt' als de kaart in beeld schuift.
    const f = narrow && i > 0 && i < anchors.length - 1 ? a.querySelector('.fly') : null;
    if (f) return f.getBoundingClientRect().top + scrollY - .08 * H;
    return r.top + scrollY + r.height / 2;
  });
  if (mid <= c[0]) return 0;
  for (let i = 0; i < c.length - 1; i++) if (mid <= c[i + 1]) return i + (mid - c[i]) / (c[i + 1] - c[i]);
  return c.length - 1;
}

let u = progress(), visible = true;
document.addEventListener('visibilitychange', () => { visible = !document.hidden; });
const clock = new THREE.Clock();
let frames = 0, slow = 0, checking = !force;

renderer.setAnimationLoop(() => {
  if (!visible) return;
  const dt = Math.min(clock.getDelta(), .1), t = clock.elapsedTime;
  // Prestatiecheck in de eerste seconden: blijft het onder ~24 beelden per seconde, dan 2D.
  if (checking) { frames++; if (dt > 1 / 24) slow++; if (frames === 90) { checking = false; if (slow > 45) return fallback('te traag'); } }
  u += (progress() - u) * Math.min(1, dt * 4);
  const k = u / (path.n - 1);
  camera.position.copy(path.pos.getPoint(Math.min(1, Math.max(0, k))));
  camera.lookAt(path.look.getPoint(Math.min(1, Math.max(0, k))));
  islands.forEach(g => {
    if (g.userData.spinOnly) { g.userData.spinOnly.rotation.y += dt * .08; return; }
    g.position.y = g.userData.base + Math.sin(t * .8 + g.userData.phase) * .35;
    g.children.forEach(c => {
      if (c.userData.spin) c.rotation.y += dt * c.userData.spin;
      if (c.userData.bob !== undefined) c.position.y = 2.3 + (c.userData.bob === 0 ? .4 : 0) + Math.sin(t * 1.4 + c.userData.bob) * .15;
      if (c.userData.float) c.userData.float.position.y = 1.6 + Math.sin(t * 2) * .25;
    });
  });
  hole.userData.disk.rotation.z -= dt * .35;
  renderer.render(scene, camera);
});

html.classList.add('w3d-ready');
