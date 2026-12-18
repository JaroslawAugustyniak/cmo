// Kreskówkowe tła świąteczne dla plansz "typ": "animacja" (zamiast filmu).
// Każda scena to funkcja (ctx, p, t): p = postęp planszy 0..1, t = czas filmu w sekundach (ruch ciągły: śnieg, lampki).
const W = 1080, H = 1920;
const C = { sky1: '#14233F', sky2: '#35557E', snow: '#F6F1E7', snow2: '#DCE6EE', ink: '#121212', red: '#D8664C', green: '#c5be56', pine: '#3F7350', pine2: '#2F5B3E', wood: '#8A5A3B', gold: '#FFD55A', window: '#FFE3A1' };

const clamp = (x, a = 0, b = 1) => Math.max(a, Math.min(b, x));
const lerp = (a, b, k) => a + (b - a) * k;
const ease = x => { x = clamp(x); return x < 0.5 ? 2 * x * x : 1 - Math.pow(-2 * x + 2, 2) / 2; };
const seg = (p, a, b) => clamp((p - a) / (b - a)); // postęp odcinka a..b w ramach planszy
const rnd = i => { const x = Math.sin(i * 127.1 + 311.7) * 43758.5453; return x - Math.floor(x); }; // stały „los”, żeby klatki były powtarzalne

function shape(ctx, fill, lw = 6) { ctx.fillStyle = fill; ctx.fill(); if (lw) { ctx.lineWidth = lw; ctx.strokeStyle = C.ink; ctx.lineJoin = 'round'; ctx.stroke(); } }
function circle(ctx, x, y, r, fill, lw = 5) { ctx.beginPath(); ctx.arc(x, y, r, 0, 7); shape(ctx, fill, lw); }
function box(ctx, x, y, w, h, fill, lw = 6) { ctx.beginPath(); ctx.rect(x, y, w, h); shape(ctx, fill, lw); }
function poly(ctx, pts, fill, lw = 6) { ctx.beginPath(); pts.forEach(([x, y], i) => i ? ctx.lineTo(x, y) : ctx.moveTo(x, y)); ctx.closePath(); shape(ctx, fill, lw); }

