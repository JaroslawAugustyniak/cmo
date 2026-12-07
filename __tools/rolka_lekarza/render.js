const { createCanvas, GlobalFonts } = require('@napi-rs/canvas');
const { spawn } = require('child_process');
const fs = require('fs');
const path = require('path');
const ffmpeg = require('ffmpeg-static');
const { spawnSync } = require('child_process');
const { voiceFile, katalog } = require('./lektor');
const DIR = katalog();

const FD = path.join(__dirname, 'node_modules', '@fontsource');
GlobalFonts.registerFromPath(`${FD}/anton/files/anton-latin-400-normal.woff2`, 'D');
GlobalFonts.registerFromPath(`${FD}/anton/files/anton-latin-ext-400-normal.woff2`, 'D2');
GlobalFonts.registerFromPath(`${FD}/archivo-narrow/files/archivo-narrow-latin-700-normal.woff2`, 'N');
GlobalFonts.registerFromPath(`${FD}/archivo-narrow/files/archivo-narrow-latin-ext-700-normal.woff2`, 'N2');
const FDISP = 'D2, D', FNAR = 'N2, N';

let LOGO = null;
const W = 1080, H = 1920, FPS = 30, TR = 0.7;
let DUR = 0;                       // liczone z plansz
const SR = 44100;
const SCEN = JSON.parse(fs.readFileSync(path.join(DIR, 'scenariusz_rolka.json'), 'utf8'));
const OUT = path.join(DIR, SCEN.projekt.plik_wynikowy);

// ---------- helpers ----------
const clamp = (x, a = 0, b = 1) => Math.max(a, Math.min(b, x));
const eOut = x => 1 - Math.pow(1 - clamp(x), 3);
const eBack = x => { x = clamp(x); const c = 1.70158; return 1 + (c + 1) * Math.pow(x - 1, 3) + c * Math.pow(x - 1, 2); };
const inOut = x => { x = clamp(x); return x < 0.5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2; };
function rr(ctx, x, y, w, h, r) {
  ctx.beginPath(); ctx.moveTo(x + r, y); ctx.arcTo(x + w, y, x + w, y + h, r); ctx.arcTo(x + w, y + h, x, y + h, r);
  ctx.arcTo(x, y + h, x, y, r); ctx.arcTo(x, y, x + w, y, r); ctx.closePath();
}

// ---------- paleta (styl: papier + zieleń + czarna typografia) ----------
const P = { cream: '#EBE4D6', paper: '#F6F1E7', ink: '#121212', green: '#c5be56', mint: '#BFEBD0' };
const THEME = {
  cream: { bg: P.cream, ink: P.ink, accent: P.green, fill: P.paper },
  green: { bg: P.green, ink: '#F4EFE3', accent: P.mint, fill: P.green },
};

