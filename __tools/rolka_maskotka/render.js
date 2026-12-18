// Rolka z maskotką (Pan Ząbek): stałe tło ze wzorem, plansze odjeżdżają do góry, maskotka w rogu.
// Użycie (z katalogu projektu): node __tools/rolka_maskotka/render.js mity-i-fakty [opcje]
//   (bez opcji)            -> pełny film (nazwa z scenariusz_rolka.json)
//   --scene 3              -> tylko plansza 3
//   --from 12 --to 20      -> dowolny fragment w sekundach
//   --still 15.5           -> jedna klatka PNG
//   --draft                -> połowa rozdzielczości, szybki preset (podgląd)
//   --bez-lektora          -> pomija nagrania lektora
// Plansza z filmem: "typ": "video", "url": "plik.mp4" (względem folderu rolka/ albo http), "volume": 0..1.
// Plansza z animacją w tle: "typ": "animacja", "animacja": nazwa sceny z animacje.js.
// "maskotka": { "postac": "doktor" } zamienia Pana Ząbka na Pana Doktora (maskotka całej kliniki).
// "maskotka": { "czapka": "mikolaj" } w ustawieniach zakłada Panu Ząbkowi czapkę Mikołaja.
const { createCanvas, GlobalFonts, loadImage } = require('@napi-rs/canvas');
const { spawn, spawnSync } = require('child_process');
const fs = require('fs');
const os = require('os');
const path = require('path');
const ffmpeg = require('ffmpeg-static');
const { voiceFile, katalog } = require('./lektor');
const animacje = require('./animacje');
const DIR = katalog();

const FD = path.join(__dirname, 'node_modules', '@fontsource');
GlobalFonts.registerFromPath(`${FD}/anton/files/anton-latin-400-normal.woff2`, 'D');
GlobalFonts.registerFromPath(`${FD}/anton/files/anton-latin-ext-400-normal.woff2`, 'D2');
GlobalFonts.registerFromPath(`${FD}/archivo-narrow/files/archivo-narrow-latin-700-normal.woff2`, 'N');
GlobalFonts.registerFromPath(`${FD}/archivo-narrow/files/archivo-narrow-latin-ext-700-normal.woff2`, 'N2');
const FDISP = 'D2, D', FNAR = 'N2, N';

const W = 1080, H = 1920, FPS = 30, SR = 44100;
const SCEN = JSON.parse(fs.readFileSync(path.join(DIR, 'scenariusz_rolka.json'), 'utf8'));
const OUT = path.join(DIR, SCEN.projekt.plik_wynikowy);
const SET = Object.assign({ lektor_start_s: 0.7, lektor_koniec_s: 0.6, przejazd_s: 0.6, tempo_czytania_s_na_slowo: 0.3 }, SCEN.ustawienia || {});
const MAS = Object.assign({ nazwa: 'Pan Ząbek', x: 880, y: 1470, skala: 1.0 }, SET.maskotka || {});
const WZOR = Object.assign({ przezroczystosc: 0.07, odstep_px: 200 }, SET.wzor_tla || {});
const TR = SET.przejazd_s, TEMPO = SET.tempo_czytania_s_na_slowo;
let DUR = 0, LOGO = null;
const MAS_TOP = MAS.x - 150 < W / 2 ? 1700 : MAS.y - 175 * MAS.skala; // od tej wysokości zaczyna się maskotka
// plansza z filmem: wycinek tła w prawym dolnym rogu (szerokość x wysokość) i pozycja maskotki na nim
const MASV = Object.assign({ x: 952, y: 1715, skala: 0.525, tlo_szerokosc_px: 270, tlo_wysokosc_px: 350 }, SET.maskotka_video || {});
const CORNER_TOP = H - MASV.tlo_wysokosc_px;

// ---------- helpers ----------
const clamp = (x, a = 0, b = 1) => Math.max(a, Math.min(b, x));
const lerp = (a, b, k) => a + (b - a) * k;
const eOut = x => 1 - Math.pow(1 - clamp(x), 3);
const eIn = x => Math.pow(clamp(x), 2.4);
const eBack = x => { x = clamp(x); const c = 1.70158; return 1 + (c + 1) * Math.pow(x - 1, 3) + c * Math.pow(x - 1, 2); };
function rr(ctx, x, y, w, h, r) {
  ctx.beginPath(); ctx.moveTo(x + r, y); ctx.arcTo(x + w, y, x + w, y + h, r); ctx.arcTo(x + w, y + h, x, y + h, r);
  ctx.arcTo(x, y + h, x, y, r); ctx.arcTo(x, y, x + w, y, r); ctx.closePath();
}

// ---------- paleta (ta sama co w pozostałych rolkach + czerwień wyłącznie dla „MIT”) ----------
const P = { cream: '#EBE4D6', paper: '#F6F1E7', ink: '#121212', green: '#c5be56', mint: '#BFEBD0', red: '#D8664C', blush: '#E9A58F', tooth: '#FFFDF7' };
const TH = { bg: P.cream, ink: P.ink, accent: P.green, fill: P.paper };

// ---------- ząb: ten sam kształt dla maskotki, wzoru tła i ikony ----------
function toothPath(ctx) {
  ctx.beginPath(); ctx.moveTo(0, -95);
  ctx.bezierCurveTo(30, -128, 104, -138, 106, -58);
  ctx.bezierCurveTo(108, 0, 88, 40, 78, 98);
  ctx.bezierCurveTo(72, 152, 48, 160, 43, 120);
  ctx.bezierCurveTo(40, 90, 20, 66, 0, 66);
  ctx.bezierCurveTo(-20, 66, -40, 90, -43, 120);
  ctx.bezierCurveTo(-48, 160, -72, 152, -78, 98);
  ctx.bezierCurveTo(-88, 40, -108, 0, -106, -58);
  ctx.bezierCurveTo(-104, -138, -30, -128, 0, -95);
  ctx.closePath();
}
function heartPath(ctx) { // motyw tła dla Pana Doktora
  ctx.beginPath(); ctx.moveTo(0, 100); ctx.bezierCurveTo(-150, 0, -110, -130, 0, -55); ctx.bezierCurveTo(110, -130, 150, 0, 0, 100); ctx.closePath();
}
function hatch(ctx, x0, y0, x1, y1, step = 14) { // kreskowanie obcięte do bieżącej ścieżki
  ctx.save(); ctx.clip(); ctx.beginPath(); ctx.rect(x0, y0, x1 - x0, y1 - y0); ctx.clip(); ctx.strokeStyle = P.ink; ctx.lineWidth = 3;
  for (let x = x0 - (y1 - y0); x < x1; x += step) { ctx.beginPath(); ctx.moveTo(x, y1); ctx.lineTo(x + (y1 - y0) * 0.8, y0); ctx.stroke(); }
  ctx.restore();
}