function star(ctx, x, y, r, rot = 0, fill = C.gold, lw = 5) {
  ctx.beginPath();
  for (let i = 0; i < 10; i++) { const a = rot - Math.PI / 2 + i * Math.PI / 5, q = i % 2 ? r * 0.45 : r; ctx.lineTo(x + Math.cos(a) * q, y + Math.sin(a) * q); }
  ctx.closePath(); shape(ctx, fill, lw);
}
function glow(ctx, x, y, r, a) {
  const g = ctx.createRadialGradient(x, y, 0, x, y, r); g.addColorStop(0, `rgba(255,224,130,${a})`); g.addColorStop(1, 'rgba(255,224,130,0)');
  ctx.fillStyle = g; ctx.fillRect(x - r, y - r, r * 2, r * 2);
}
function sky(ctx, t) {
  const g = ctx.createLinearGradient(0, 0, 0, H); g.addColorStop(0, C.sky1); g.addColorStop(1, C.sky2); ctx.fillStyle = g; ctx.fillRect(0, 0, W, H);
  for (let i = 0; i < 70; i++) { ctx.globalAlpha = 0.35 + 0.45 * Math.abs(Math.sin(t * 1.3 + i)); ctx.fillStyle = C.snow; ctx.beginPath(); ctx.arc(rnd(i) * W, rnd(i + 99) * 1250, 2 + rnd(i + 7) * 3, 0, 7); ctx.fill(); }
  ctx.globalAlpha = 1;
}
function moon(ctx) { ctx.save(); ctx.translate(20, 330); glow(ctx, 900, 850, 190, 0.35); circle(ctx, 900, 850, 78, '#FFF2C9'); circle(ctx, 875, 828, 16, '#F0DFA8', 0); circle(ctx, 925, 872, 24, '#F0DFA8', 0); ctx.restore(); }
function snowfall(ctx, t) {
  ctx.fillStyle = '#fff';
  for (let i = 0; i < 90; i++) {
    const r = 3 + rnd(i + 3) * 6, y = (rnd(i + 11) * H + t * (45 + r * 14)) % (H + 20) - 10, x = rnd(i + 23) * W + Math.sin(t * 0.9 + i) * 24;
    ctx.globalAlpha = 0.45 + rnd(i + 31) * 0.45; ctx.beginPath(); ctx.arc(x, y, r, 0, 7); ctx.fill();
  }
  ctx.globalAlpha = 1;
}
function hills(ctx, y) {
  ctx.beginPath(); ctx.moveTo(-20, y); ctx.bezierCurveTo(220, y - 130, 460, y - 20, 640, y - 60); ctx.bezierCurveTo(820, y - 100, 960, y - 90, 1100, y - 20); ctx.lineTo(1100, H + 20); ctx.lineTo(-20, H + 20); ctx.closePath(); shape(ctx, C.snow2);
  ctx.beginPath(); ctx.moveTo(-20, y + 150); ctx.bezierCurveTo(260, y + 60, 560, y + 200, 1100, y + 80); ctx.lineTo(1100, H + 20); ctx.lineTo(-20, H + 20); ctx.closePath(); shape(ctx, C.snow);
}
function house(ctx, x, y, w, h, wall, t, i) {
  box(ctx, x, y - h, w, h, wall); box(ctx, x + w * 0.68, y - h - 80, 34, 70, C.wood);
  poly(ctx, [[x - 22, y - h], [x + w / 2, y - h - 110], [x + w + 22, y - h]], C.snow);
  for (const k of [0.16, 0.6]) { const wx = x + w * k; glow(ctx, wx + 30, y - h * 0.55, 80, 0.22 + 0.06 * Math.sin(t * 2 + i)); box(ctx, wx, y - h * 0.75, 60, 62, C.window, 5); ctx.beginPath(); ctx.moveTo(wx + 30, y - h * 0.75); ctx.lineTo(wx + 30, y - h * 0.75 + 62); ctx.stroke(); }
}
function town(ctx, t) {
  hills(ctx, 1500);
  house(ctx, 50, 1545, 210, 170, C.red, t, 1); house(ctx, 320, 1600, 180, 220, '#6F93B8', t, 2); house(ctx, 540, 1570, 190, 150, C.green, t, 3); house(ctx, 800, 1555, 220, 190, '#B9785C', t, 4);
}

function gift(ctx, x, y, s, rot = 0, color = C.red, ribbon = C.gold, open = 0) { // (x, y) = środek spodu paczki
  ctx.save(); ctx.translate(x, y); ctx.rotate(rot); ctx.scale(s, s);
  box(ctx, -70, -110, 140, 110, color); box(ctx, -13, -110, 26, 110, ribbon, 5);
  ctx.save(); ctx.translate(open * 120, -110 - open * 130); ctx.rotate(open * 0.9);
  box(ctx, -80, -36, 160, 36, color); box(ctx, -13, -36, 26, 36, ribbon, 5);
  for (const sd of [-1, 1]) { ctx.beginPath(); ctx.ellipse(sd * 28, -52, 30, 17, sd * -0.5, 0, 7); shape(ctx, ribbon, 5); }
  ctx.restore(); ctx.restore();
}