// ---------- ikony w stylu rycin (kontur + kreskowanie) ----------
function inkStyle(ctx, th, lw = 7) { ctx.strokeStyle = th.ink; ctx.lineWidth = lw; ctx.lineJoin = 'round'; ctx.lineCap = 'round'; }
function hatch(ctx, th, x0, y0, x1, y1, step = 14, ang = -0.8) { // kreskowanie w prostokącie (obcięte do bieżącej ścieżki)
  ctx.save(); ctx.clip(); ctx.strokeStyle = th.ink; ctx.lineWidth = 3;
  for (let x = x0 - (y1 - y0); x < x1; x += step) { ctx.beginPath(); ctx.moveTo(x, y1); ctx.lineTo(x + (y1 - y0) * 0.8, y0); ctx.stroke(); }
  ctx.restore();
}
const ICONS = {
  thermo(ctx, th, t) {
    inkStyle(ctx, th); ctx.fillStyle = th.fill; rr(ctx, -26, -150, 52, 230, 26); ctx.fill(); ctx.stroke();
    ctx.beginPath(); ctx.arc(0, 104, 50, 0, 7); ctx.fill(); ctx.stroke();
    ctx.fillStyle = th.accent; ctx.beginPath(); ctx.arc(0, 104, 34, 0, 7); ctx.fill();
    const lv = 150 + 40 * Math.sin(t * 2); rr(ctx, -10, 100 - lv, 20, lv, 10); ctx.fill();
    ctx.lineWidth = 5; for (let i = 0; i < 6; i++) { ctx.beginPath(); ctx.moveTo(26, -110 + i * 34); ctx.lineTo(i % 2 ? 46 : 60, -110 + i * 34); ctx.stroke(); }
    ctx.beginPath(); rr(ctx, -26, -150, 14, 230, 7); hatch(ctx, th, -30, -150, 0, 80, 10);
  },
  throat(ctx, th, t) {
    inkStyle(ctx, th); ctx.fillStyle = th.fill; rr(ctx, -75, -130, 150, 260, 60); ctx.fill(); ctx.stroke();
    ctx.beginPath(); rr(ctx, -75, -130, 150, 260, 60); hatch(ctx, th, -75, -130, -30, 130, 12);
    const p = 1 + 0.1 * Math.sin(t * 7); ctx.fillStyle = th.accent; ctx.beginPath(); ctx.arc(0, 10, 38 * p, 0, 7); ctx.fill(); ctx.stroke();
    ctx.lineWidth = 6; for (let i = 0; i < 8; i++) { const a = i * Math.PI / 4; ctx.beginPath(); ctx.moveTo(Math.cos(a) * 48 * p, 10 + Math.sin(a) * 48 * p); ctx.lineTo(Math.cos(a) * 66 * p, 10 + Math.sin(a) * 66 * p); ctx.stroke(); }
  },
  drop(ctx, th, t) {
    inkStyle(ctx, th); ctx.fillStyle = th.fill; ctx.beginPath(); ctx.moveTo(0, -130); ctx.bezierCurveTo(100, -20, 90, 100, 0, 100); ctx.bezierCurveTo(-90, 100, -100, -20, 0, -130); ctx.closePath(); ctx.fill(); ctx.stroke();
    hatch(ctx, th, -100, -130, 100, 100, 13);
    ctx.fillStyle = th.accent; ctx.beginPath(); ctx.ellipse(-30, 30, 14, 32, 0.4, 0, 7); ctx.fill();
  },
  mug(ctx, th, t) {
    inkStyle(ctx, th);
    for (let i = 0; i < 3; i++) { const ox = -45 + i * 45, ph = t * 2.5 + i * 1.7; ctx.beginPath(); ctx.moveTo(ox, -75); ctx.bezierCurveTo(ox + 18 * Math.sin(ph), -110, ox - 18 * Math.sin(ph), -140, ox + 10 * Math.sin(ph + 1), -180); ctx.stroke(); }
    ctx.fillStyle = th.fill; ctx.beginPath(); ctx.arc(98, 5, 40, -1.3, 1.3); ctx.stroke();
    rr(ctx, -100, -70, 200, 180, 36); ctx.fill(); ctx.stroke();
    ctx.fillStyle = th.accent; rr(ctx, -88, -58, 176, 44, 20); ctx.fill();
    ctx.beginPath(); rr(ctx, -100, -70, 200, 180, 36); hatch(ctx, th, -100, -70, -40, 110, 12);
    ctx.fillStyle = th.fill; ctx.beginPath(); ctx.arc(-120, 120, 50, 0, 7); ctx.fill(); ctx.stroke(); // plasterek cytryny
    ctx.lineWidth = 4; for (let i = 0; i < 8; i++) { const a = i * Math.PI / 4; ctx.beginPath(); ctx.moveTo(-120, 120); ctx.lineTo(-120 + Math.cos(a) * 44, 120 + Math.sin(a) * 44); ctx.stroke(); }
  },
  bed(ctx, th, t) {
    inkStyle(ctx, th); ctx.fillStyle = th.fill;
    rr(ctx, -140, -80, 22, 170, 8); ctx.fill(); ctx.stroke(); rr(ctx, 120, -10, 22, 100, 8); ctx.fill(); ctx.stroke();
    rr(ctx, -118, 10, 238, 44, 14); ctx.fill(); ctx.stroke();
    ctx.fillStyle = th.accent; rr(ctx, -30, -10, 150, 62, 16); ctx.fill(); ctx.stroke();
    ctx.fillStyle = th.fill; rr(ctx, -112, -22, 80, 34, 16); ctx.fill(); ctx.stroke();
    ctx.fillStyle = th.ink; ctx.font = `52px ${FDISP}`; ctx.textAlign = 'center'; ctx.fillText('Z', 70, -50 - 6 * Math.sin(t * 3)); ctx.font = `34px ${FDISP}`; ctx.fillText('z', 20, -30);
  },
  bottle(ctx, th, t) {
    inkStyle(ctx, th); ctx.fillStyle = th.fill; rr(ctx, -55, -60, 110, 170, 26); ctx.fill(); ctx.stroke(); rr(ctx, -28, -115, 56, 62, 8); ctx.fill(); ctx.stroke();
    ctx.fillStyle = th.accent; rr(ctx, -55, -10, 110, 80, 6); ctx.fill(); ctx.stroke();
    ctx.fillStyle = th.bg; ctx.font = `34px ${FDISP}`; ctx.textAlign = 'center'; ctx.fillText('NaCl', 0, 30); ctx.font = `24px ${FNAR}`; ctx.fillText('0,9%', 0, 56);
    ctx.fillStyle = th.ink; for (let i = 0; i < 5; i++) { const p = (t * 0.6 + i / 5) % 1; ctx.globalAlpha = 1 - p; ctx.beginPath(); ctx.arc(80 + p * 90 + Math.sin(i * 3 + t * 2) * 8, -70 - p * 40, 8 + p * 20, 0, 7); ctx.stroke(); } ctx.globalAlpha = 1;
  },
  pills(ctx, th, t) {
    inkStyle(ctx, th);
    ctx.save(); ctx.rotate(-0.6); ctx.fillStyle = th.fill; rr(ctx, -110, -45, 220, 90, 45); ctx.fill(); ctx.stroke(); ctx.fillStyle = th.accent; ctx.beginPath(); ctx.moveTo(0, -45); ctx.lineTo(65, -45); ctx.arc(65, 0, 45, -Math.PI / 2, Math.PI / 2); ctx.lineTo(0, 45); ctx.closePath(); ctx.fill(); ctx.stroke(); ctx.restore();
    ctx.fillStyle = th.fill; ctx.beginPath(); ctx.arc(70, 90, 56, 0, 7); ctx.fill(); ctx.stroke();
    ctx.fillStyle = th.ink; ctx.font = `46px ${FDISP}`; ctx.textAlign = 'center'; ctx.fillText('D3', 70, 108);
  },
  warn(ctx, th, t) {
    inkStyle(ctx, th, 9); ctx.fillStyle = th.fill; const k = 1 + 0.04 * Math.sin(t * 6); ctx.scale(k, k);
    ctx.beginPath(); ctx.moveTo(0, -130); ctx.lineTo(125, 95); ctx.lineTo(-125, 95); ctx.closePath(); ctx.lineJoin = 'round'; ctx.fill(); ctx.stroke();
    ctx.fillStyle = th.accent; ctx.fillRect(-9, -50, 18, 85); ctx.beginPath(); ctx.arc(0, 62, 12, 0, 7); ctx.fill();
  },
  phone(ctx, th, t) {
    inkStyle(ctx, th); ctx.fillStyle = th.fill; rr(ctx, -62, -110, 124, 220, 24); ctx.fill(); ctx.stroke();
    ctx.beginPath(); rr(ctx, -62, -110, 124, 220, 24); hatch(ctx, th, -62, -110, -20, 110, 12);
    ctx.fillStyle = th.accent; rr(ctx, -42, -84, 84, 150, 8); ctx.fill(); ctx.stroke();
    ctx.lineWidth = 6; for (let i = 0; i < 3; i++) { const p = (t * 1.4 + i / 3) % 1; ctx.globalAlpha = 1 - p; ctx.beginPath(); ctx.arc(70, -70, 30 + p * 60, -1.2, 0.3); ctx.stroke(); } ctx.globalAlpha = 1;
  },
  heart(ctx, th, t) {
    inkStyle(ctx, th, 9); const k = 1 + 0.05 * Math.sin(t * 5); ctx.scale(k, k);
    const path = () => { ctx.beginPath(); ctx.moveTo(0, 110); ctx.bezierCurveTo(-170, 0, -130, -135, -60, -115); ctx.bezierCurveTo(-25, -108, -5, -85, 0, -60); ctx.bezierCurveTo(5, -85, 25, -108, 60, -115); ctx.bezierCurveTo(130, -135, 170, 0, 0, 110); ctx.closePath(); };
    path(); ctx.fillStyle = th.fill; ctx.fill(); ctx.stroke(); path(); hatch(ctx, th, -140, -130, -50, 110, 13);
    ctx.fillStyle = th.accent; ctx.beginPath(); ctx.arc(25, -5, 36, 0, 7); ctx.fill(); ctx.stroke();
  },
  baby(ctx, th, t) {
    inkStyle(ctx, th, 8); ctx.rotate(0.06 * Math.sin(t * 2)); ctx.fillStyle = th.fill;
    for (const x of [-108, 108]) { ctx.beginPath(); ctx.arc(x, 5, 26, 0, 7); ctx.fill(); ctx.stroke(); }
    ctx.beginPath(); ctx.arc(0, 0, 108, 0, 7); ctx.fill(); ctx.stroke();
    ctx.beginPath(); ctx.moveTo(-5, -108); ctx.bezierCurveTo(-30, -160, 45, -165, 25, -125); ctx.stroke();
    ctx.fillStyle = th.ink; for (const x of [-40, 40]) { ctx.beginPath(); ctx.arc(x, -15, 10, 0, 7); ctx.fill(); }
    ctx.fillStyle = th.accent; ctx.beginPath(); ctx.arc(0, 45, 28, 0, 7); ctx.fill(); ctx.stroke();
    ctx.beginPath(); ctx.arc(0, 62, 18, 0, Math.PI); ctx.stroke();
  },
  form(ctx, th, t) {
    inkStyle(ctx, th); ctx.fillStyle = th.fill; rr(ctx, -95, -125, 190, 250, 16); ctx.fill(); ctx.stroke();
    ctx.lineWidth = 6; for (let i = 0; i < 3; i++) { ctx.beginPath(); ctx.moveTo(-60, -70 + i * 42); ctx.lineTo(i === 2 ? 20 : 60, -70 + i * 42); ctx.stroke(); }
    const k = 1 + 0.06 * Math.sin(t * 4); ctx.translate(65, 85); ctx.scale(k, k);
    ctx.fillStyle = th.accent; ctx.beginPath(); ctx.arc(0, 0, 58, 0, 7); ctx.fill(); ctx.stroke();
    ctx.lineWidth = 12; ctx.beginPath(); ctx.moveTo(-26, 2); ctx.lineTo(-6, 24); ctx.lineTo(30, -20); ctx.stroke();
  },
  home(ctx, th, t) {
    inkStyle(ctx, th, 8); ctx.fillStyle = th.fill; ctx.beginPath(); ctx.moveTo(-120, -15); ctx.lineTo(0, -125); ctx.lineTo(120, -15); ctx.lineTo(90, -15); ctx.lineTo(90, 115); ctx.lineTo(-90, 115); ctx.lineTo(-90, -15); ctx.closePath(); ctx.fill(); ctx.stroke();
    hatch(ctx, th, -120, -125, -45, 115, 13);
    const k = 1 + 0.08 * Math.sin(t * 5); ctx.translate(10, 40); ctx.scale(k * 0.4, k * 0.4); inkStyle(ctx, th, 16); ctx.fillStyle = th.accent;
    ctx.beginPath(); ctx.moveTo(0, 110); ctx.bezierCurveTo(-170, 0, -130, -135, -60, -115); ctx.bezierCurveTo(-25, -108, -5, -85, 0, -60); ctx.bezierCurveTo(5, -85, 25, -108, 60, -115); ctx.bezierCurveTo(130, -135, 170, 0, 0, 110); ctx.closePath(); ctx.fill(); ctx.stroke();
  },
  clock48(ctx, th, t) {
    inkStyle(ctx, th, 10); ctx.fillStyle = th.fill; ctx.beginPath(); ctx.arc(0, 0, 120, 0, 7); ctx.fill(); ctx.stroke();
    ctx.strokeStyle = th.accent; ctx.lineWidth = 16; ctx.beginPath(); ctx.arc(0, 0, 96, -Math.PI / 2, -Math.PI / 2 + Math.PI * 2 * clamp((t % 4) / 3)); ctx.stroke();
    ctx.fillStyle = th.ink; ctx.font = `92px ${FDISP}`; ctx.textAlign = 'center'; ctx.textBaseline = 'middle'; ctx.fillText('48H', 0, 6);
  },
};

