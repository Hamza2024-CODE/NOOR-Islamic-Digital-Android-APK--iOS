<?php
use Noor\I18n;
$lang = I18n::lang();
$surahs = json_decode(@file_get_contents(__DIR__ . '/../database/surahs114.json') ?: '[]', true) ?: [];
?>

<div class="space-y-5">
  <!-- Mushaf Top Control Bar -->
  <div class="noor-card p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-2xl bg-emerald-800 text-amber-300 flex items-center justify-center shrink-0">
        <i data-lucide="book-open" class="w-5 h-5"></i>
      </div>
      <div>
        <h1 class="text-xl sm:text-2xl font-extrabold">
          <?= $lang === 'fr' ? 'Le Saint Coran (Mushaf)' : ($lang === 'en' ? 'The Holy Quran (Mushaf Book)' : 'المصحف الشريف — القراءة بالتقليب والتفسير') ?>
        </h1>
        <p class="text-xs opacity-70" id="mushaf-meta-info">604 <?= $lang === 'ar' ? 'صفحة بالرسم العثماني مع التفسير الميسر' : 'pages • Uthmani Script + Tafsir' ?></p>
      </div>
    </div>

    <div class="flex flex-wrap items-center gap-2">
      <!-- Jump to Surah -->
      <select id="mushaf-surah-jump" onchange="MushafBook.goToSurah(this.value)"
              class="px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/10 border border-emerald-900/15 text-xs font-bold">
        <option value=""><?= $lang === 'ar' ? 'اختر سورة...' : 'Jump to Surah...' ?></option>
        <?php foreach ($surahs as $s): ?>
          <option value="<?= (int)$s['number'] ?>"><?= (int)$s['number'] ?>. <?= htmlspecialchars($s['name']) ?></option>
        <?php endforeach; ?>
      </select>

      <!-- Jump to Page 1-604 -->
      <div class="flex items-center gap-1 bg-emerald-900/5 dark:bg-white/10 rounded-xl px-2 py-1 border border-emerald-900/15">
        <span class="text-xs opacity-70 px-1"><?= $lang === 'ar' ? 'صفحة' : 'Page' ?></span>
        <input type="number" id="mushaf-page-input" min="1" max="604" value="1"
               onchange="MushafBook.loadPage(this.value)"
               class="w-14 bg-transparent text-center text-xs font-bold focus:outline-none">
      </div>

      <button onclick="MushafBook.font(-2)" class="px-2.5 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/10 text-xs font-bold">-A</button>
      <button onclick="MushafBook.font(2)" class="px-2.5 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/10 text-xs font-bold">+A</button>

      <button type="button" onclick="NoorApp.toggleSepia()" class="sepia-toggle-btn px-3 py-2 rounded-xl border border-amber-600/35 bg-[#F3E5C2]/40 text-amber-900 dark:text-amber-200 text-xs font-bold flex items-center gap-1.5" title="<?= $lang === 'ar' ? 'وضع الورق الدافئ' : 'Sepia Mode' ?>">
        <i data-lucide="eye" class="w-4 h-4"></i>
        <span><?= $lang === 'ar' ? 'ورق دافئ' : 'Sepia' ?></span>
      </button>

      <button onclick="MushafBook.toggleTafsir()" class="px-3 py-2 rounded-xl bg-amber-500/15 text-amber-800 dark:text-amber-300 text-xs font-bold flex items-center gap-1.5">
        <i data-lucide="panel-left" class="w-4 h-4"></i>
        <span><?= htmlspecialchars(I18n::t('tafsir')) ?></span>
      </button>

      <button onclick="MushafBook.playPageSurah()" class="px-3.5 py-2 rounded-xl bg-emerald-800 text-white text-xs font-bold flex items-center gap-1.5">
        <i data-lucide="play" class="w-4 h-4"></i>
        <span><?= $lang === 'ar' ? 'تلاوة' : 'Recite' ?></span>
      </button>
    </div>
  </div>

  <!-- Open Mushaf Book Spread -->
  <div id="mushaf-spread" class="grid lg:grid-cols-12 gap-5 items-stretch">
    <!-- Right/Main Page: Ornate Mushaf Page -->
    <div id="mushaf-book-col" class="lg:col-span-7 flex flex-col">
      <div id="mushaf-page-frame"
           class="flex-1 p-4 sm:p-8 md:p-10 rounded-3xl noor-mushaf-ornate bg-[#FCF9F0] dark:bg-[#0E1D18] transition-all duration-300 flex flex-col justify-between min-h-[64vh]">
        <!-- Page Header -->
        <div class="flex items-center justify-between text-xs font-bold text-emerald-800 dark:text-amber-300 pb-3 mb-4 border-b border-amber-500/30">
          <span id="mushaf-page-surah-name">سورة الفاتحة</span>
          <span id="mushaf-page-juz" class="noor-badge-gold px-2.5 py-0.5 rounded-full">الجزء 1</span>
        </div>

        <!-- Quranic Text -->
        <div id="mushaf-page-text" class="font-quran text-2xl sm:text-3xl leading-[2.7] text-start text-emerald-950 dark:text-amber-50 my-auto py-2" dir="rtl">
          ...
        </div>

        <!-- Page Footer & Flip Controls -->
        <div class="pt-4 mt-4 border-t border-amber-500/30 flex items-center justify-between gap-2">
          <button onclick="MushafBook.prevPage()" class="px-4 py-2 rounded-xl bg-emerald-900/10 dark:bg-white/10 hover:bg-emerald-800 hover:text-white text-xs font-bold flex items-center gap-1.5 transition">
            <i data-lucide="chevron-right" class="w-4 h-4 rtl:rotate-0 ltr:rotate-180"></i>
            <span><?= $lang === 'ar' ? 'الصفحة السابقة' : 'Previous' ?></span>
          </button>

          <span id="mushaf-page-num-badge" class="text-xs font-extrabold noor-badge-gold px-4 py-1.5 rounded-full">1 / 604</span>

          <button onclick="MushafBook.nextPage()" class="px-4 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold flex items-center gap-1.5 transition">
            <span><?= $lang === 'ar' ? 'الصفحة التالية' : 'Next' ?></span>
            <i data-lucide="chevron-left" class="w-4 h-4 rtl:rotate-0 ltr:rotate-180"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Left/Secondary Page: Tafsir Al-Muyassar for Current Page -->
    <aside id="mushaf-tafsir-col" class="lg:col-span-5 noor-card p-5 sm:p-6 flex flex-col max-h-[78vh]">
      <div class="flex items-center justify-between pb-3 mb-3 border-b border-emerald-900/10 dark:border-white/10">
        <h2 class="font-extrabold text-base flex items-center gap-2 text-emerald-900 dark:text-amber-200">
          <i data-lucide="book-marked" class="w-4 h-4 text-amber-600"></i>
          <span><?= htmlspecialchars(I18n::t('tafsir')) ?></span>
        </h2>
        <span class="text-[11px] opacity-65">التفسير الميسر</span>
      </div>
      <div id="mushaf-tafsir-list" class="flex-1 overflow-y-auto space-y-3 pr-1 text-sm leading-relaxed" dir="rtl"></div>
    </aside>
  </div>
