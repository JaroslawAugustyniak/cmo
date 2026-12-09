// Nagrania lektora (ElevenLabs) dla rolki z maskotką (Pan Ząbek).
// Użycie (z katalogu projektu): node __tools/rolka_maskotka/lektor.js mity-i-fakty [opcje]
//   node lektor.js mity-i-fakty --sprawdz    -> co byłoby wygenerowane (nic nie wysyła)
//   node lektor.js mity-i-fakty --plansza 3  -> tylko jedna plansza (np. próbka głosu)
//   node lektor.js mity-i-fakty              -> wszystkie brakujące
// Klucz: zmienna ELEVENLABS_API_KEY albo plik ~/.config/elevenlabs/key. Do ElevenLabs trafia tylko tekst lektora.
const fs = require('fs'), path = require('path'), os = require('os'), crypto = require('crypto');
// folder rolki: __docs/stomatologia/<rolka>/rolka
function katalog() {
  const l = process.argv[2];
  if (!l || l.startsWith('--')) { console.error('Podaj folder rolki z __docs/stomatologia, np. mity-i-fakty'); process.exit(1); }
  let n = path.resolve(l); if (path.basename(n) === 'rolka') n = path.dirname(n);
  const k = path.resolve(__dirname, '..', '..', '__docs', 'stomatologia', path.basename(n), 'rolka');
  if (!fs.existsSync(path.join(k, 'scenariusz_rolka.json'))) { console.error('Brak scenariusza w ' + k); process.exit(1); }
  return k;
}
const cache = () => path.join(katalog(), 'voice');

function settings(scen) { const l = scen.audio.lektor; return { voice: l.voice_id, model: l.plan.model, voice_settings: l.ustawienia_glosu }; }
// Kolejność wyboru pliku z głosem:
//  1. pole "voice_plik" w planszy (ścieżka względem folderu rolka/ albo bezwzględna) - jeśli plik istnieje
//  2. nagranie ręczne voice/plansza_N.mp3
//  3. nagranie automatyczne voice/plansza_N_<skrót>.mp3 (skrót zależy od tekstu i głosu, więc zmiana tekstu = nowe nagranie)
function voiceFile(scen, plansza) {
  if (plansza.voice_plik) { const f = path.resolve(katalog(), plansza.voice_plik); if (fs.existsSync(f)) return f; }
  const reczny = path.join(cache(), `plansza_${plansza.nr}.mp3`);
  if (fs.existsSync(reczny)) return reczny;
  const s = settings(scen); if (!plansza.lektor || !s.voice) return null;
  const h = crypto.createHash('sha1').update(JSON.stringify([s, plansza.lektor])).digest('hex').slice(0, 12);
  return path.join(cache(), `plansza_${plansza.nr}_${h}.mp3`);
}
module.exports = { voiceFile, katalog };

function apiKey() {
  if (process.env.ELEVENLABS_API_KEY) return process.env.ELEVENLABS_API_KEY.trim();
  const f = path.join(os.homedir(), '.config', 'elevenlabs', 'key');
  if (fs.existsSync(f)) return fs.readFileSync(f, 'utf8').trim();
  throw new Error('Brak klucza: ustaw ELEVENLABS_API_KEY albo zapisz go w ' + f);
}

async function main() {
  const scen = JSON.parse(fs.readFileSync(path.join(katalog(), 'scenariusz_rolka.json'), 'utf8'));
  const i = process.argv.indexOf('--plansza'), only = i < 0 ? null : Number(process.argv[i + 1]);
  const dry = process.argv.includes('--sprawdz');
  const list = scen.plansze.filter(p => p.lektor && (only === null || p.nr === only));
  if (!list.length) throw new Error('Brak plansz z tekstem lektora do nagrania.');
  const todo = list.filter(p => !fs.existsSync(voiceFile(scen, p)));
  for (const p of list) console.log(`plansza ${p.nr}: ${p.lektor.length} znaków, ${todo.includes(p) ? 'do nagrania' : 'już nagrana (' + path.basename(voiceFile(scen, p)) + ')'}`);
  console.log('razem do wygenerowania:', todo.reduce((a, p) => a + p.lektor.length, 0), 'znaków');
  if (dry || !todo.length) return;
  const key = apiKey(), s = settings(scen);
  fs.mkdirSync(cache(), { recursive: true });
  for (const p of todo) {
    const r = await fetch(`https://api.elevenlabs.io/v1/text-to-speech/${encodeURIComponent(s.voice)}?output_format=mp3_44100_128`, {
      method: 'POST', headers: { 'xi-api-key': key, 'Content-Type': 'application/json' },
      body: JSON.stringify({ text: p.lektor, model_id: s.model, voice_settings: s.voice_settings }),
    });
    if (!r.ok) throw new Error(`ElevenLabs ${r.status}: ${(await r.text()).slice(0, 500)}`);
    const f = voiceFile(scen, p); fs.writeFileSync(f, Buffer.from(await r.arrayBuffer())); console.log('zapisano', path.relative(process.cwd(), f));
  }
}
if (require.main === module) main().catch(e => { console.error(e.message); process.exit(1); });