// ---------- ikony ----------
const ICONS = {
  zab(ctx, th, t) {
    ctx.rotate(0.08 * Math.sin(t * 2)); ctx.lineJoin = 'round'; ctx.lineWidth = 8; ctx.strokeStyle = th.ink; ctx.fillStyle = P.tooth;
    toothPath(ctx); ctx.fill(); ctx.stroke(); toothPath(ctx); hatch(ctx, -110, -140, -30, 150, 12);
    ctx.fillStyle = th.accent; ctx.beginPath(); ctx.arc(34, -48, 20 + 3 * Math.sin(t * 4), 0, 7); ctx.fill(); ctx.stroke();
  },
  iskra(ctx, th, t) {
    ctx.strokeStyle = th.ink; ctx.lineWidth = 8; ctx.lineJoin = 'round'; ctx.fillStyle = th.accent; const k = 1 + 0.1 * Math.sin(t * 5); ctx.scale(k, k);
    ctx.beginPath(); ctx.moveTo(0, -120); ctx.quadraticCurveTo(14, -14, 120, 0); ctx.quadraticCurveTo(14, 14, 0, 120); ctx.quadraticCurveTo(-14, 14, -120, 0); ctx.quadraticCurveTo(-14, -14, 0, -120); ctx.closePath(); ctx.fill(); ctx.stroke();
  },
  warn(ctx, th, t) {
    ctx.strokeStyle = th.ink; ctx.lineWidth = 9; ctx.lineJoin = 'round'; ctx.fillStyle = th.fill; const k = 1 + 0.04 * Math.sin(t * 6); ctx.scale(k, k);
    ctx.beginPath(); ctx.moveTo(0, -130); ctx.lineTo(125, 95); ctx.lineTo(-125, 95); ctx.closePath(); ctx.fill(); ctx.stroke();
    ctx.fillStyle = th.accent; ctx.fillRect(-9, -50, 18, 85); ctx.beginPath(); ctx.arc(0, 62, 12, 0, 7); ctx.fill();
  },
  phone(ctx, th, t) {
    ctx.strokeStyle = th.ink; ctx.lineWidth = 7; ctx.lineJoin = 'round'; ctx.fillStyle = th.fill; rr(ctx, -62, -110, 124, 220, 24); ctx.fill(); ctx.stroke();
    ctx.beginPath(); rr(ctx, -62, -110, 124, 220, 24); hatch(ctx, -62, -110, -20, 110, 12);
    ctx.fillStyle = th.accent; rr(ctx, -42, -84, 84, 150, 8); ctx.fill(); ctx.stroke();
    ctx.lineWidth = 6; for (let i = 0; i < 3; i++) { const p = (t * 1.4 + i / 3) % 1; ctx.globalAlpha = 1 - p; ctx.beginPath(); ctx.arc(70, -70, 30 + p * 60, -1.2, 0.3); ctx.stroke(); } ctx.globalAlpha = 1;
  },
  clock(ctx, th, t) {
    ctx.strokeStyle = th.ink; ctx.lineWidth = 10; ctx.fillStyle = th.fill; ctx.beginPath(); ctx.arc(0, 0, 120, 0, 7); ctx.fill(); ctx.stroke();
    ctx.lineCap = 'round'; ctx.lineWidth = 12; ctx.beginPath(); ctx.moveTo(0, 0); ctx.lineTo(0, -80); ctx.stroke();
    ctx.beginPath(); ctx.moveTo(0, 0); ctx.lineTo(Math.cos(t * 3) * 60, Math.sin(t * 3) * 60); ctx.stroke();
  },
};

// ---------- układ ----------
const meas = createCanvas(10, 10).getContext('2d');
const X0 = 80, MAXW = 920, K = 1.3;
const words = s => s.split(/\s+/).filter(Boolean).length;
function wrapNar(s, size, maxW) {
  if (s.includes('\n')) return s.split('\n').flatMap(part => wrapNar(part, size, maxW));
  meas.font = `${size}px ${FNAR}`; const out = []; let cur = '';
  for (const w of s.split(' ')) { const t = cur ? cur + ' ' + w : w; if (meas.measureText(t).width > maxW && cur) { const m = cur.match(/^(.*) (\S)$/); out.push(m ? m[1] : cur); cur = m ? m[2] + ' ' + w : w; } else cur = t; }
  if (cur) out.push(cur); return out;
}
function fitSize(s, size, maxW, fam) { meas.font = `${size}px ${fam}`; const w = meas.measureText(s).width; return w > maxW ? Math.floor(size * maxW / w) : size; }

const TYP = { checkbox: 'c', naglowek: 'd', linia: 'n', akapit: 'p', etykieta: 'tag', dymek: 'b', logo: 'logo', pieczec: 's' };
const scenes = SCEN.plansze.map(p => {
  if (p.typ === 'video' && !p.url) throw new Error(`Plansza ${p.nr}: plansza typu "video" wymaga pola "url"`);
  if (p.typ === 'animacja' && !animacje.nazwy.includes(p.animacja)) throw new Error(`Plansza ${p.nr}: "animacja" musi być jedną z: ${animacje.nazwy.join(', ')}`);
  const lines = (p.linie || []).map((l, i) => {
    const k = TYP[l.typ]; if (!k) throw new Error(`Plansza ${p.nr}: nieznany typ linii „${l.typ}”`);
    const L = { k, s: l.tekst || '', c: l.akcent ? 'g' : undefined, strike: l.przekreslenie, variant: l.wariant };
    if (k === 'd') L.size = p.nr === 1 ? 130 : 100;
    if (l.rozmiar) L.size = l.rozmiar;
    L.gap = l.odstep_przed ?? (i === 0 ? 0 : { c: 30, d: 16, n: 30, p: 40, tag: 24, b: 40, logo: 0, s: 30 }[k]);
    L.full = l.pelna_szerokosc; L.rowGap = l.odstep_miedzy_wierszami ?? 0; L.noWrap = l.bez_lamania; L.userW = l.max_szerokosc_px;
    L.at = l.pojawia_sie_s; L.center = l.wysrodkuj;
    return L;
  });
  const icons = (p.ikony || []).map(ic => {
    const top = ic.pozycja === 'stala_przy_naglowku', at = ic.przy_linii_nr - 1;
    if (!lines[at]) throw new Error(`Plansza ${p.nr}: ikona „${ic.nazwa}” wskazuje linię ${ic.przy_linii_nr}, której nie ma`);
    const o = top ? { fn: ic.nazwa, x: 900, top, cy: 300, s: 0.7, at } : { fn: ic.nazwa, x: 925, s: 0.38, at };
    return { ...o, x: ic.x ?? o.x, y: ic.y, s: ic.skala ?? o.s };
  });
  for (const ic of icons) { if (ic.top) { let y = 190; for (const L of lines) { if (y > 330 || lines[0].k === 'logo') break; L.maxW = 620; y += L.k === 'tag' ? 100 : 150; } } else lines[ic.at].maxW = 730; }
  for (const L of lines) if (L.userW) L.maxW = L.userW;
  const video = p.typ === 'video' ? { url: p.url, volume: Math.max(0, p.volume ?? 1) } : null;
  return { nr: p.nr, video, anim: p.typ === 'animacja' ? p.animacja : null, mood: p.nastroj || 'radosny', fixed: p.dlugosc_s, startY: p.start_y_px, lektorStart: p.lektor_start_s, lektorEnd: p.lektor_koniec_s, lines, icons };
});