</div>

<script>
window.MushafBook = (function () {
  let currentPage = Number(localStorage.getItem('noor_mushaf_page') || 1);
  let currentSurahNum = 1;
  let showTafsir = true;
  let fontSize = Number(localStorage.getItem('noor_mushaf_font') || 26);

  function font(delta) {
    fontSize = Math.min(40, Math.max(18, fontSize + delta));
    localStorage.setItem('noor_mushaf_font', String(fontSize));
    const el = document.getElementById('mushaf-page-text');
    if (el) el.style.fontSize = fontSize + 'px';
  }

  async function loadPage(pageNum) {
    currentPage = Math.max(1, Math.min(604, Number(pageNum) || 1));
    localStorage.setItem('noor_mushaf_page', String(currentPage));

    const inp = document.getElementById('mushaf-page-input');
    if (inp) inp.value = currentPage;
    document.getElementById('mushaf-page-num-badge').textContent = `${currentPage} / 604`;

    const frame = document.getElementById('mushaf-page-frame');
    if (frame) {
      frame.style.opacity = '0.45';
      frame.style.transform = 'scale(0.985)';
    }

    const textEl = document.getElementById('mushaf-page-text');
    const tafsirEl = document.getElementById('mushaf-tafsir-list');
    textEl.innerHTML = '<div class="text-center text-sm opacity-60 py-10">...</div>';

    try {
      const [uRes, tRes] = await Promise.all([
        fetch(`https://api.alquran.cloud/v1/page/${currentPage}/quran-uthmani`),
        fetch(`https://api.alquran.cloud/v1/page/${currentPage}/ar.muyassar`)
      ]);
      const uJson = await uRes.json();
      const tJson = await tRes.json();

      const ayahs = (uJson && uJson.data && uJson.data.ayahs) ? uJson.data.ayahs : [];
      const tafAyahs = (tJson && tJson.data && tJson.data.ayahs) ? tJson.data.ayahs : [];

      if (ayahs.length) {
        currentSurahNum = ayahs[0].surah.number;
        document.getElementById('mushaf-page-surah-name').textContent = ayahs[0].surah.name;
        document.getElementById('mushaf-page-juz').textContent = `الجزء ${ayahs[0].juz}`;

        let html = '';
        let lastSurah = null;
        window._mushafPageAyahs = ayahs.map((a, idx) => ({
          surahNum: a.surah.number,
          surahName: a.surah.name,
          numInSurah: a.numberInSurah,
          globalNum: a.number || 0,
          text: a.text,
          tafsir: tafAyahs[idx] ? tafAyahs[idx].text : ''
        }));
        ayahs.forEach((a, idx) => {
          if (a.surah.number !== lastSurah) {
            if (a.numberInSurah === 1) {
              html += `<div class="my-3 py-2 px-4 rounded-2xl bg-emerald-900/10 dark:bg-amber-500/10 border border-amber-500/35 text-center font-bold text-lg text-emerald-900 dark:text-amber-200">${a.surah.name}</div>`;
              if (a.surah.number !== 1 && a.surah.number !== 9) {
                html += `<div class="text-center text-xl mb-2 text-emerald-800 dark:text-amber-300">بِسْمِ ٱللَّهِ ٱلرَّحْمَٰنِ ٱلرَّحِيمِ</div>`;
              }
            }
            lastSurah = a.surah.number;
          }
          html += `<span onclick="MushafBook.openAyah(${idx})" class="cursor-pointer hover:bg-amber-500/15 rounded px-1 transition" title="<?= $lang === 'ar' ? 'اضغط للتفسير والمشاركة' : 'Click for meaning & share' ?>">${a.text} <span class="ayah-badge">${a.numberInSurah}</span></span> `;
        });
        textEl.innerHTML = html;

        tafsirEl.innerHTML = ayahs.map((a, idx) => {
          const tText = tafAyahs[idx] ? tafAyahs[idx].text : '';
          return `
            <div class="p-3 rounded-2xl bg-emerald-900/5 dark:bg-white/5 border-s-2 border-amber-500">
              <div class="text-xs font-bold text-emerald-800 dark:text-amber-300 mb-1">${a.surah.name} — آية ${a.numberInSurah}</div>
              <p class="opacity-90 leading-relaxed">${tText}</p>
            </div>
          `;
        }).join('');
      }
    } catch (_) {
      textEl.innerHTML = '<div class="text-center text-sm text-red-600 py-8">تعذر تحميل الصفحة. تأكد من الاتصال بالإنترنت.</div>';
    }

    if (frame) {
      setTimeout(() => {
        frame.style.opacity = '1';
        frame.style.transform = 'scale(1)';
      }, 150);
    }
  }

  async function goToSurah(surahId) {
    if (!surahId) return;
    try {
      const res = await fetch(`https://api.alquran.cloud/v1/surah/${surahId}`);
      const json = await res.json();
      if (json && json.data && json.data.ayahs && json.data.ayahs[0]) {
        loadPage(json.data.ayahs[0].page);
      }
    } catch (_) {}
  }

  function nextPage() { if (currentPage < 604) loadPage(currentPage + 1); }
  function prevPage() { if (currentPage > 1) loadPage(currentPage - 1); }

  function toggleTafsir() {
    showTafsir = !showTafsir;
    const tCol = document.getElementById('mushaf-tafsir-col');
    const bCol = document.getElementById('mushaf-book-col');
    if (tCol && bCol) {
      tCol.classList.toggle('hidden', !showTafsir);
      bCol.className = showTafsir ? 'lg:col-span-7 flex flex-col' : 'lg:col-span-12 flex flex-col';
    }
  }

  function playPageSurah() {
    const padded = String(currentSurahNum).padStart(3, '0');
    NoorApp.playTrack(`https://download.quranicaudio.com/quran/mishaari_raashid_al_3afaasee/${padded}.mp3`, `Surah #${currentSurahNum}`, 'Mishary Alafasy');
  }

  function openAyah(idx) {
    const a = (window._mushafPageAyahs || [])[idx];
    if (!a || !window.NoorApp) return;
    NoorApp.openAyahModal(a.surahNum, a.numInSurah, a.surahName, a.text, a.tafsir, a.globalNum);
  }

  document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('mushaf-page-text');
    if (el) el.style.fontSize = fontSize + 'px';
    loadPage(currentPage);
  });
  return { loadPage, goToSurah, nextPage, prevPage, toggleTafsir, playPageSurah, font, openAyah };
})();
</script>
