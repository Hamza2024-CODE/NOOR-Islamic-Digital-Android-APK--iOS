<?php
use Noor\I18n;
use Noor\Repository;

$lang = I18n::lang();
$reciters = Repository::getReciters();
?>

<div class="space-y-5">
  <div class="noor-card p-5 flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-extrabold"><?= htmlspecialchars(I18n::t('quran_title')) ?></h1>
      <p class="text-sm opacity-75"><?= htmlspecialchars(I18n::t('quran_subtitle')) ?></p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
      <a href="?page=mushaf" class="px-3.5 py-2 rounded-xl bg-amber-500/15 text-amber-800 dark:text-amber-300 border border-amber-500/35 text-xs font-bold flex items-center gap-1.5 hover:bg-amber-500/25 transition">
        <i data-lucide="book-open-check" class="w-4 h-4"></i>
        <span><?= $lang === 'ar' ? 'فتح المصحف (تقليب الصفحات)' : 'Open Mushaf Book' ?></span>
      </a>
      <button type="button" id="offline-pack-btn" onclick="NoorApp.downloadOfflinePack()" class="px-3.5 py-2 rounded-xl bg-emerald-700/10 text-emerald-800 dark:text-emerald-300 border border-emerald-700/25 text-xs font-bold flex items-center gap-1.5 hover:bg-emerald-700 hover:text-white transition">
        <i data-lucide="download-cloud" class="w-4 h-4"></i>
        <span id="offline-pack-label"><?= $lang === 'fr' ? 'Pack Hors-ligne' : ($lang === 'en' ? 'Offline Pack' : 'حزمة العمل دون إنترنت') ?></span>
      </button>
      <button type="button" onclick="NoorApp.toggleSepia()" class="sepia-toggle-btn px-3.5 py-2 rounded-xl border border-amber-600/35 bg-[#F3E5C2]/40 text-amber-900 dark:text-amber-200 text-xs font-bold flex items-center gap-1.5 transition">
        <i data-lucide="eye" class="w-4 h-4"></i>
        <span><?= $lang === 'ar' ? 'ورق دافئ' : 'Sepia' ?></span>
      </button>
      <label class="text-xs font-bold opacity-75"><?= htmlspecialchars(I18n::t('select_reciter')) ?>:</label>
      <select id="quran-reciter-select" class="px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/10 border border-emerald-900/15 text-sm font-semibold">
        <?php foreach ($reciters as $r): ?>
          <option value="<?= htmlspecialchars($r['slug']) ?>">
            <?= htmlspecialchars($r['name_' . $lang] ?? $r['name_ar']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <!-- Hifz (Memorization) Range & Repeat Control Bar -->
  <div class="noor-card p-4 flex flex-wrap items-center justify-between gap-3">
    <div class="flex items-center gap-2 text-xs font-extrabold text-emerald-900 dark:text-amber-300">
      <i data-lucide="repeat" class="w-4 h-4 text-amber-600"></i>
      <span><?= $lang === 'fr' ? 'Mode Mémorisation (Hifz)' : ($lang === 'en' ? 'Hifz Memorization Loop' : 'مُكرّر الحفظ (تكرار الآيات)') ?></span>
    </div>
    <div class="flex flex-wrap items-center gap-2 text-xs">
      <label class="opacity-75"><?= $lang === 'ar' ? 'من آية' : 'From' ?></label>
      <input type="number" id="hifz-from" min="1" value="1" class="w-16 px-2 py-1.5 rounded-lg bg-emerald-900/5 dark:bg-white/10 border border-emerald-900/15 text-center font-bold">
      <label class="opacity-75"><?= $lang === 'ar' ? 'إلى آية' : 'To' ?></label>
      <input type="number" id="hifz-to" min="1" value="5" class="w-16 px-2 py-1.5 rounded-lg bg-emerald-900/5 dark:bg-white/10 border border-emerald-900/15 text-center font-bold">
      <select id="hifz-repeat" class="px-2.5 py-1.5 rounded-lg bg-emerald-900/5 dark:bg-white/10 border border-emerald-900/15 font-bold">
        <option value="3">3x</option>
        <option value="5">5x</option>
        <option value="10">10x</option>
        <option value="999">∞</option>
      </select>
      <button onclick="NoorApp.startHifzLoop()" class="px-3.5 py-1.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-bold flex items-center gap-1.5">
        <i data-lucide="play" class="w-3.5 h-3.5"></i>
        <span><?= $lang === 'ar' ? 'بدء التكرار' : 'Start Loop' ?></span>
      </button>
      <button onclick="NoorApp.stopHifzLoop()" class="px-3 py-1.5 rounded-xl border border-red-500/35 text-red-600 dark:text-red-400 font-bold">
        <?= $lang === 'ar' ? 'إيقاف' : 'Stop' ?>
      </button>
      <span id="hifz-status" class="font-bold text-amber-700 dark:text-amber-300"></span>
    </div>
  </div>

  <div class="grid lg:grid-cols-12 gap-5">
    <!-- Mobile Quick Surah Selector (No scrolling past 114 items on phone!) -->
    <div class="lg:hidden noor-card p-3 flex items-center gap-2">
      <select id="mobile-surah-select" onchange="NoorApp.loadSurah(this.value)" class="flex-1 px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/10 text-sm font-bold">
        <?php
        $surahs114 = json_decode(@file_get_contents(__DIR__ . '/../database/surahs114.json') ?: '[]', true) ?: [];
        foreach ($surahs114 as $s):
        ?>
          <option value="<?= (int)$s['number'] ?>"><?= (int)$s['number'] ?>. <?= htmlspecialchars($lang === 'ar' ? $s['name'] : $s['englishName']) ?></option>
        <?php endforeach; ?>
      </select>
      <button onclick="NoorApp.changeQuranFont(-2)" class="px-3 py-2 rounded-xl bg-emerald-900/10 text-xs font-bold">-A</button>
      <button onclick="NoorApp.changeQuranFont(2)" class="px-3 py-2 rounded-xl bg-emerald-900/10 text-xs font-bold">+A</button>
    </div>

    <!-- Desktop Surah Sidebar -->
    <aside class="hidden lg:flex lg:col-span-4 noor-card p-4 flex-col h-[72vh]">
      <input type="search"
             oninput="NoorApp.filterSurahs(this.value)"
             placeholder="<?= htmlspecialchars(I18n::t('search_surah')) ?>"
             class="w-full px-3.5 py-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/10 text-sm mb-3 focus:outline-none focus:ring-2 focus:ring-emerald-600">
      <div id="quran-surah-list" class="flex-1 overflow-y-auto space-y-1 pr-1"></div>
    </aside>

    <!-- Quran Reader -->
    <section id="quran-reader-card" class="lg:col-span-8 noor-card noor-mushaf-ornate p-4 sm:p-6 md:p-8 min-h-[70vh]">
      <div id="quran-reader-content"></div>
    </section>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  NoorApp.loadSurahs();
});
</script>