function reindeer(ctx, x, y, t, i, nose) {
  ctx.save(); ctx.translate(x, y + Math.sin(t * 7 + i) * 6);
  ctx.strokeStyle = C.ink; ctx.lineCap = 'round'; ctx.lineWidth = 12;
  for (let k = 0; k < 4; k++) { const sw = Math.sin(t * 11 + k * 1.6 + i) * 18, lx = -34 + k * 22; ctx.beginPath(); ctx.moveTo(lx, 14); ctx.lineTo(lx + sw, 62); ctx.stroke(); }
  ctx.beginPath(); ctx.ellipse(0, 0, 58, 32, 0, 0, 7); shape(ctx, C.wood, 5);
  ctx.beginPath(); ctx.ellipse(60, -38, 28, 22, -0.4, 0, 7); shape(ctx, C.wood, 5);
  ctx.strokeStyle = C.snow; ctx.lineWidth = 7;
  for (const sd of [-1, 1]) { ctx.beginPath(); ctx.moveTo(54, -58); ctx.lineTo(54 + sd * 18, -94); ctx.lineTo(54 + sd * 36, -100); ctx.moveTo(54 + sd * 12, -83); ctx.lineTo(54 + sd * 8, -104); ctx.stroke(); }
  circle(ctx, 64, -44, 5, C.ink, 0); circle(ctx, 86, -34, nose ? 12 : 8, nose ? C.red : C.ink, 3);
  ctx.restore();
}
function santaHead(ctx, x, y, t) {
  ctx.save(); ctx.translate(x, y);
  circle(ctx, 0, 0, 34, '#F2B8A0');
  ctx.beginPath(); ctx.moveTo(-34, 4); ctx.bezierCurveTo(-44, 70, 44, 70, 34, 4); ctx.quadraticCurveTo(0, 30, -34, 4); ctx.closePath(); shape(ctx, C.snow, 5);
  const flap = Math.sin(t * 8) * 8;
  poly(ctx, [[-36, -18], [6, -78], [-60, -52 + flap], [36, -18]], C.red, 5); circle(ctx, -62, -52 + flap, 14, C.snow, 4); box(ctx, -38, -28, 76, 18, C.snow, 4);
  circle(ctx, -11, -2, 4.5, C.ink, 0); circle(ctx, 13, -2, 4.5, C.ink, 0); circle(ctx, 2, 10, 8, C.red, 3);
  ctx.restore();
}
function sleigh(ctx, x, y, s, t, tilt = 0, sack = true) { // zaprzęg lecący w prawo, (x, y) = środek
  ctx.save(); ctx.translate(x, y + Math.sin(t * 3) * 10); ctx.rotate(tilt); ctx.scale(s, s);
  ctx.strokeStyle = C.gold; ctx.lineWidth = 5; ctx.beginPath(); ctx.moveTo(-90, -10); ctx.quadraticCurveTo(70, 30, 330, -20); ctx.stroke();
  reindeer(ctx, 170, 0, t, 0, false); reindeer(ctx, 320, -20, t, 2, true);
  if (sack) { ctx.beginPath(); ctx.ellipse(-215, -55, 62, 70, -0.3, 0, 7); shape(ctx, C.green, 5); gift(ctx, -230, -100, 0.42, -0.25, '#6F93B8'); }
  santaHead(ctx, -130, -92, t);
  ctx.beginPath(); ctx.moveTo(-270, -55); ctx.quadraticCurveTo(-250, 35, -170, 38); ctx.lineTo(-85, 38); ctx.quadraticCurveTo(-30, 30, -40, -45); ctx.quadraticCurveTo(-75, -10, -110, -48); ctx.quadraticCurveTo(-180, -70, -270, -55); ctx.closePath(); shape(ctx, C.red);
  ctx.strokeStyle = C.gold; ctx.lineWidth = 10; ctx.lineCap = 'round'; ctx.beginPath(); ctx.moveTo(-260, 68); ctx.lineTo(-60, 68); ctx.quadraticCurveTo(-12, 66, -18, 32); ctx.moveTo(-220, 38); ctx.lineTo(-220, 68); ctx.moveTo(-110, 38); ctx.lineTo(-110, 68); ctx.stroke();
  ctx.restore();
  for (let i = 0; i < 9; i++) { const k = (t * 1.6 + i / 9) % 1; ctx.globalAlpha = 1 - k; star(ctx, x - (280 + k * 300) * s, y + (20 + Math.sin(i * 2.1) * 55) * s, 14 * (1 - k) + 4, t * 2 + i, C.gold, 0); }
  ctx.globalAlpha = 1;
}

