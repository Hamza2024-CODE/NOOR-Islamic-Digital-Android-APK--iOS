<?php
use Noor\I18n;
use Noor\Repository;

$lang = I18n::lang();
$dir = I18n::dir();
$azkar = Repository::getAzkarItems();

$verses = [
    ['text_ar' => 'إِنَّ الصَّلَاةَ كَانَتْ عَلَى الْمُؤْمِنِينَ كِتَابًا مَّوْقُوتًا', 'reference_ar' => 'سورة النساء — آية 103', 'reference_fr' => 'Sourate An-Nisa : 103', 'reference_en' => 'Surah An-Nisa: 103'],
    ['text_ar' => 'أَلَا بِذِكْرِ اللَّهِ تَطْمَئِنُّ الْقُلُوبُ', 'reference_ar' => 'سورة الرعد — آية 28', 'reference_fr' => 'Sourate Ar-Ra\'d : 28', 'reference_en' => 'Surah Ar-Ra\'d: 28'],
    ['text_ar' => 'فَاذْكُرُونِي أَذْكُرْكُمْ وَاشْكُرُوا لِي وَلَا تَكْفُرُونِ', 'reference_ar' => 'سورة البقرة — آية 152', 'reference_fr' => 'Sourate Al-Baqara : 152', 'reference_en' => 'Surah Al-Baqarah: 152'],
    ['text_ar' => 'حَافِظُوا عَلَى الصَّلَوَاتِ وَالصَّلَاةِ الْوُسْطَىٰ وَقُومُوا لِلَّهِ قَانِتِينَ', 'reference_ar' => 'سورة البقرة — آية 238', 'reference_fr' => 'Sourate Al-Baqara : 238', 'reference_en' => 'Surah Al-Baqarah: 238'],
    ['text_ar' => 'وَسَارِعُوا إِلَىٰ مَغْفِرَةٍ مِّن رَّبِّكُمْ وَجَنَّةٍ عَرْضُهَا السَّمَاوَاتُ وَالْأَرْضُ أُعِدَّتْ لِلْمُتَّقِينَ', 'reference_ar' => 'سورة آل عمران — آية 133', 'reference_fr' => 'Sourate Al-Imran : 133', 'reference_en' => 'Surah Ali-Imran: 133'],
];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>" dir="<?= htmlspecialchars($dir) ?>" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NOOR — <?= $lang === 'ar' ? 'شاشة التلفاز والمسجد' : 'TV & Mosque Display' ?></title>
  <link rel="icon" type="image/png" sizes="192x192" href="./assets/icons/icon-192.png">
  <link href="https://fonts.googleapis.com/css2?family=Amiri+Quran&family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="./assets/css/noor.css">
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="./assets/js/prayer-calc.js"></script>
</head>
<body class="w-screen min-h-screen lg:h-screen lg:overflow-hidden noor-starry-hero text-white flex flex-col justify-between p-4 sm:p-6 lg:p-8 !pb-6 overflow-x-hidden select-none">
  <!-- Top Bar: Brand + Dual Calendar + Controls -->
  <header class="relative z-10 flex flex-wrap items-center justify-between gap-4">
    <div class="flex items-center gap-3.5">
      <img src="./assets/icons/noor-logo.png" alt="NOOR" class="w-12 h-12 sm:w-14 sm:h-14 object-contain">
      <div>
        <div class="text-xl sm:text-2xl font-extrabold text-amber-300"><?= htmlspecialchars(I18n::t('app_full_name')) ?></div>
        <div id="tv-city" class="text-xs sm:text-sm text-emerald-200 font-semibold">Makkah</div>
      </div>
    </div>

    <div class="text-center px-4 py-2 rounded-2xl bg-white/10 border border-amber-400/25">
      <div id="tv-dual-date" class="text-sm sm:text-lg lg:text-2xl font-extrabold text-amber-200"></div>
    </div>

    <div class="flex items-center gap-2">
      <button type="button" onclick="NoorTV.armAudio()" id="tv-audio-btn" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold flex items-center gap-1.5 transition">
        <i data-lucide="volume-2" class="w-4 h-4"></i>
        <span id="tv-audio-lbl"><?= $lang === 'ar' ? 'تفعيل الأذان' : 'Enable Adhan' ?></span>
      </button>
      <button type="button" onclick="NoorTV.toggleFullscreen()" id="tv-fs-btn" class="px-3.5 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-emerald-950 text-xs font-extrabold flex items-center gap-1.5 transition">
        <i data-lucide="maximize" class="w-4 h-4"></i>
        <span id="tv-fs-label"><?= $lang === 'ar' ? 'ملء الشاشة' : 'Fullscreen' ?></span>
      </button>
      <a href="?page=home" class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold flex items-center gap-1.5 transition">
        <i data-lucide="minimize-2" class="w-4 h-4"></i>
        <span><?= $lang === 'ar' ? 'خروج' : 'Exit' ?></span>
      </a>
    </div>
  </header>

  <!-- Center: Full-Scale Digital Clock + Next Prayer / Iqamah Panel -->
  <section class="relative z-10 my-auto py-4 grid lg:grid-cols-12 gap-6 items-center">
    <div class="lg:col-span-7 text-center lg:text-start">
      <div id="tv-clock" class="text-6xl sm:text-8xl xl:text-[8.5rem] font-black font-mono tracking-tight text-white drop-shadow-lg leading-none">
        <?= date('H:i:s') ?>
      </div>
      <div class="mt-3 text-lg sm:text-xl text-emerald-200 font-semibold"><?= htmlspecialchars(I18n::t('tagline')) ?></div>
    </div>

    <div class="lg:col-span-5 bg-white/10 backdrop-blur-md rounded-3xl p-5 sm:p-7 border border-amber-400/40 text-center space-y-2 shadow-2xl">
      <div id="tv-next-label" class="text-xs sm:text-sm text-amber-200 font-bold uppercase tracking-wider"><?= htmlspecialchars(I18n::t('next_prayer')) ?></div>
      <div id="tv-next-name" class="text-3xl sm:text-4xl font-extrabold text-amber-300">--</div>
      <div id="tv-next-time" class="text-lg sm:text-xl text-emerald-100 font-mono">--:--</div>
      <div id="tv-countdown" class="text-4xl sm:text-5xl xl:text-6xl font-mono font-extrabold pt-1 text-white">--:--:--</div>
      <div id="tv-iqamah-badge" class="hidden inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-400 text-emerald-950 text-xs sm:text-sm font-extrabold"></div>
    </div>
  </section>

  <!-- 5 Prayers + Sunrise Full-Width Strip -->
  <section class="relative z-10 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 md:gap-4 text-center">
    <?php foreach (['Fajr' => 'fajr', 'Sunrise' => 'sunrise', 'Dhuhr' => 'dhuhr', 'Asr' => 'asr', 'Maghrib' => 'maghrib', 'Isha' => 'isha'] as $pKey => $tKey): ?>
      <div id="tv-card-<?= $pKey ?>" class="rounded-2xl bg-white/10 border border-white/15 p-3 sm:p-4 transition-all">
        <div class="text-xs sm:text-sm lg:text-base font-bold text-emerald-100"><?= htmlspecialchars(I18n::t($tKey)) ?></div>
        <div id="tv-p-<?= $pKey ?>" class="text-2xl sm:text-3xl lg:text-4xl font-extrabold font-mono text-amber-300 mt-1">--:--</div>
      </div>
    <?php endforeach; ?>
  </section>

  <!-- Bottom Rotating Quran Verses & Azkar Ticker -->
  <footer class="relative z-10 mt-4 px-5 py-4 rounded-3xl bg-black/30 border border-amber-500/35 text-center">
    <p id="tv-ticker-ar" class="font-quran text-xl sm:text-2xl lg:text-3xl text-amber-50 leading-relaxed" dir="rtl"></p>
    <p id="tv-ticker-ref" class="text-xs sm:text-sm text-amber-300 font-bold mt-1"></p>
  </footer>

  <script>
  window.NoorTV = (function () {
    const lang = <?= json_encode($lang) ?>;
    const i18n = <?= json_encode(I18n::all(), JSON_UNESCAPED_UNICODE) ?>;
    const azkarItems = <?= json_encode($azkar, JSON_UNESCAPED_UNICODE) ?>;
    const verseItems = <?= json_encode($verses, JSON_UNESCAPED_UNICODE) ?>;
    const tickerItems = [];
    const maxLen = Math.max(verseItems.length, azkarItems.length);
    for (let i = 0; i < maxLen; i++) {
      if (verseItems[i]) tickerItems.push(verseItems[i]);
      if (azkarItems[i]) tickerItems.push(azkarItems[i]);
    }

    const savedLoc = (() => {
      try { return JSON.parse(localStorage.getItem('noor_location') || 'null'); } catch { return null; }
    })();
    const loc = savedLoc && savedLoc.lat ? savedLoc : { city: 'Makkah', lat: 21.4225, lng: 39.8262, method: 4 };
    const iqamahMinutes = { Fajr: 20, Dhuhr: 15, Asr: 15, Maghrib: 5, Isha: 15 };
    let prayers = window.NoorPrayer
      ? window.NoorPrayer.calculate(Number(loc.lat), Number(loc.lng), Number(loc.method) || 4)
      : { Fajr: '05:00', Sunrise: '06:20', Dhuhr: '12:30', Asr: '15:45', Maghrib: '18:10', Isha: '19:30' };
    let idx = 0;

    function paintPrayers() {
      const cityEl = document.getElementById('tv-city');
      if (cityEl) cityEl.textContent = loc.city || 'NOOR';
      ['Fajr', 'Sunrise', 'Dhuhr', 'Asr', 'Maghrib', 'Isha'].forEach((k) => {
        const el = document.getElementById('tv-p-' + k);
        if (el) el.textContent = prayers[k] || '--:--';
      });
    }

    async function syncLivePrayers() {
      try {
        const res = await fetch(`./api/index.php?route=prayer/times&lat=${loc.lat}&lng=${loc.lng}&method=${loc.method || 4}`);
        const json = await res.json();
        const t = json?.data?.timings;
        if (json?.ok && t) {
          prayers = {
            Fajr: t.Fajr.slice(0, 5),
            Sunrise: t.Sunrise.slice(0, 5),
            Dhuhr: t.Dhuhr.slice(0, 5),
            Asr: t.Asr.slice(0, 5),
            Maghrib: t.Maghrib.slice(0, 5),
            Isha: t.Isha.slice(0, 5)
          };
          paintPrayers();
        }
      } catch (_) {}
    }

    function updateDates() {
      const now = new Date();
      const l = lang === 'fr' ? 'fr-FR' : (lang === 'en' ? 'en-US' : 'ar-SA');
      try {
        const h = new Intl.DateTimeFormat(`${l}-u-ca-islamic-umalqura`, { day: 'numeric', month: 'long', year: 'numeric' }).format(now);
        const g = new Intl.DateTimeFormat(l, { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }).format(now);
        document.getElementById('tv-dual-date').textContent = `${h}  •  ${g}`;
      } catch (_) {}
    }

    function tick() {
      const now = new Date();
      document.getElementById('tv-clock').textContent =
        String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0') + ':' + String(now.getSeconds()).padStart(2, '0');

      const order = ['Fajr', 'Dhuhr', 'Asr', 'Maghrib', 'Isha'];
      let nextName = 'Fajr', nextDate = null;
      let activeIqamahName = null, iqamahTarget = null;

      for (const n of order) {
        const [hh, mm] = (prayers[n] || '00:00').split(':').map(Number);
        const adhanDate = new Date(now);
        adhanDate.setHours(hh, mm, 0, 0);
        const iqMin = iqamahMinutes[n] || 10;
        const iqDate = new Date(adhanDate.getTime() + iqMin * 60000);
        const nowSec = now.getHours() * 3600 + now.getMinutes() * 60 + now.getSeconds();
        const adhanSec = hh * 3600 + mm * 60;
        if (nowSec >= adhanSec && nowSec < adhanSec + 120) {
          const tKey = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
          const fKey = `noor_tv_adhan_${tKey}_${n}`;
          if (!localStorage.getItem(fKey)) {
            localStorage.setItem(fKey, '1');
            playTvAdhan(n);
          }
        }
        if (now >= adhanDate && now < iqDate) {
          activeIqamahName = n;
          iqamahTarget = iqDate;
          break;
        }
        if (adhanDate > now && !nextDate) {
          nextName = n;
          nextDate = adhanDate;
        }
      }

      const labelEl = document.getElementById('tv-next-label');
      const nameEl = document.getElementById('tv-next-name');
      const timeEl = document.getElementById('tv-next-time');
      const cdEl = document.getElementById('tv-countdown');
      const iqBadge = document.getElementById('tv-iqamah-badge');

      order.forEach((n) => {
        const card = document.getElementById('tv-card-' + n);
        if (!card) return;
        const highlight = (activeIqamahName || nextName) === n;
        card.classList.toggle('ring-2', highlight);
        card.classList.toggle('ring-amber-400', highlight);
        card.classList.toggle('bg-amber-400/20', highlight);
      });

      if (activeIqamahName && iqamahTarget) {
        const diff = Math.max(0, Math.floor((iqamahTarget - now) / 1000));
        if (labelEl) labelEl.textContent = lang === 'ar' ? 'العد التنازلي للإقامة' : 'Iqamah Countdown';
        if (nameEl) nameEl.textContent = i18n[activeIqamahName.toLowerCase()] || activeIqamahName;
        if (timeEl) timeEl.textContent = prayers[activeIqamahName];
        if (cdEl) cdEl.textContent = String(Math.floor(diff / 60)).padStart(2, '0') + ':' + String(diff % 60).padStart(2, '0');
        if (iqBadge) {
          iqBadge.classList.remove('hidden');
          iqBadge.textContent = lang === 'ar' ? 'أقيمت / يُستعد للصلاة' : 'Prepare for Prayer';
        }
      } else {
        if (!nextDate) {
          const [hh, mm] = (prayers.Fajr || '05:00').split(':').map(Number);
          nextDate = new Date(now);
          nextDate.setDate(nextDate.getDate() + 1);
          nextDate.setHours(hh, mm, 0, 0);
        }
        const diff = Math.max(0, Math.floor((nextDate - now) / 1000));
        if (labelEl) labelEl.textContent = i18n.next_prayer || (lang === 'ar' ? 'الصلاة القادمة' : 'Next Prayer');
        if (nameEl) nameEl.textContent = i18n[nextName.toLowerCase()] || nextName;
        if (timeEl) timeEl.textContent = prayers[nextName] || '--:--';
        if (cdEl) {
          cdEl.textContent = String(Math.floor(diff / 3600)).padStart(2, '0') + ':'
            + String(Math.floor((diff % 3600) / 60)).padStart(2, '0') + ':'
            + String(diff % 60).padStart(2, '0');
        }
        if (iqBadge) iqBadge.classList.add('hidden');
      }
    }

    function rotateTicker() {
      if (!tickerItems.length) return;
      const it = tickerItems[idx % tickerItems.length];
      document.getElementById('tv-ticker-ar').textContent = it.text_ar || '';
      document.getElementById('tv-ticker-ref').textContent = it['reference_' + lang] || it.reference_ar || '';
      idx++;
    }

    const tvAudio = new Audio();
    async function armAudio() {
      try {
        tvAudio.muted = true;
        tvAudio.src = 'data:audio/wav;base64,UklGRigAAABXQVZFZm10IBIAAAABAAEARKwAAIhYAQACABAAAABkYXRhAgAAAAEA';
        await tvAudio.play();
        tvAudio.pause();
        tvAudio.muted = false;
      } catch (_) { tvAudio.muted = false; }
      const lbl = document.getElementById('tv-audio-lbl');
      if (lbl) lbl.textContent = lang === 'ar' ? 'الأذان مُفعّل ✓' : 'Adhan Armed ✓';
    }

    function playTvAdhan(prayerName) {
      const urls = [
        localStorage.getItem('noor_adhan_url') || 'https://www.islamcan.com/audio/adhan/azan1.mp3',
        'https://www.islamcan.com/audio/adhan/azan2.mp3'
      ];
      let idxU = 0;
      const tryPlay = () => {
        if (idxU >= urls.length) {
          if ('speechSynthesis' in window) {
            const u = new SpeechSynthesisUtterance('حان الآن موعد صلاة ' + (i18n[prayerName.toLowerCase()] || prayerName));
            u.lang = 'ar-SA';
            window.speechSynthesis.speak(u);
          }
          return;
        }
        tvAudio.onerror = () => { idxU++; tryPlay(); };
        tvAudio.muted = false;
        tvAudio.src = urls[idxU];
        tvAudio.play().catch(() => {});
      };
      tryPlay();
    }

    function toggleFullscreen() {
      const lbl = document.getElementById('tv-fs-label');
      if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen?.().catch(() => {});
        if (lbl) lbl.textContent = lang === 'ar' ? 'إنهاء ملء الشاشة' : 'Exit Fullscreen';
      } else {
        document.exitFullscreen?.().catch(() => {});
        if (lbl) lbl.textContent = lang === 'ar' ? 'ملء الشاشة' : 'Fullscreen';
      }
    }

    paintPrayers();
    syncLivePrayers();
    updateDates();
    tick();
    rotateTicker();
    setInterval(tick, 1000);
    setInterval(rotateTicker, 10000);
    setInterval(syncLivePrayers, 1800000);
    window.addEventListener('pointerdown', armAudio, { once: true, passive: true });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'f' || e.key === 'F') toggleFullscreen();
    });
    if (window.lucide) window.lucide.createIcons();

    return { toggleFullscreen, armAudio };
  })();
  </script>
</body>
</html>