function splitHeads(sc) {
  for (let i = sc.lines.length - 1; i >= 0; i--) {
    const L = sc.lines[i]; if (L.k !== 'd') continue;
    if (L.s.includes('\n')) {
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
  // 1) pozycje pionowe i „koszt czasowy” każdej linii (przy tempie 1,0)
  let y = sc.startY ?? 190; sc.pops = []; sc.ticks = []; sc.thumps = [];
  sc.lines.forEach(L => {
    y += (L.gap ?? 14) * K; L.y = y;
    const wc = words(L.s); L.pdur = 0;
    if (L.k === 'd') { L.size = fitSize(L.s, L.size * K, L.maxW || MAXW, FDISP); L.h = L.size; L.inc = 0.25 + TEMPO * wc; }
    else if (L.k === 'n') { L.size = (L.size || 46) * K; L.rows = wrapNar(L.s, L.size, L.maxW || MAXW); L.lh = L.size * 1.2; L.h = L.rows.length * L.lh; L.inc = 0.25 + TEMPO * wc; }
    else if (L.k === 'c') { L.size = (L.size || 46) * K; L.box = L.size; L.rows = wrapNar(L.s, L.size, (L.maxW || MAXW) - L.box - 28); L.lh = L.size * 1.2; L.h = L.rows.length * L.lh; L.inc = 0.25 + TEMPO * wc; }
    else if (L.k === 'p') { L.size = (L.size || 46) * K; L.lh = L.size * 1.25; L.rows = wrapNar(L.s, L.size, L.maxW || MAXW); L.h = L.rows.length * L.lh; L.pdur = 0.9 * TEMPO * wc; L.inc = L.pdur + 0.2; }
    else if (L.k === 'tag') { L.size = fitSize(L.s, (L.size || 38) * K, (L.maxW || MAXW) - 56, FNAR); meas.font = `${L.size}px ${FNAR}`; L.w = meas.measureText(L.s).width + 56; L.h = L.size * 1.75; y += 6; L.inc = 0.4; }
    else if (L.k === 'b') { L.size = fitSize(L.s, (L.size || 84) * K, (L.maxW || MAXW) - 80, FDISP); meas.font = `${L.size}px ${FDISP}`; L.w = meas.measureText(L.s).width + 80; L.h = L.size * 1.3; y += 30; L.inc = 0.45 + 0.14 * wc; }
    else if (L.k === 's') { L.size = (L.size || 70) * K; meas.font = `${L.size}px ${FDISP}`; L.w = meas.measureText(L.s).width + 90; L.h = L.size * 1.45; L.inc = 0.6; }
    else if (L.k === 'logo') { L.lw = L.full ? MAXW - 60 : 640; L.h = L.full ? L.lw * LOGO.height / LOGO.width + 60 : 340; L.inc = 0.7; }
    y += L.h;
  });
  // wyśrodkowanie w pionie nad maskotką (wyłączone, gdy podano start_y_px)
  const top = sc.startY ?? 190, area = MAS_TOP - 190, off = sc.startY != null || sc.video || sc.anim ? 0 : clamp((area - (y - top)) * 0.35, 0, 300);
  if (off) { for (const L of sc.lines) L.y += off; y += off; sc.off = off; }
  sc.endY = y;
  // 2) czasy: tempo czytania dopasowane do nagrania (jeśli jest i nie ma ręcznych pojawia_sie_s)
  const hasV = !!sc.voice, vlen = hasV ? sc.voice.length / SR : 0;
  sc.vAt = sc.lektorStart ?? SET.lektor_start_s; const tail = sc.lektorEnd ?? SET.lektor_koniec_s;
  const base = hasV ? sc.vAt : 0.45, manual = sc.lines.some(L => L.at != null);
  const total = sc.lines.reduce((a, L) => a + L.inc, 0);
  const scale = hasV && !manual ? clamp(vlen * 0.85 / Math.max(total, 0.1), 0.6, 2.2) : 1;
  let t = base;
  sc.lines.forEach(L => { if (L.at != null) t = L.at; L.ts = t; L.dur = L.pdur * scale; t += L.inc * scale;
    sc.ticks.push(L.ts); if (L.k === 's') sc.thumps.push(L.ts + 0.2); });
  sc.icons.forEach(ic => { const L = sc.lines[ic.at]; ic.ts = L.ts + 0.12; ic.s *= K; ic.cy = ic.y ?? (ic.top ? ic.cy + (sc.off || 0) : L.y + L.h / 2); sc.pops.push(ic.ts); });
  sc.dur = sc.fixed ?? (sc.video ? Math.max(sc.video.len, sc.lines.length ? t + 1.0 : 0) : t + 1.0);
  if (hasV) sc.dur = Math.max(sc.dur, sc.vAt + vlen + tail);
  const last = Math.max(0, ...sc.lines.map(L => L.ts));
  if (sc.dur < last + 0.8) console.log(`UWAGA: plansza ${sc.nr} trwa ${sc.dur} s, a ostatni element pojawia się w ${last.toFixed(1)} s`);
}
function layout() {
  let acc = 0;
  scenes.forEach((s, i) => { splitHeads(s); buildScene(s); s.start = acc; s.last = i === scenes.length - 1; s.total = s.dur + (s.last ? 0.5 : TR); acc += s.total; s.end = acc; });
  DUR = Math.ceil(acc * 10) / 10; const l = scenes[scenes.length - 1]; l.end = DUR; l.total = DUR - l.start;
}

// ---------- rysowanie linii ----------
function drawLine(ctx, L, th, lt) {
  const a = clamp((lt - L.ts) / 0.5); if (a <= 0) return;
  const col = L.c === 'g' ? th.accent : th.ink;
  ctx.save(); ctx.globalAlpha = eOut(a); const bl = (1 - eOut(a)) * 14; if (bl > 0.3) ctx.filter = `blur(${bl.toFixed(1)}px)`;
  const dy = L.k === 's' ? 0 : (1 - eOut(a)) * 36; ctx.translate(0, dy); ctx.textBaseline = 'middle'; ctx.textAlign = L.center ? 'center' : 'left';
  const TX = L.center ? W / 2 : X0;
  if (L.k === 'd') { ctx.font = `${L.size}px ${FDISP}`; ctx.fillStyle = col; ctx.fillText(L.s, TX, L.y + L.h / 2 + L.size * 0.04);
    if (L.strike) { const w = ctx.measureText(L.s).width, p = eOut((lt - L.ts - 0.9) / 0.4); if (p > 0) { ctx.strokeStyle = P.red; ctx.lineWidth = 12; ctx.beginPath(); ctx.moveTo(X0 - 10, L.y + L.h / 2); ctx.lineTo(X0 - 10 + (w + 20) * p, L.y + L.h / 2); ctx.stroke(); } } }
  else if (L.k === 'n') { ctx.font = `${L.size}px ${FNAR}`; ctx.fillStyle = col; L.rows.forEach((row, ri) => ctx.fillText(row, TX, L.y + ri * L.lh + L.lh / 2)); }
  else if (L.k === 'c') {
    const b = L.box, by = L.y + (L.lh - b) / 2;
    ctx.strokeStyle = th.ink; ctx.lineWidth = 5; ctx.lineJoin = 'round'; ctx.lineCap = 'round'; rr(ctx, X0, by, b, b, 10); ctx.stroke();
    const q = eOut((lt - L.ts - 0.35) / 0.4);
    if (q > 0) { const a1 = clamp(q / 0.4), a2 = clamp((q - 0.4) / 0.6); ctx.strokeStyle = th.accent; ctx.lineWidth = 11; ctx.beginPath(); ctx.moveTo(X0 + b * 0.2, by + b * 0.5);
      ctx.lineTo(X0 + b * (0.2 + 0.22 * a1), by + b * (0.5 + 0.24 * a1)); if (a2 > 0) ctx.lineTo(X0 + b * (0.42 + 0.66 * a2), by + b * (0.74 - 0.7 * a2)); ctx.stroke(); }
    ctx.textAlign = 'left'; ctx.font = `${L.size}px ${FNAR}`; ctx.fillStyle = col; L.rows.forEach((row, ri) => ctx.fillText(row, X0 + b + 28, L.y + ri * L.lh + L.lh / 2)); }
  else if (L.k === 'tag') { const x = L.center ? (W - L.w) / 2 : X0; ctx.textAlign = 'left'; ctx.fillStyle = P.ink; ctx.fillRect(x, L.y, L.w, L.h); ctx.font = `${L.size}px ${FNAR}`; ctx.fillStyle = P.paper; ctx.fillText(L.s, x + 28, L.y + L.h / 2 + 1); }
  else if (L.k === 'b') {
    ctx.strokeStyle = th.ink; ctx.lineWidth = 5; ctx.lineJoin = 'round'; rr(ctx, X0, L.y, L.w, L.h, 24); ctx.stroke();
    const tx = X0 + L.w - 110; ctx.fillStyle = th.bg; ctx.fillRect(tx - 4, L.y + L.h - 4, 72, 10); ctx.beginPath(); ctx.moveTo(tx, L.y + L.h); ctx.lineTo(tx + 6, L.y + L.h + 44); ctx.lineTo(tx + 62, L.y + L.h); ctx.stroke();
    ctx.textAlign = 'left'; ctx.font = `${L.size}px ${FDISP}`; ctx.fillStyle = L.c === 'g' ? th.accent : th.ink; ctx.fillText(L.s, X0 + 40, L.y + L.h / 2 + L.size * 0.04);
  }
  ctx.restore();
  if (L.k === 's') { // pieczęć: „przybija się” z lekkim przechyłem
    const p = eBack((lt - L.ts) / 0.35); if (p > 0) {
      const mit = L.variant !== 'fakt', x = L.center ? (W - L.w) / 2 : X0, cx = x + L.w / 2, cy = L.y + L.h / 2, k = lerp(1.7, 1, p);
      ctx.save(); ctx.globalAlpha = clamp((lt - L.ts) / 0.12); ctx.translate(cx, cy); ctx.rotate(-0.07); ctx.scale(k, k);
      ctx.fillStyle = mit ? P.red : P.green; ctx.strokeStyle = P.ink; ctx.lineWidth = 8; ctx.lineJoin = 'round'; rr(ctx, -L.w / 2, -L.h / 2, L.w, L.h, 18); ctx.fill(); ctx.stroke();
      ctx.lineWidth = 3; rr(ctx, -L.w / 2 + 12, -L.h / 2 + 12, L.w - 24, L.h - 24, 10); ctx.stroke();
      ctx.textAlign = 'center'; ctx.textBaseline = 'middle'; ctx.font = `${L.size}px ${FDISP}`; ctx.fillStyle = mit ? P.paper : P.ink; ctx.fillText(L.s, 0, L.size * 0.04); ctx.restore(); } }
  if (L.k === 'p') {
    ctx.textBaseline = 'middle'; ctx.textAlign = 'left'; ctx.font = `${L.size}px ${FNAR}`; const sp = ctx.measureText(' ').width; const total = words(L.s); let n = 0;
    L.rows.forEach((row, ri) => { let x = X0; for (const w of row.split(' ')) { const ws = L.ts + L.dur * n / total; n++; const aw = clamp((lt - ws) / 0.25);
      if (aw > 0) { ctx.save(); ctx.globalAlpha = aw; const b2 = (1 - aw) * 8; if (b2 > 0.3) ctx.filter = `blur(${b2.toFixed(1)}px)`; ctx.fillStyle = L.c === 'g' ? th.accent : th.ink; ctx.fillText(w, x, L.y + ri * L.lh + L.lh / 2 + (1 - aw) * 14); ctx.restore(); }
      x += ctx.measureText(w).width + sp; } });
  }
  if (L.k === 'logo') {
    const p = eBack((lt - L.ts) / 0.6); if (p > 0) { const lw = L.lw, lh = lw * LOGO.height / LOGO.width; ctx.save(); ctx.translate(L.full ? W / 2 : X0 + lw / 2 + 30, L.y + (L.full ? L.h / 2 : 130)); ctx.scale(p, p);
      ctx.imageSmoothingQuality = 'high'; ctx.drawImage(LOGO, -lw / 2, -lh / 2, lw, lh); ctx.restore(); }
  }
}

function drawScene(ctx, sc, lt) { // lt = czas od początku planszy; po sc.dur plansza odjeżdża do góry
  ctx.save(); ctx.translate(0, sc.video || sc.anim ? videoShift(sc, lt) : -exitK(sc, lt) * (sc.endY + 140));
  if (sc.video || sc.anim) for (const L of sc.lines) drawPlate(ctx, L, lt);
  for (const L of sc.lines) drawLine(ctx, L, TH, lt);
  for (const ic of sc.icons) {
    const p = eBack((lt - ic.ts) / 0.5); if (p <= 0) continue;
    ctx.save(); ctx.translate(ic.x, ic.cy); ctx.scale(ic.s * p, ic.s * p); ctx.rotate((1 - p) * 0.5); ctx.globalAlpha = clamp((lt - ic.ts) / 0.2);
    ICONS[ic.fn](ctx, { ...TH }, lt); ctx.restore();
  }
  ctx.restore();
}

// ---------- plansza z filmem ----------
const exitK = (sc, lt) => sc.last ? 0 : eIn((lt - sc.dur) / TR); // 0 -> 1 podczas odjazdu planszy
const videoShift = (sc, lt) => -exitK(sc, lt) * H;
function drawPlate(ctx, L, lt) { // jasna podkładka pod tekstem, żeby był czytelny na filmie
  const a = eOut((lt - L.ts) / 0.4); if (a <= 0 || L.k === 'tag' || L.k === 's') return; // etykieta i pieczęć mają własne tło
  let w, h = L.h;
  if (L.k === 'logo') w = L.lw;
  else if (L.k === 'b') { w = L.w; h += 48; }
  else { meas.font = `${L.size}px ${L.k === 'd' ? FDISP : FNAR}`; w = Math.max(...(L.rows || [L.s]).map(r => meas.measureText(r).width)); if (L.k === 'c') w += L.box + 28; }
  const x = L.k === 'logo' ? (L.full ? (W - w) / 2 : X0 + 30) : L.center && L.k !== 'b' && L.k !== 'c' && L.k !== 'p' ? (W - w) / 2 : X0;
  ctx.save(); ctx.globalAlpha = a; ctx.fillStyle = P.cream; const up = L.k === 'd' ? L.size * 0.1 : 0; // litery nagłówka sięgają wyżej niż jego ramka
  rr(ctx, x - 24, L.y - 12 - up, w + 48, h + 24, 18); ctx.fill(); ctx.restore();
}
function drawVideo(ctx, sc, lt) {
  if (!sc.video.img) return;
  ctx.save(); ctx.globalAlpha = clamp(lt / 0.35); ctx.drawImage(sc.video.img, 0, videoShift(sc, lt), W, H); ctx.restore();
}
function drawAnim(ctx, sc, t) {
  const lt = t - sc.start;
  ctx.save(); ctx.globalAlpha = clamp(lt / 0.35); ctx.translate(0, videoShift(sc, lt)); animacje.rysuj(ctx, sc.anim, lt / sc.dur, t); ctx.restore();
}
function drawCorner(ctx, sc, lt) { // wycinek stałego tła w prawym dolnym rogu, przykrywa film
  const i = scenes.indexOf(sc), prev = scenes[i - 1], next = scenes[i + 1];
  let k = 1;
  if (!prev?.video) k = eOut(lt / 0.5);                 // wsuwa się, chyba że poprzednia plansza też była filmem
  if (!next?.video) k *= 1 - exitK(sc, lt);             // chowa się razem z odjazdem filmu
  if (k <= 0.001) return;
  const w = MASV.tlo_szerokosc_px, top = CORNER_TOP, r = Math.min(130, w / 2), left = W - w;
  ctx.save(); ctx.translate((1 - k) * (w + 30), (1 - k) * MASV.tlo_wysokosc_px * 0.4);
  const shape = () => { ctx.beginPath(); ctx.moveTo(W + 40, top); ctx.lineTo(left + r, top); ctx.quadraticCurveTo(left, top, left, top + r); ctx.lineTo(left, H + 40); ctx.lineTo(W + 40, H + 40); ctx.closePath(); };
  shape(); ctx.strokeStyle = P.green; ctx.lineWidth = 18; ctx.stroke();
  ctx.save(); shape(); ctx.clip(); ctx.drawImage(BG, 0, 0); ctx.restore();
  shape(); ctx.strokeStyle = P.ink; ctx.lineWidth = 5; ctx.stroke();
  ctx.restore();
}
function ffRun(args, opts = {}) {
  const r = spawnSync(ffmpeg, args, { maxBuffer: 1 << 29, ...opts });
  if (r.error) throw r.error;
  return r;
}
function loadVideos() { // długość i ścieżka dźwiękowa każdego filmu
  for (const s of scenes) if (s.video) {
    const v = s.video, src = /^https?:\/\//i.test(v.url) ? v.url : path.resolve(DIR, v.url);
    if (src !== v.url && !fs.existsSync(src)) throw new Error(`Plansza ${s.nr}: nie ma pliku wideo ${src}`);
    const info = ffRun(['-hide_banner', '-i', src]).stderr.toString();
    const d = info.match(/Duration: (\d+):(\d+):([\d.]+)/);
    if (!d || !/Stream #.*Video:/.test(info)) throw new Error(`Plansza ${s.nr}: nie można odczytać wideo ${src}\n${info.slice(-400)}`);
    v.src = src; v.len = d[1] * 3600 + d[2] * 60 + Number(d[3]); v.hasAudio = /Stream #.*Audio:/.test(info);
  }
}
let TMP = null;
process.on('exit', () => { if (TMP) fs.rmSync(TMP, { recursive: true, force: true }); });
async function prepareFrame(t) { // przed narysowaniem klatki: wczytaj odpowiednią klatkę filmu
  const s = scenes.find(s => t >= s.start && t < s.end) || scenes[scenes.length - 1]; if (!s.video) return;
  const v = s.video;
  if (!v.dir) { // przy pierwszym użyciu: rozpakowanie klatek (kadr wypełnia cały ekran) do folderu tymczasowego
    TMP = TMP || fs.mkdtempSync(path.join(os.tmpdir(), 'rolka-video-'));
    v.dir = path.join(TMP, `plansza_${s.nr}`); fs.mkdirSync(v.dir);
    const r = ffRun(['-v', 'error', '-i', v.src, '-t', `${s.total}`, '-an', '-vf', `fps=${FPS},scale=${W}:${H}:force_original_aspect_ratio=increase,crop=${W}:${H}`, '-q:v', '3', path.join(v.dir, '%05d.jpg')]);
    v.count = fs.readdirSync(v.dir).length;
    if (r.status !== 0 || !v.count) throw new Error(`Plansza ${s.nr}: błąd dekodowania wideo: ${r.stderr}`);
  }
  const n = Math.min(v.count, Math.max(1, Math.floor((t - s.start) * FPS + 1e-6) + 1)); // film krótszy niż plansza: zostaje ostatnia klatka
  if (v.n !== n) { v.img = await loadImage(path.join(v.dir, `${String(n).padStart(5, '0')}.jpg`)); v.n = n; }
}
function mixVideo(L, R) { // dźwięk filmów; muzyka w tle cichnie, gdy film gra z dźwiękiem
  for (const s of scenes) {
    const v = s.video; if (!v || !v.hasAudio || v.volume <= 0) continue;
    const r = ffRun(['-v', 'error', '-i', v.src, '-t', `${s.total}`, '-vn', '-f', 'f32le', '-ac', '2', '-ar', `${SR}`, '-']);
    if (r.status !== 0) throw new Error(`Plansza ${s.nr}: nie można odczytać dźwięku wideo: ${r.stderr}`);
    const a = new Float32Array(r.stdout.buffer.slice(r.stdout.byteOffset, r.stdout.byteOffset + r.stdout.length));
    const st = Math.floor(s.start * SR), len = Math.floor(s.total * SR), ramp = SR * 0.3;
    for (let i = 0; i < len && st + i < L.length; i++) {
      const edge = clamp(Math.min(i, len - i) / ramp), duck = 1 - 0.75 * edge;
      L[st + i] *= duck; R[st + i] *= duck;
      if (2 * i + 1 < a.length) { L[st + i] += a[2 * i] * v.volume * edge; R[st + i] += a[2 * i + 1] * v.volume * edge; }
    }
  }
}

// ---------- stałe tło: papier + delikatny wzór (zęby i iskierki) ----------
const BG = (() => {
  const c = createCanvas(W, H), x = c.getContext('2d'); x.fillStyle = P.cream; x.fillRect(0, 0, W, H);
  const step = WZOR.odstep_px; x.globalAlpha = WZOR.przezroczystosc; x.strokeStyle = P.ink; x.lineWidth = 5; x.lineJoin = 'round'; x.lineCap = 'round';
  for (let row = -1, r = 0; row * step < H + step; row++, r++) for (let col = -1; col * step < W + step; col++) {
    const cx = col * step + (r % 2 ? step / 2 : 0), cy = row * step + step / 2, rot = ((row + col) % 2 ? 1 : -1) * 0.28;
    x.save(); x.translate(cx, cy); x.rotate(rot); x.scale(0.28, 0.28); x.lineWidth = 5 / 0.28; (MAS.postac === 'doktor' ? heartPath : toothPath)(x); x.stroke(); x.restore();
    x.save(); x.translate(cx + step / 2, cy + step / 2 * (r % 2 ? -1 : 1)); x.lineWidth = 5; x.beginPath(); x.moveTo(-9, 0); x.lineTo(9, 0); x.moveTo(0, -9); x.lineTo(0, 9); x.stroke(); x.restore();
  }
  return c;
})();
const NOISE = Array.from({ length: 4 }, () => { const c = createCanvas(540, 960), x = c.getContext('2d'), im = x.createImageData(540, 960);
  for (let i = 0; i < im.data.length; i += 4) { const v = Math.random() < 0.5 ? 0 : 255; im.data[i] = im.data[i + 1] = im.data[i + 2] = v; im.data[i + 3] = 8 + Math.random() * 8; }
  x.putImageData(im, 0, 0); return c; });

// ---------- maskotka: Pan Ząbek ----------
// parametry nastroju: curve = uśmiech(+)/smutek(−), open = otwarcie ust, browY = brwi w górę, tilt = brwi zmartwione(+)/groźne(−),
// L/R = pozycja dłoni względem środka ciała, wave = machanie prawą ręką, thumb = kciuk w górze
const MOODS = {
  radosny:   { curve: 0.8, open: 0.0, browY: 0.0, tilt: 0.0, L: [-150, 70], R: [150, 70], wave: 0.0 },
  macha:     { curve: 0.9, open: 0.1, browY: 0.2, tilt: 0.0, L: [-150, 70], R: [165, -130], wave: 1.0 },
  zdziwiony: { curve: 0.0, open: 0.55, browY: 1.0, tilt: 0.0, L: [-160, -110], R: [160, -110], wave: 0.2 },
  zmartwiony:{ curve: -0.8, open: 0.0, browY: 0.0, tilt: 1.0, L: [-130, 80], R: [130, 80], wave: 0.0 },
  kciuk:     { curve: 1.0, open: 0.2, browY: 0.4, tilt: 0.0, L: [-150, 70], R: [170, -40], wave: 0.0, thumb: 1 },
  mysli:     { curve: -0.15, open: 0.0, browY: 0.5, tilt: 0.5, L: [-150, 70], R: [40, 62], wave: 0.0 },
};
const mood = n => MOODS[n] || MOODS.radosny;
function mix(a, b, k) { const o = {}; for (const key of Object.keys(MOODS.radosny)) { const va = a[key] ?? 0, vb = b[key] ?? 0; o[key] = Array.isArray(va) ? [lerp(va[0], vb[0], k), lerp(va[1], vb[1], k)] : lerp(va, vb, k); } o.thumb = lerp(a.thumb || 0, b.thumb || 0, k); return o; }

function arm(ctx, sx, sy, hx, hy, bend) {
  const mx = (sx + hx) / 2 + bend, my = (sy + hy) / 2 + 24;
  ctx.lineCap = 'round'; ctx.strokeStyle = P.ink; ctx.lineWidth = 22; ctx.beginPath(); ctx.moveTo(sx, sy); ctx.quadraticCurveTo(mx, my, hx, hy); ctx.stroke();
  ctx.strokeStyle = P.tooth; ctx.lineWidth = 10; ctx.beginPath(); ctx.moveTo(sx, sy); ctx.quadraticCurveTo(mx, my, hx, hy); ctx.stroke();
}
function hand(ctx, x, y, thumb, fill = P.tooth) {
  ctx.lineWidth = 7; ctx.strokeStyle = P.ink; ctx.fillStyle = fill;
  if (thumb > 0.05) { ctx.save(); ctx.translate(x, y); ctx.scale(1, thumb); ctx.beginPath(); ctx.ellipse(0, -26, 11, 22, 0, 0, 7); ctx.fill(); ctx.stroke(); ctx.restore(); }
  ctx.beginPath(); ctx.arc(x, y, 21, 0, 7); ctx.fill(); ctx.stroke();
}
// Pan Doktor: okrągła głowa, biały fartuch i stetoskop; twarz, ręce i nastroje te same co u Pana Ząbka
const SKIN = '#F5CBA7', HAIR = '#5A4034';
function doctorBody(ctx) {
  ctx.strokeStyle = P.ink; ctx.lineWidth = 8; ctx.lineJoin = 'round'; ctx.lineCap = 'round';
  for (const x of [-52, 14]) { ctx.fillStyle = P.ink; rr(ctx, x, 140, 38, 42, 14); ctx.fill(); } // nogi
  const coat = () => { ctx.beginPath(); ctx.moveTo(-62, 52); ctx.quadraticCurveTo(-88, 66, -96, 154); ctx.lineTo(96, 154); ctx.quadraticCurveTo(88, 66, 62, 52); ctx.closePath(); };
  coat(); // fartuch
  ctx.fillStyle = P.tooth; ctx.fill(); ctx.save(); hatch(ctx, -110, 50, -52, 160, 12); ctx.restore(); coat(); ctx.stroke();
  ctx.beginPath(); ctx.moveTo(-34, 62); ctx.lineTo(0, 108); ctx.lineTo(34, 62); ctx.closePath(); ctx.fillStyle = P.green; ctx.fill(); ctx.stroke(); // koszulka pod fartuchem
  ctx.beginPath(); ctx.moveTo(0, 108); ctx.lineTo(0, 154); ctx.lineWidth = 5; ctx.stroke();
  ctx.lineWidth = 8; ctx.beginPath(); ctx.arc(0, -30, 100, 0, 7); ctx.fillStyle = SKIN; ctx.fill(); ctx.stroke(); // głowa
  ctx.beginPath(); ctx.moveTo(-99, -40); ctx.bezierCurveTo(-112, -168, 112, -168, 99, -40); ctx.bezierCurveTo(78, -88, 52, -100, 34, -100); ctx.bezierCurveTo(6, -82, -60, -90, -99, -40); ctx.closePath(); ctx.fillStyle = HAIR; ctx.fill(); ctx.stroke(); // włosy
}
function stethoscope(ctx) { // rysowany na fartuchu, po twarzy
  const tube = () => { ctx.beginPath(); ctx.moveTo(-50, 60); ctx.bezierCurveTo(-56, 108, -44, 128, -30, 128); ctx.bezierCurveTo(-16, 128, -10, 112, -12, 96);
    ctx.moveTo(50, 60); ctx.bezierCurveTo(60, 90, 50, 112, 48, 120); };
  ctx.lineCap = 'round'; ctx.strokeStyle = P.ink; ctx.lineWidth = 14; tube(); ctx.stroke(); ctx.strokeStyle = '#6F93B8'; ctx.lineWidth = 6; tube(); ctx.stroke();
  ctx.lineWidth = 6; ctx.strokeStyle = P.ink; ctx.fillStyle = '#C9D2D8'; ctx.beginPath(); ctx.arc(48, 132, 18, 0, 7); ctx.fill(); ctx.stroke();
  ctx.beginPath(); ctx.arc(48, 132, 6, 0, 7); ctx.fillStyle = P.ink; ctx.fill(); ctx.beginPath(); ctx.arc(-12, 93, 7, 0, 7); ctx.fill();
}
function mascot(ctx, t, sc, lt, mouthEnv) {
  const prev = scenes[scenes.indexOf(sc) - 1], m = prev ? mix(mood(prev.mood), mood(sc.mood), eOut(lt / 0.45)) : mood(sc.mood);
  const at = x => x.video ? MASV : MAS, from = at(prev || sc), to = at(sc), mv = eOut(lt / 0.5);
  const px = lerp(from.x, to.x, mv), py = lerp(from.y, to.y, mv); // płynne przejście między pozycją na planszy i w rogu filmu
  const s = lerp(from.skala, to.skala, mv), bob = Math.sin(t * 2.4) * 7, hop = lt < 0.7 ? -Math.sin(clamp(lt / 0.7) * Math.PI) * 46 : 0;
  const lean = Math.sin(t * 1.4) * 0.04, sq = lt < 0.7 ? 1 + Math.sin(clamp(lt / 0.7) * Math.PI * 2) * -0.035 : 1;
  // cień na „podłodze” (nie podskakuje razem z maskotką)
  ctx.save(); ctx.translate(px, py + 190 * s); ctx.fillStyle = 'rgba(18,18,18,0.14)'; const sh = 1 - (-hop) / 160; ctx.beginPath(); ctx.ellipse(0, 0, 120 * s * sh, 22 * s * sh, 0, 0, 7); ctx.fill(); ctx.restore();
  ctx.save(); ctx.translate(px, py + bob + hop); ctx.scale(s, s * sq); ctx.rotate(lean);
  ctx.lineJoin = 'round';
  // ręce (za ciałem)
  const waveY = m.wave * Math.sin(t * 9) * 22, waveX = m.wave * Math.cos(t * 9) * 8;
  const doc = MAS.postac === 'doktor', skin = doc ? SKIN : P.tooth, sx = doc ? 66 : 96, sy = doc ? 88 : -2; // ramiona
  arm(ctx, -sx, sy, m.L[0], m.L[1], -20); hand(ctx, m.L[0], m.L[1], 0, skin);
  // ciało
  if (doc) doctorBody(ctx);
  else {
    ctx.lineWidth = 8; ctx.strokeStyle = P.ink; ctx.fillStyle = P.tooth; toothPath(ctx); ctx.fill(); ctx.stroke();
    toothPath(ctx); hatch(ctx, -112, -140, -58, 160, 12);
  }
  // twarz
  const gaze = px < W / 2 ? 4 : -4, blink = (t % 3.7) < 0.13 ? 0.1 : 1;
  for (const ex of [-36, 36]) {
    ctx.fillStyle = P.ink; ctx.beginPath(); ctx.ellipse(ex + gaze, -38, 12, 19 * blink, 0, 0, 7); ctx.fill();
    if (blink > 0.5) { ctx.fillStyle = '#fff'; ctx.beginPath(); ctx.arc(ex + gaze + 4, -45, 4.5, 0, 7); ctx.fill(); }
  }
  ctx.strokeStyle = P.ink; ctx.lineWidth = 7;
  for (const sd of [-1, 1]) { const bx = sd * 36 + gaze, by = -78 - m.browY * 14, tl = m.tilt * 11; ctx.beginPath(); ctx.moveTo(bx - 17, by + (sd < 0 ? tl : -tl)); ctx.lineTo(bx + 17, by + (sd < 0 ? -tl : tl)); ctx.stroke(); }
  ctx.fillStyle = P.blush; ctx.globalAlpha = 0.7; for (const cx of [-66, 66]) { ctx.beginPath(); ctx.ellipse(cx, -2, 15, 10, 0, 0, 7); ctx.fill(); } ctx.globalAlpha = 1;
  // usta: otwarcie z nagrania (lip-sync) ma pierwszeństwo nad nastrojem
  const open = clamp(Math.max(m.open, mouthEnv * 0.95)), k = m.curve, my = 18, hw = 26 + open * 4;
  const cornerY = my - k * 11, upC = my + k * 16 - open * 6, lowC = upC + 6 + open * 62;
  ctx.lineWidth = 7; ctx.beginPath(); ctx.moveTo(-hw, cornerY); ctx.quadraticCurveTo(0, upC, hw, cornerY);
  if (open > 0.06) { ctx.quadraticCurveTo(0, lowC, -hw, cornerY); ctx.closePath(); ctx.fillStyle = '#5b1d17'; ctx.fill(); ctx.stroke();
    ctx.save(); ctx.beginPath(); ctx.moveTo(-hw, cornerY); ctx.quadraticCurveTo(0, upC, hw, cornerY); ctx.quadraticCurveTo(0, lowC, -hw, cornerY); ctx.closePath(); ctx.clip();
    ctx.fillStyle = P.blush; ctx.beginPath(); ctx.ellipse(0, cornerY + 26 + open * 16, 18, 11 + open * 6, 0, 0, 7); ctx.fill(); ctx.restore(); }
  else ctx.stroke();
  if (doc) stethoscope(ctx);
  if (MAS.czapka === 'mikolaj') santaHat(ctx, t);
  // prawa ręka przed ciałem (macha / kciuk)
  const rx = m.R[0] + waveX, ry = m.R[1] + waveY; arm(ctx, sx, sy, rx, ry, 20); hand(ctx, rx, ry, m.thumb, skin);
  ctx.restore();
}
function santaHat(ctx, t) {
  const flap = Math.sin(t * 2.4) * 8;
  ctx.lineWidth = 8; ctx.strokeStyle = P.ink; ctx.lineJoin = 'round'; ctx.fillStyle = P.red;
  ctx.beginPath(); ctx.moveTo(-86, -106); ctx.quadraticCurveTo(-30, -205, 60, -190); ctx.quadraticCurveTo(130, -176, 138, -108 + flap); ctx.quadraticCurveTo(96, -138, 84, -102); ctx.closePath(); ctx.fill(); ctx.stroke();
  ctx.fillStyle = P.tooth; rr(ctx, -100, -122, 198, 36, 18); ctx.fill(); ctx.stroke();
  ctx.beginPath(); ctx.arc(140, -98 + flap, 22, 0, 7); ctx.fill(); ctx.stroke();
}
function envAt(sc, t) { // głośność nagrania w danej chwili (0..1) -> otwarcie ust
  if (!sc.env) return 0; const x = (t - sc.start - sc.vAt) * FPS; if (x < 0 || x >= sc.env.length - 1) return 0;
  const i = Math.floor(x); return lerp(sc.env[i], sc.env[i + 1], x - i);
}

// ---------- klatka ----------
const canvas = createCanvas(W, H); const ctx = canvas.getContext('2d');
function frame(t) {
  let i = scenes.findIndex(s => t >= s.start && t < s.end); if (i < 0) i = scenes.length - 1;
  const sc = scenes[i], lt = t - sc.start;
  ctx.save(); ctx.clearRect(0, 0, W, H); ctx.drawImage(BG, 0, 0);
  if (sc.video) drawVideo(ctx, sc, lt);
  if (sc.anim) drawAnim(ctx, sc, t);
  drawScene(ctx, sc, lt);
  if (sc.video) drawCorner(ctx, sc, lt);
  mascot(ctx, t, sc, lt, envAt(sc, t));
  ctx.restore();
  ctx.imageSmoothingEnabled = false; ctx.drawImage(NOISE[Math.floor(t * 12) % 4], 0, 0, W, H); ctx.imageSmoothingEnabled = true;
  if (t > DUR - 0.3) { ctx.fillStyle = `rgba(235,228,214,${(t - (DUR - 0.3)) / 0.3})`; ctx.fillRect(0, 0, W, H); }
}

// ---------- lektor ----------
function loadVoices() {
  let n = 0;
  scenes.forEach((s, i) => {
    const f = voiceFile(SCEN, SCEN.plansze[i]); if (!f || !fs.existsSync(f)) return;
    const r = spawnSync(ffmpeg, ['-v', 'error', '-i', f, '-f', 'f32le', '-ac', '1', '-ar', `${SR}`, '-'], { maxBuffer: 1 << 28 });
    if (r.status !== 0) throw new Error('Nie można odczytać nagrania ' + f + ': ' + r.stderr);
    s.voice = new Float32Array(r.stdout.buffer.slice(r.stdout.byteOffset, r.stdout.byteOffset + r.stdout.length)); n++;
    // obwiednia głośności co klatkę (do ruchu ust)
    const w = Math.floor(SR / FPS), cnt = Math.ceil(s.voice.length / w), e = new Float32Array(cnt);
    for (let k = 0; k < cnt; k++) { let a = 0, c = 0; for (let j = k * w; j < Math.min(s.voice.length, (k + 1) * w); j++) { a += s.voice[j] * s.voice[j]; c++; } e[k] = Math.sqrt(a / Math.max(1, c)); }
    const ref = [...e].sort((a, b) => a - b)[Math.floor(cnt * 0.9)] || 1e-6;
    for (let k = 0; k < cnt; k++) e[k] = clamp(e[k] / ref * 0.9);
    for (let k = 1; k < cnt; k++) e[k] = 0.55 * e[k] + 0.45 * e[k - 1];
    s.env = e;
  });
  const need = SCEN.plansze.filter(p => p.lektor).length;
  console.log(`lektor: ${n}/${need} nagrań` + (n < need ? ' (brakujące: uruchom node __tools/rolka_maskotka/lektor.js <rolka>)' : ''));
}
function mixVoice(L, R) { // muzyka i efekty cichną pod głosem
  const gain = new Float32Array(L.length).fill(1), ramp = SR * 0.3, low = 0.3;
  for (const s of scenes) if (s.voice) { const a = Math.floor((s.start + s.vAt) * SR), b = a + s.voice.length;
    for (let i = Math.max(0, a - ramp | 0); i < Math.min(L.length, b + ramp); i++) { const d = i < a ? (a - i) / ramp : i > b ? (i - b) / ramp : 0; gain[i] = Math.min(gain[i], low + (1 - low) * d); } }
  for (let i = 0; i < L.length; i++) { L[i] *= gain[i]; R[i] *= gain[i]; }
  for (const s of scenes) if (s.voice) { const a = Math.floor((s.start + s.vAt) * SR); for (let k = 0; k < s.voice.length && a + k < L.length; k++) { L[a + k] += s.voice[k]; R[a + k] += s.voice[k]; } }
}

// ---------- audio ----------
function makeAudio() {
  const n = Math.round(SR * DUR); const L = new Float32Array(n), R = new Float32Array(n);
  const chords = [[261.63, 329.63, 392], [220, 261.63, 329.63], [174.61, 220, 261.63], [196, 246.94, 293.66]]; // C Am F G: pogodniej niż w rolkach lekarskich
  const beat = 60 / 108;
  for (let i = 0; i < n; i++) {
    const t = i / SR; const bar = Math.floor(t / (beat * 4)) % 4; const ch = chords[bar]; const ph = (t % (beat * 4)) / (beat * 4);
    let v = 0; for (const f of ch) v += Math.sin(2 * Math.PI * f * t) * 0.5 + Math.sin(2 * Math.PI * f * 2 * t) * 0.12;
    v *= 0.06 * Math.min(1, Math.sin(Math.PI * ph) * 2.2);
    v += Math.sin(2 * Math.PI * ch[0] / 2 * t) * 0.07 * Math.min(1, Math.sin(Math.PI * ph) * 3);
    const bt = t % beat; v += Math.sin(2 * Math.PI * (60 + 90 * Math.exp(-bt * 30)) * bt) * Math.exp(-bt * 14) * 0.10;
    const ot = (t + beat / 2) % beat; v += (Math.random() * 2 - 1) * Math.exp(-ot * 60) * 0.02;
    L[i] += v; R[i] += v;
  }
  const add = (st, dur, fn, vol) => { for (let k = 0; k < dur * SR; k++) { const idx = Math.floor(st * SR) + k; if (idx < 0) continue; if (idx >= n) break; const x = fn(k / SR, k / (dur * SR)) * vol; L[idx] += x; R[idx] += x; } };
  for (const s of scenes) if (!s.last) { let lp = 0; add(s.start + s.dur, TR, (t, p) => { const w = Math.random() * 2 - 1; lp += (w - lp) * (0.05 + 0.4 * Math.sin(Math.PI * p)); return lp * Math.sin(Math.PI * p); }, 0.5); } // „wjazd” przy odjeździe planszy
  for (const sc of scenes) for (const p of sc.pops) add(sc.start + p, 0.18, (t, pp) => Math.sin(2 * Math.PI * (500 + 700 * pp) * t) * Math.exp(-t * 22), 0.18);
  for (const sc of scenes) for (const p of sc.ticks) add(sc.start + p, 0.05, (t) => (Math.random() * 2 - 1) * Math.exp(-t * 120), 0.12);
  for (const sc of scenes) for (const p of sc.thumps) add(sc.start + p, 0.22, (t) => (Math.sin(2 * Math.PI * (110 - 50 * t * 4) * t) + (Math.random() * 2 - 1) * 0.25) * Math.exp(-t * 18), 0.45); // stempel
  for (const s of scenes) if (s.anim) for (let p = 0.1; p < s.dur; p += 60 / 108) // dzwonki sań w takt muzyki
    add(s.start + p, 0.14, t => (Math.sin(2 * Math.PI * 2637 * t) + Math.sin(2 * Math.PI * 3520 * t) * 0.6 + (Math.random() - 0.5)) * Math.exp(-t * 34), 0.035);
  mixVideo(L, R); // przed lektorem, więc dźwięk filmu też cichnie pod głosem
  mixVoice(L, R);
  const fi = SR * 1.0, fo = SR * 1.5; for (let i = 0; i < n; i++) { const g = Math.min(1, i / fi) * Math.min(1, (n - i) / fo); L[i] *= g; R[i] *= g; }
  const buf = Buffer.alloc(n * 8); for (let i = 0; i < n; i++) { buf.writeFloatLE(Math.max(-1, Math.min(1, L[i])), i * 8); buf.writeFloatLE(Math.max(-1, Math.min(1, R[i])), i * 8 + 4); }
  return buf;
}

// ---------- CLI ----------
function arg(name) { const i = process.argv.indexOf('--' + name); return i < 0 ? null : (process.argv[i + 1] && !process.argv[i + 1].startsWith('--') ? process.argv[i + 1] : true); }

(async () => {
  LOGO = await loadImage(path.join(__dirname, 'assets', 'logo.svg'));
  if (!arg('bez-lektora')) loadVoices();
  loadVideos();
  layout();
  for (const s of scenes) if (s.video) {
    console.log(`plansza ${s.nr}: wideo ${s.video.len.toFixed(1)} s, plansza ${s.dur.toFixed(1)} s, dźwięk ${!s.video.hasAudio ? 'brak w pliku' : s.video.volume > 0 ? 'volume ' + s.video.volume : 'wyciszony'}`);
    if (s.dur > s.video.len + 0.1) console.log(`UWAGA: plansza ${s.nr} jest dłuższa niż film, na końcu zostanie zatrzymana ostatnia klatka`);
  }
  const limit = MAS_TOP; // treść nie powinna zjeżdżać na wysokość maskotki
  console.log('dolna krawędź plansz (px):', scenes.map(s => Math.round(s.endY)).join(' / '), `| maskotka od ${Math.round(MAS_TOP)} px`);
  for (const s of scenes) if (s.video && s.endY > CORNER_TOP) console.log(`UWAGA: plansza ${s.nr} sięga ${Math.round(s.endY)} px i może nachodzić na róg z maskotką (od ${CORNER_TOP} px)`);
  for (const s of scenes) if (!s.video && limit && s.endY > limit) console.log(`UWAGA: plansza ${s.nr} sięga ${Math.round(s.endY)} px i może nachodzić na maskotkę (od ${limit} px)`);
  console.log('plansze (start s):', scenes.map(s => s.start.toFixed(1)).join(' / '), '| razem', DUR, 's');
  const PREV = path.join(DIR, 'preview'); fs.mkdirSync(PREV, { recursive: true });
  const still = arg('still');
  if (still) { const t = parseFloat(still); await prepareFrame(t); frame(t); const f = path.join(PREV, `klatka_${t}.png`); fs.writeFileSync(f, canvas.toBuffer('image/png')); console.log('done', f); return; }
  let from = 0, to = DUR, out = OUT;
  const sc = arg('scene');
  if (sc) { const s = scenes[parseInt(sc) - 1]; if (!s) throw new Error('Brak planszy ' + sc); from = s.start; to = s.end; out = path.join(PREV, `plansza_${sc}.mp4`); }
  else if (arg('from') || arg('to')) { from = parseFloat(arg('from') || 0); to = Math.min(DUR, parseFloat(arg('to') || DUR)); out = path.join(PREV, `fragment_${from}-${to}.mp4`); }
  const draft = !!arg('draft'); if (draft) out = out.replace(/\.mp4$/, '_draft.mp4');
  const full = makeAudio(); const audioPath = path.join(DIR, 'audio.f32');
  fs.writeFileSync(audioPath, full.subarray(Math.floor(from * SR) * 8, Math.floor(to * SR) * 8));
  const vf = draft ? ['-vf', 'scale=540:960'] : [];
  const ff = spawn(ffmpeg, ['-y', '-f', 'rawvideo', '-pix_fmt', 'rgba', '-s', `${W}x${H}`, '-r', `${FPS}`, '-i', '-',
    '-f', 'f32le', '-ar', `${SR}`, '-ac', '2', '-i', audioPath, ...vf,
    '-c:v', 'libx264', '-pix_fmt', 'yuv420p', '-preset', draft ? 'ultrafast' : 'medium', '-crf', draft ? '28' : '23', ...(draft ? [] : ['-maxrate', '4M', '-bufsize', '8M']),
    '-c:a', 'aac', '-b:a', '160k', '-shortest', '-movflags', '+faststart', out], { stdio: ['pipe', 'inherit', 'inherit'] });
  const f0 = Math.round(from * FPS), f1 = Math.round(to * FPS);
  for (let f = f0; f < f1; f++) { await prepareFrame(f / FPS); frame(f / FPS); const data = canvas.data(); if (!ff.stdin.write(Buffer.from(data.buffer, data.byteOffset, data.byteLength))) await new Promise(r => ff.stdin.once('drain', r)); }
  ff.stdin.end(); await new Promise(r => ff.on('close', r)); fs.unlinkSync(audioPath); console.log('done', out);
})();