// ---------- układ: linie typografii pojawiają się jedna po drugiej w tempie czytania ----------
const meas = createCanvas(10, 10).getContext('2d');
const X0 = 80, MAXW = 920;
function words(s) { return s.split(/\s+/).length; }
function wrapNar(s, size, maxW) {
  if (s.includes('\n')) return s.split('\n').flatMap(part => wrapNar(part, size, maxW));
  meas.font = `${size}px ${FNAR}`; const out = []; let cur = '';
  for (const w of s.split(' ')) { const t = cur ? cur + ' ' + w : w; if (meas.measureText(t).width > maxW && cur) { const m = cur.match(/^(.*) (\S)$/); out.push(m ? m[1] : cur); cur = m ? m[2] + ' ' + w : w; } else cur = t; } // bez jednoliterowych słów na końcu wiersza
  if (cur) out.push(cur); return out;
}
function fitSize(s, size, maxW, fam) { meas.font = `${size}px ${fam}`; const w = meas.measureText(s).width; return w > maxW ? Math.floor(size * maxW / w) : size; }

const K = 1.3; // skala typografii względem pierwszej wersji
function splitHeads(sc) {
  for (let i = sc.lines.length - 1; i >= 0; i--) {
    const L = sc.lines[i]; if (L.k !== 'd') continue;
    if (L.s.includes('\n')) { // łamanie ustawione ręcznie
      const parts = L.s.split('\n'); sc.lines.splice(i, 1, ...parts.map((s, j) => ({ ...L, s, gap: j ? L.rowGap : L.gap, at: j ? undefined : L.at })));
      for (const ic of sc.icons) if (ic.at > i) ic.at += parts.length - 1;
      continue;
    }
    if (L.noWrap) continue;
    const max = L.maxW || MAXW; if (fitSize(L.s, L.size * K, max, FDISP) >= L.size * K * 0.78) continue;
    const w = L.s.split(' '); if (w.length < 2) continue;
    let best = 1; for (let j = 1; j < w.length; j++) { const len = n => Math.max(w.slice(0, n).join(' ').length, w.slice(n).join(' ').length); if (len(j) < len(best)) best = j; }
    sc.lines.splice(i, 1, { ...L, s: w.slice(0, best).join(' ') }, { ...L, s: w.slice(best).join(' '), gap: 0, at: undefined });
    for (const ic of sc.icons) if (ic.at > i) ic.at++;
  }
}
function buildScene(sc) {
  let y = sc.startY ?? 190, t = 0.6; sc.ticks = []; sc.pops = [];
  sc.lines.forEach((L, i) => {
    if (L.at != null) t = L.at; L.ts = t; const gap = (L.gap ?? 14) * K; y += gap; L.y = y;
    if (L.k === 'd') { L.size = fitSize(L.s, L.size * K, L.maxW || MAXW, FDISP); L.h = L.size * 1.0; t += 0.35 + 0.13 * words(L.s); }
    else if (L.k === 'n') { L.size = (L.size || 46) * K; L.rows = wrapNar(L.s, L.size, L.maxW || MAXW); L.lh = L.size * 1.2; L.h = L.rows.length * L.lh; t += 0.3 + 0.14 * words(L.s); }
    else if (L.k === 'c') { L.size = (L.size || 46) * K; L.box = L.size; L.rows = wrapNar(L.s, L.size, (L.maxW || MAXW) - L.box - 28); L.lh = L.size * 1.2; L.h = L.rows.length * L.lh; t += 0.3 + 0.14 * words(L.s); }
    else if (L.k === 'p') { L.size = (L.size || 46) * K; L.lh = L.size * 1.25; L.rows = wrapNar(L.s, L.size, L.maxW || MAXW); L.h = L.rows.length * L.lh; L.dur = 0.27 * words(L.s); t += L.dur + 0.2; }
    else if (L.k === 'tag') { L.size = (L.size || 38) * K; meas.font = `${L.size}px ${FNAR}`; L.w = meas.measureText(L.s).width + 56; L.h = L.size * 1.75; y += 6; t += 0.35; }
    else if (L.k === 'b') { L.size = fitSize(L.s, (L.size || 84) * K, (L.maxW || MAXW) - 80, FDISP); meas.font = `${L.size}px ${FDISP}`; L.w = meas.measureText(L.s).width + 80; L.h = L.size * 1.3; y += 30; t += 0.45 + 0.14 * words(L.s); }
    else if (L.k === 'img') { L.h = L.d; t += 0.8; }
    else if (L.k === 'logo') { L.lw = L.full ? MAXW - 60 : 640; L.h = L.full ? L.lw * LOGO.height / LOGO.width + 60 : 340; t += 0.7; }
    y += L.h; sc.ticks.push(L.ts);
  });
  (sc.icons || []).forEach(ic => { const L = sc.lines[ic.at]; ic.ts = L.ts + 0.12; ic.s *= K; ic.cy = ic.y ?? (ic.top ? ic.cy : L.y + L.h / 2); sc.pops.push(ic.ts); });
  sc.dur = sc.fixed ?? t + 1.1; sc.endY = y;
  const last = Math.max(...sc.lines.map(L => L.ts));
  if (sc.dur < last + 0.8) console.log(`UWAGA: plansza ${sc.nr} trwa ${sc.dur} s, a ostatni element pojawia się w ${last.toFixed(1)} s`);
}