const TREE = { x: 330, base: 1660, top: 940 };
const LIGHTS = [[-60, 1090], [30, 1130], [-20, 1230], [95, 1270], [-115, 1300], [60, 1385], [-75, 1420], [160, 1450], [-180, 1490], [10, 1520], [120, 1575], [-120, 1585], [215, 1600], [-30, 1040]];
function tree(ctx, t, lit) { // lit = 0..1, jaka część lampek świeci
  const { x } = TREE;
  if (lit > 0) glow(ctx, x, 1340, 520, 0.28 * lit);
  box(ctx, x - 38, 1600, 76, 80, C.wood);
  for (const [top, bottom, half] of [[1230, 1620, 290], [1085, 1425, 225], [TREE.top, 1235, 160]]) {
    ctx.beginPath(); ctx.moveTo(x, top); ctx.quadraticCurveTo(x + half * 0.35, lerp(top, bottom, 0.7), x + half, bottom);
    for (let i = 1; i <= 6; i++) { const a = x + half - (i - 0.5) * half / 3, b = x + half - i * half / 3; ctx.quadraticCurveTo(a, bottom + 34, b, bottom); }
    ctx.quadraticCurveTo(x - half * 0.35, lerp(top, bottom, 0.7), x, top); ctx.closePath(); shape(ctx, top > 1100 ? C.pine2 : C.pine);
  }
  LIGHTS.forEach(([dx, y], i) => {
    const on = i / LIGHTS.length < lit, col = [C.red, C.gold, '#7FC4E8'][i % 3];
    if (on) glow(ctx, x + dx, y, 46, 0.45 + 0.35 * Math.sin(t * 4 + i * 1.7));
    circle(ctx, x + dx, y, 18, on ? col : '#6B7A72', 4);
  });
}
function presents(ctx) { gift(ctx, 110, 1710, 0.95, -0.05, '#6F93B8'); gift(ctx, 250, 1735, 0.7, 0.07, C.green, C.red); gift(ctx, 500, 1720, 0.85, 0.04, C.red); }
function ground(ctx) { hills(ctx, 1640); }