function drawLine(ctx, L, th, lt) {
  const a = clamp((lt - L.ts) / 0.5); if (a <= 0) return;
  const col = L.c === 'g' ? th.accent : th.ink;
  ctx.save(); ctx.globalAlpha = eOut(a); const bl = (1 - eOut(a)) * 14; if (bl > 0.3) ctx.filter = `blur(${bl.toFixed(1)}px)`;
  const dy = (1 - eOut(a)) * 36; ctx.translate(0, dy); ctx.textBaseline = 'middle'; ctx.textAlign = L.center ? 'center' : 'left';
  const TX = L.center ? W / 2 : X0;
  if (L.k === 'd') { ctx.font = `${L.size}px ${FDISP}`; ctx.fillStyle = col; ctx.fillText(L.s, TX, L.y + L.h / 2 + L.size * 0.04);
    if (L.strike) { const w = ctx.measureText(L.s).width, p = eOut((lt - L.ts - 0.9) / 0.4); if (p > 0) { ctx.strokeStyle = th.accent === P.green ? P.green : th.accent; ctx.lineWidth = 12; ctx.beginPath(); ctx.moveTo(X0 - 10, L.y + L.h / 2); ctx.lineTo(X0 - 10 + (w + 20) * p, L.y + L.h / 2); ctx.stroke(); } } }
  else if (L.k === 'n') { ctx.font = `${L.size}px ${FNAR}`; ctx.fillStyle = col; L.rows.forEach((row, ri) => ctx.fillText(row, TX, L.y + ri * L.lh + L.lh / 2)); }
  else if (L.k === 'c') { // checkbox: ramka, potem rysujący się ptaszek
    const b = L.box, by = L.y + (L.lh - b) / 2;
    ctx.strokeStyle = th.ink; ctx.lineWidth = 5; ctx.lineJoin = 'round'; ctx.lineCap = 'round'; rr(ctx, X0, by, b, b, 10); ctx.stroke();
    const q = eOut((lt - L.ts - 0.35) / 0.4);
    if (q > 0) { const a1 = clamp(q / 0.4), a2 = clamp((q - 0.4) / 0.6); ctx.strokeStyle = th.accent; ctx.lineWidth = 11; ctx.beginPath(); ctx.moveTo(X0 + b * 0.2, by + b * 0.5);
      ctx.lineTo(X0 + b * (0.2 + 0.22 * a1), by + b * (0.5 + 0.24 * a1)); if (a2 > 0) ctx.lineTo(X0 + b * (0.42 + 0.66 * a2), by + b * (0.74 - 0.7 * a2)); ctx.stroke(); }
    ctx.font = `${L.size}px ${FNAR}`; ctx.fillStyle = col; L.rows.forEach((row, ri) => ctx.fillText(row, X0 + b + 28, L.y + ri * L.lh + L.lh / 2)); }
  else if (L.k === 'tag') { const x = L.center ? (W - L.w) / 2 : X0; ctx.textAlign = 'left'; ctx.fillStyle = th.accent === P.green ? P.green : P.paper; if (th.bg === P.green) ctx.fillStyle = P.paper; ctx.fillRect(x, L.y, L.w, L.h); ctx.font = `${L.size}px ${FNAR}`; ctx.fillStyle = th.bg === P.green ? P.green : P.paper; ctx.fillText(L.s, x + 28, L.y + L.h / 2 + 1); }
  else if (L.k === 'b') {
    ctx.strokeStyle = th.ink; ctx.lineWidth = 5; ctx.lineJoin = 'round'; rr(ctx, X0, L.y, L.w, L.h, 24); ctx.stroke();
    const tx = X0 + L.w - 110; ctx.fillStyle = th.bg; ctx.fillRect(tx - 4, L.y + L.h - 4, 72, 10); ctx.beginPath(); ctx.moveTo(tx, L.y + L.h); ctx.lineTo(tx + 6, L.y + L.h + 44); ctx.lineTo(tx + 62, L.y + L.h); ctx.stroke();
    ctx.font = `${L.size}px ${FDISP}`; ctx.fillStyle = col === th.ink && L.c !== 'k' ? th.accent : col; ctx.fillText(L.s, X0 + 40, L.y + L.h / 2 + L.size * 0.04);
  }
  ctx.restore();
  if (L.k === 'p') { // akapit: słowo po słowie
    ctx.textBaseline = 'middle'; ctx.textAlign = 'left'; ctx.font = `${L.size}px ${FNAR}`; const sp = ctx.measureText(' ').width; const total = words(L.s); let n = 0;
    L.rows.forEach((row, ri) => { let x = X0; for (const w of row.split(' ')) { const ws = L.ts + L.dur * n / total; n++; const aw = clamp((lt - ws) / 0.25);
      if (aw > 0) { ctx.save(); ctx.globalAlpha = aw; const b2 = (1 - aw) * 8; if (b2 > 0.3) ctx.filter = `blur(${b2.toFixed(1)}px)`; ctx.fillStyle = L.c === 'g' ? th.accent : th.ink; ctx.fillText(w, x, L.y + ri * L.lh + L.lh / 2 + (1 - aw) * 14); ctx.restore(); }
      x += ctx.measureText(w).width + sp; } });
  }
  if (L.k === 'img') {
    const p = eBack((lt - L.ts) / 0.6); if (p > 0) { const r = L.d / 2, img = L.img, side = Math.min(img.width, img.height) / L.zoom;
      ctx.save(); ctx.translate(W / 2, L.y + r); ctx.scale(p, p); ctx.globalAlpha = clamp((lt - L.ts) / 0.2);
      ctx.save(); ctx.beginPath(); ctx.arc(0, 0, r, 0, 7); ctx.clip(); ctx.imageSmoothingQuality = 'high';
      ctx.drawImage(img, (img.width - side) / 2 + L.dx * img.width, (img.height - side) / 2 + L.dy * img.height, side, side, -r, -r, L.d, L.d); ctx.restore();
      ctx.strokeStyle = th.accent; ctx.lineWidth = 16; ctx.beginPath(); ctx.arc(0, 0, r - 8, 0, 7); ctx.stroke(); ctx.restore(); }
  }
  if (L.k === 'logo') {
    const p = eBack((lt - L.ts) / 0.6); if (p > 0) { const lw = L.lw, lh = lw * LOGO.height / LOGO.width; ctx.save(); ctx.translate(L.full ? W / 2 : X0 + lw / 2 + 30, L.y + (L.full ? L.h / 2 : 130)); ctx.scale(p, p);
      ctx.imageSmoothingQuality = 'high'; ctx.drawImage(LOGO, -lw / 2, -lh / 2, lw, lh); ctx.restore(); }
  }
}

function drawScene(ctx, sc, lt) {
  const th = THEME[sc.bg];
  ctx.fillStyle = th.bg; ctx.fillRect(0, 0, W, H);
  for (const L of sc.lines) drawLine(ctx, L, th, lt);
  for (const ic of sc.icons || []) {
    const p = eBack((lt - ic.ts) / 0.5); if (p <= 0) continue;
    ctx.save(); ctx.translate(ic.x, ic.cy); ctx.scale(ic.s * p, ic.s * p); ctx.rotate((1 - p) * 0.5); ctx.globalAlpha = clamp((lt - ic.ts) / 0.2);
    ICONS[ic.fn](ctx, { ...th }, lt); ctx.restore();
  }
}

// ---------- plansze (z ../scenariusz_rolka.json) ----------
const TYP = { zdjecie: 'img', checkbox: 'c', naglowek: 'd', linia: 'n', akapit: 'p', etykieta: 'tag', dymek: 'b', logo: 'logo' };
const scenes = SCEN.plansze.map(p => {
  const lines = p.linie.map((l, i) => {
    const k = TYP[l.typ], L = { k, s: l.tekst || '', c: l.akcent ? 'g' : undefined, strike: l.przekreslenie };
    if (k === 'd') L.size = p.nr === 1 ? 130 : 100;
    if (l.rozmiar) L.size = l.rozmiar;
    L.gap = l.odstep_przed ?? (i === 0 ? 0 : { img: 30, c: 30, d: 16, n: 30, p: 40, tag: 24, b: 40, logo: 0 }[k]);
    L.full = l.pelna_szerokosc; L.rowGap = l.odstep_miedzy_wierszami ?? 0; L.noWrap = l.bez_lamania; L.userW = l.max_szerokosc_px;
    L.at = l.pojawia_sie_s; L.center = l.wysrodkuj;
    if (k === 'img') { L.file = l.plik; L.d = l.srednica_px ?? MAXW; L.zoom = l.powiekszenie ?? 1; L.dx = l.przesun_x ?? 0; L.dy = l.przesun_y ?? 0; }
    return L;
  });
  const icons = p.ikony.map(ic => {
    const top = ic.pozycja === 'stala_przy_naglowku', at = ic.przy_linii_nr - 1;
    const o = top ? { fn: ic.nazwa, x: 900, top, cy: 300, s: 0.7, at } : { fn: ic.nazwa, x: 925, s: ic.nazwa === 'clock48' ? 0.48 : 0.38, at };
    return { ...o, x: ic.x ?? o.x, y: ic.y, s: ic.skala ?? o.s };
  });
  // miejsce na ikony: linie obok nich są węższe
  for (const ic of icons) { if (ic.top) { let y = 190; for (const L of lines) { if (y > 330 || lines[0].k === 'logo') break; L.maxW = 620; y += L.k === 'tag' ? 100 : 150; } } else lines[ic.at].maxW = 730; }
  for (const L of lines) if (L.userW) L.maxW = L.userW; // ręczna szerokość ma pierwszeństwo
  return { bg: p.tlo === 'akcentowe' ? 'green' : 'cream', nr: p.nr, fixed: p.dlugosc_s, startY: p.start_y_px, lines, icons };
});
// buildScene mnoży rozmiar nagłówków przez K, a długie zmniejsza do max szerokości
function layout() { let acc = 0; for (const s of scenes) { splitHeads(s); buildScene(s); if (s.voice) s.dur = Math.max(s.dur, VOICE_AT + s.voice.length / SR + VOICE_TAIL); s.start = acc; acc += s.dur; s.end = acc; } DUR = Math.ceil(acc * 10) / 10; scenes[scenes.length - 1].end = DUR; scenes[scenes.length - 1].dur = DUR - scenes[scenes.length - 1].start; }