const SCENY = {
  // Sanie Mikołaja przelatują nad ośnieżonym miasteczkiem
  sanie(ctx, p, t) { sky(ctx, t); moon(ctx); town(ctx, t); sleigh(ctx, lerp(-250, 1180, p), 1280 - Math.sin(p * Math.PI) * 110, 0.95, t, -0.05); },
  // Sanie podskakują na wietrze i gubią jedną paczkę
  zguba(ctx, p, t) {
    sky(ctx, t); moon(ctx); town(ctx, t);
    const jolt = Math.sin(seg(p, 0.2, 0.45) * Math.PI * 4) * 0.16;
    for (let i = 0; i < 4; i++) { const k = (t * 0.9 + i / 4) % 1; ctx.strokeStyle = C.snow; ctx.lineWidth = 6; ctx.lineCap = 'round'; ctx.globalAlpha = Math.sin(k * Math.PI) * seg(p, 0.05, 0.2) * (1 - seg(p, 0.5, 0.65)); const wx = 1100 - k * 1200, wy = 870 + i * 110; ctx.beginPath(); ctx.moveTo(wx, wy); ctx.quadraticCurveTo(wx + 80, wy - 40, wx + 190, wy); ctx.stroke(); }
    ctx.globalAlpha = 1;
    sleigh(ctx, lerp(120, 1300, ease(seg(p, 0, 1))), lerp(1060, 900, p) + jolt * 180, 0.9, t, jolt);
    const f = seg(p, 0.35, 0.97);
    if (f > 0) gift(ctx, lerp(380, 560, f) + Math.sin(f * 9) * 40, lerp(1050, 1780, f * f), 1.1, f * 7);
  },
  // Paczka ląduje w śniegu obok choinki, której brakuje gwiazdy
  ladowanie(ctx, p, t) {
    sky(ctx, t); ground(ctx); tree(ctx, t, 0);
    const f = seg(p, 0, 0.3), bounce = Math.abs(Math.sin(seg(p, 0.3, 0.6) * Math.PI * 2)) * 90 * (1 - seg(p, 0.3, 0.6));
    gift(ctx, lerp(700, 610, f), lerp(-60, 1745, f * f) - bounce, 1.15, (1 - f) * 5);
    const puff = seg(p, 0.3, 0.5);
    if (puff > 0 && puff < 1) { ctx.globalAlpha = 1 - puff; for (let i = 0; i < 9; i++) circle(ctx, 610 + Math.cos(Math.PI + i * Math.PI / 8) * puff * 180, 1745 + Math.sin(Math.PI + i * Math.PI / 8) * puff * 100, 24 * (1 - puff) + 6, '#fff', 0); ctx.globalAlpha = 1; }
    if (p > 0.55) { ctx.setLineDash([14, 14]); ctx.globalAlpha = 0.6 + 0.4 * Math.sin(t * 6); star(ctx, TREE.x, TREE.top - 20, 66, 0, 'rgba(0,0,0,0)', 0); ctx.strokeStyle = C.gold; ctx.lineWidth = 6; ctx.stroke(); ctx.setLineDash([]); ctx.globalAlpha = 1; }
  },
  // Paczka się otwiera, gwiazda leci na czubek i zapalają się lampki
  gwiazda(ctx, p, t) {
    sky(ctx, t); ground(ctx); tree(ctx, t, seg(p, 0.55, 0.85));
    const open = ease(seg(p, 0.1, 0.25)), fly = ease(seg(p, 0.22, 0.55));
    gift(ctx, 610, 1745, 1.15, Math.sin(t * 30) * 0.06 * (p < 0.1 ? 1 : 0), C.red, C.gold, open);
    if (open > 0.1) {
      const x = lerp(610, TREE.x, fly) + Math.sin(fly * Math.PI) * 180, y = lerp(1620, TREE.top - 20, fly) - Math.sin(fly * Math.PI) * 120;
      glow(ctx, x, y, 210, 0.55); star(ctx, x, y, lerp(42, 70, fly), fly * Math.PI * 4);
      if (p > 0.55) for (let i = 0; i < 8; i++) { const a = i * Math.PI / 4 + t, q = 110 + 25 * Math.sin(t * 5 + i); star(ctx, TREE.x + Math.cos(a) * q, TREE.top - 20 + Math.sin(a) * q, 13, t, C.snow, 0); }
    }
  },
  // Rozświetlona choinka z prezentami, Mikołaj macha z sań na pożegnanie
  final(ctx, p, t) {
    sky(ctx, t); ground(ctx);
    ctx.save(); ctx.translate(TREE.x, TREE.base); ctx.scale(0.68, 0.68); ctx.translate(-TREE.x, -TREE.base); // niższa choinka: nad nią są życzenia
    tree(ctx, t, 1); glow(ctx, TREE.x, TREE.top - 20, 190, 0.5); star(ctx, TREE.x, TREE.top - 20, 70, Math.sin(t * 2) * 0.12);
    ctx.restore();
    presents(ctx);
    sleigh(ctx, lerp(-200, 1400, seg(p, 0.15, 0.9)), lerp(1330, 1220, seg(p, 0.15, 0.9)), 0.5, t, -0.1, false);
  },
};

function rysuj(ctx, nazwa, p, t) { ctx.save(); SCENY[nazwa](ctx, clamp(p), t); snowfall(ctx, t); ctx.restore(); }
module.exports = { rysuj, nazwy: Object.keys(SCENY) };