// ---------- ziarno papieru ----------
const NOISE = Array.from({ length: 4 }, () => { const c = createCanvas(540, 960), x = c.getContext('2d'), im = x.createImageData(540, 960);
  for (let i = 0; i < im.data.length; i += 4) { const v = Math.random() < 0.5 ? 0 : 255; im.data[i] = im.data[i + 1] = im.data[i + 2] = v; im.data[i + 3] = 8 + Math.random() * 8; }
  x.putImageData(im, 0, 0); return c; });

// ---------- klatka: przejście = schodkowe "wsunięcie" nowego tła (jak zielony panel w wideo wzorcowym) ----------
const canvas = createCanvas(W, H); const ctx = canvas.getContext('2d');
const BANDS = 8;
function frame(t) {
  let i = scenes.findIndex(s => t >= s.start && t < s.end); if (i < 0) i = scenes.length - 1;
  const sc = scenes[i], lt = t - sc.start;
  ctx.save(); ctx.clearRect(0, 0, W, H);
  if (i > 0 && lt < TR) {
    const prev = scenes[i - 1]; drawScene(ctx, prev, t - prev.start);
    ctx.save(); ctx.beginPath();
    for (let b = 0; b < BANDS; b++) { const p = inOut((lt - b * 0.045) / 0.38); if (p > 0) ctx.rect(0, b * H / BANDS - 1, W * p, H / BANDS + 2); }
    ctx.clip(); drawScene(ctx, sc, lt); ctx.restore();
  } else drawScene(ctx, sc, lt);
  ctx.restore();
  ctx.imageSmoothingEnabled = false; ctx.drawImage(NOISE[Math.floor(t * 12) % 4], 0, 0, W, H); ctx.imageSmoothingEnabled = true;
  if (t > DUR - 0.3) { ctx.fillStyle = `rgba(235,228,214,${(t - (DUR - 0.3)) / 0.3})`; ctx.fillRect(0, 0, W, H); }
}

// ---------- lektor ----------
const VOICE_AT = 0.7, VOICE_TAIL = 0.6;   // start nagrania po przejściu i zapas na końcu planszy
function loadVoices() {
  let n = 0;
  scenes.forEach((s, i) => {
    const f = voiceFile(SCEN, SCEN.plansze[i]); if (!f || !fs.existsSync(f)) return;
    const r = spawnSync(ffmpeg, ['-v', 'error', '-i', f, '-f', 'f32le', '-ac', '1', '-ar', `${SR}`, '-'], { maxBuffer: 1 << 28 });
    if (r.status !== 0) throw new Error('Nie można odczytać nagrania ' + f + ': ' + r.stderr);
    s.voice = new Float32Array(r.stdout.buffer.slice(r.stdout.byteOffset, r.stdout.byteOffset + r.stdout.length)); n++;
  });
  const need = SCEN.plansze.filter(p => p.lektor).length;
  console.log(`lektor: ${n}/${need} nagrań` + (n < need ? ' (brakujące: uruchom node lektor.js)' : ''));
}
function mixVoice(L, R) { // muzyka i efekty cichną pod głosem
  const gain = new Float32Array(L.length).fill(1), ramp = SR * 0.3, low = 0.3;
  for (const s of scenes) if (s.voice) { const a = Math.floor((s.start + VOICE_AT) * SR), b = a + s.voice.length;
    for (let i = Math.max(0, a - ramp | 0); i < Math.min(L.length, b + ramp); i++) { const d = i < a ? (a - i) / ramp : i > b ? (i - b) / ramp : 0; gain[i] = Math.min(gain[i], low + (1 - low) * d); } }
  for (let i = 0; i < L.length; i++) { L[i] *= gain[i]; R[i] *= gain[i]; }
  for (const s of scenes) if (s.voice) { const a = Math.floor((s.start + VOICE_AT) * SR); for (let k = 0; k < s.voice.length && a + k < L.length; k++) { L[a + k] += s.voice[k]; R[a + k] += s.voice[k]; } }
}

// ---------- audio ----------
function makeAudio() {
  const n = Math.round(SR * DUR); const L = new Float32Array(n), R = new Float32Array(n);
  const chords = [[220, 261.63, 329.63], [174.61, 220, 261.63], [261.63, 329.63, 392], [196, 246.94, 293.66]]; // Am F C G
  const beat = 60 / 100;
  for (let i = 0; i < n; i++) {
    const t = i / SR; const bar = Math.floor(t / (beat * 4)) % 4; const ch = chords[bar]; const ph = (t % (beat * 4)) / (beat * 4);
    let v = 0; for (const f of ch) v += Math.sin(2 * Math.PI * f * t) * 0.5 + Math.sin(2 * Math.PI * f * 2 * t) * 0.12;
    v *= 0.06 * Math.min(1, Math.sin(Math.PI * ph) * 2.2);
    // bass
    v += Math.sin(2 * Math.PI * ch[0] / 2 * t) * 0.07 * Math.min(1, Math.sin(Math.PI * ph) * 3);
    // soft kick on beats, hat on offbeats
    const bt = t % beat; v += Math.sin(2 * Math.PI * (60 + 90 * Math.exp(-bt * 30)) * bt) * Math.exp(-bt * 14) * 0.12;
    const ot = (t + beat / 2) % beat; v += (Math.random() * 2 - 1) * Math.exp(-ot * 60) * 0.02;
    L[i] += v; R[i] += v;
  }
  const add = (st, dur, fn, vol) => { for (let k = 0; k < dur * SR; k++) { const idx = Math.floor(st * SR) + k; if (idx >= n) break; const x = fn(k / SR, k / (dur * SR)) * vol; L[idx] += x; R[idx] += x; } };
  for (let i = 1; i < scenes.length; i++) { // whoosh
    let lp = 0; add(scenes[i].start - 0.05, 0.6, (t, p) => { const w = Math.random() * 2 - 1; lp += (w - lp) * (0.05 + 0.4 * Math.sin(Math.PI * p)); return lp * Math.sin(Math.PI * p); }, 0.55);
  }
  for (const sc of scenes) for (const p of sc.pops || []) add(sc.start + p, 0.18, (t, pp) => Math.sin(2 * Math.PI * (500 + 700 * pp) * t) * Math.exp(-t * 22), 0.18);
  for (const sc of scenes) for (const p of sc.ticks || []) add(sc.start + p, 0.05, (t) => (Math.random() * 2 - 1) * Math.exp(-t * 120), 0.12);
  mixVoice(L, R);
  const fi = SR * 1.0, fo = SR * 1.5; for (let i = 0; i < n; i++) { const g = Math.min(1, i / fi) * Math.min(1, (n - i) / fo); L[i] *= g; R[i] *= g; }
  const buf = Buffer.alloc(n * 8); for (let i = 0; i < n; i++) { buf.writeFloatLE(Math.max(-1, Math.min(1, L[i])), i * 8); buf.writeFloatLE(Math.max(-1, Math.min(1, R[i])), i * 8 + 4); }
  return buf;
}

// ---------- CLI ----------
// node render.js                      -> pełny film (nazwa z scenariusz_rolka.json)
// node render.js --scene 3            -> tylko scena 3 (od jej początku do końca)
// node render.js --from 12 --to 20    -> dowolny fragment w sekundach
// node render.js --still 15.5         -> jedna klatka PNG
// dodatkowo --draft = połowa rozdzielczości, szybki preset (podgląd)
function arg(name) { const i = process.argv.indexOf('--' + name); return i < 0 ? null : (process.argv[i + 1] && !process.argv[i + 1].startsWith('--') ? process.argv[i + 1] : true); }

(async () => {
  LOGO = await require('@napi-rs/canvas').loadImage(path.join(__dirname, 'assets', 'logo.png.webp'));
  if (!arg('bez-lektora')) loadVoices();
  for (const s of scenes) for (const L of s.lines) if (L.k === 'img') L.img = await require('@napi-rs/canvas').loadImage(path.resolve(DIR, L.file));
  layout();
  console.log('dolna krawędź plansz (px):', scenes.map(s => Math.round(s.endY)).join(' / '));
  console.log('plansze (start s):', scenes.map(s => s.start.toFixed(1)).join(' / '), '| razem', DUR, 's');
  const PREV = path.join(DIR, 'preview'); fs.mkdirSync(PREV, { recursive: true });
  const still = arg('still');
  if (still) {
    const t = parseFloat(still); frame(t); const f = path.join(PREV, `klatka_${t}.png`);
    fs.writeFileSync(f, canvas.toBuffer('image/png')); console.log('done', f); return;
  }
  let from = 0, to = DUR, out = OUT;
  const sc = arg('scene');
  if (sc) { const s = scenes[parseInt(sc) - 1]; if (!s) throw new Error('Brak sceny ' + sc); from = s.start; to = s.end; out = path.join(PREV, `scena_${sc}.mp4`); }
  else if (arg('from') || arg('to')) { from = parseFloat(arg('from') || 0); to = Math.min(DUR, parseFloat(arg('to') || DUR)); out = path.join(PREV, `fragment_${from}-${to}.mp4`); }
  const draft = !!arg('draft');
  if (draft) out = out.replace(/\.mp4$/, '_draft.mp4');

  const full = makeAudio();
  const audioPath = path.join(DIR, 'audio.f32');
  fs.writeFileSync(audioPath, full.subarray(Math.floor(from * SR) * 8, Math.floor(to * SR) * 8));
  const vf = draft ? ['-vf', 'scale=540:960'] : [];
  const ff = spawn(ffmpeg, ['-y', '-f', 'rawvideo', '-pix_fmt', 'rgba', '-s', `${W}x${H}`, '-r', `${FPS}`, '-i', '-',
    '-f', 'f32le', '-ar', `${SR}`, '-ac', '2', '-i', audioPath, ...vf,
    '-c:v', 'libx264', '-pix_fmt', 'yuv420p', '-preset', draft ? 'ultrafast' : 'medium', '-crf', draft ? '28' : '23', ...(draft ? [] : ['-maxrate', '4M', '-bufsize', '8M']),
    '-c:a', 'aac', '-b:a', '160k', '-shortest', '-movflags', '+faststart', out], { stdio: ['pipe', 'inherit', 'inherit'] });
  const f0 = Math.round(from * FPS), f1 = Math.round(to * FPS);
  for (let f = f0; f < f1; f++) {
    frame(f / FPS); const data = canvas.data();
    if (!ff.stdin.write(Buffer.from(data.buffer, data.byteOffset, data.byteLength))) await new Promise(r => ff.stdin.once('drain', r));
  }
  ff.stdin.end(); await new Promise(r => ff.on('close', r)); fs.unlinkSync(audioPath); console.log('done', out);
})();
