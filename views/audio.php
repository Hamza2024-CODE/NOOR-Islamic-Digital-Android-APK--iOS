<?php
use Noor\I18n;
use Noor\Repository;

$lang = I18n::lang();
$reciters = Repository::getReciters();
$surahs = json_decode(@file_get_contents(__DIR__ . '/../database/surahs114.json') ?: '[]', true) ?: [];
$seerah = Repository::getSeerahSections();
$azkar = Repository::getAzkarItems();
?>

<div class="space-y-6">
  <!-- Starry Audio Center Hero -->
  <section class="noor-starry-hero rounded-3xl p-5 sm:p-7 shadow-xl">
    <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">
      <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-amber-200 text-xs font-semibold mb-2">
          <i data-lucide="headphones" class="w-3.5 h-3.5"></i>
          <span>114 <?= $lang === 'ar' ? 'سورة' : 'Surahs' ?> • <?= count($seerah) ?> <?= $lang === 'ar' ? 'محطات سيرة وغزوات' : 'Seerah Audio' ?></span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold"><?= htmlspecialchars(I18n::t('audio_title')) ?></h1>
        <p class="text-xs sm:text-sm text-emerald-100 mt-1"><?= htmlspecialchars(I18n::t('audio_subtitle')) ?></p>
      </div>

      <div class="bg-white/10 backdrop-blur-md rounded-2xl p-3 border border-white/15">
        <label class="block text-[11px] text-amber-200 font-bold mb-1"><?= htmlspecialchars(I18n::t('select_reciter')) ?></label>
        <select id="audio-reciter-select" class="bg-emerald-950/80 text-white text-xs font-bold rounded-xl px-3 py-2 border border-white/20">
          <?php foreach ($reciters as $r): ?>
            <option value="<?= htmlspecialchars($r['slug']) ?>"><?= htmlspecialchars($r['name_' . $lang] ?? $r['name_ar']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
  </section>

  <!-- Category Tabs -->
  <div class="flex flex-wrap gap-2">
    <button onclick="AudioCenter.tab('quran')" id="tab-btn-quran" class="px-4 py-2.5 rounded-xl bg-emerald-800 text-white text-xs font-bold flex items-center gap-2">
      <i data-lucide="book-open" class="w-4 h-4"></i>
      <span><?= htmlspecialchars(I18n::t('nav_quran')) ?> (114)</span>
    </button>
    <button onclick="AudioCenter.tab('seerah')" id="tab-btn-seerah" class="px-4 py-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/10 text-xs font-bold flex items-center gap-2">
      <i data-lucide="landmark" class="w-4 h-4"></i>
      <span><?= htmlspecialchars(I18n::t('nav_seerah')) ?> (<?= count($seerah) ?>)</span>
    </button>
    <button onclick="AudioCenter.tab('azkar')" id="tab-btn-azkar" class="px-4 py-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/10 text-xs font-bold flex items-center gap-2">
      <i data-lucide="sparkles" class="w-4 h-4"></i>
      <span><?= htmlspecialchars(I18n::t('nav_azkar')) ?> (<?= count($azkar) ?>)</span>
    </button>
  </div>

  <!-- Tab 1: All 114 Surahs -->
  <section id="audio-tab-quran" class="space-y-4">
    <input type="search" oninput="AudioCenter.filterSurahs(this.value)"
           placeholder="<?= htmlspecialchars(I18n::t('search_surah')) ?>"
           class="w-full px-4 py-2.5 rounded-xl noor-card text-sm">

    <div id="audio-surahs-grid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
      <?php foreach ($surahs as $s):
        $num = (int)$s['number'];
        $name = $lang === 'ar' ? $s['name'] : $s['englishName'];
        $sub = $lang === 'ar' ? $s['englishName'] : $s['englishNameTranslation'];
      ?>
        <div class="audio-surah-item noor-card p-4 flex items-center justify-between gap-3"
             data-search="<?= htmlspecialchars(mb_strtolower($s['name'] . ' ' . $s['englishName'] . ' ' . $num)) ?>">
          <div class="flex items-center gap-3 min-w-0">
            <button onclick="AudioCenter.playSurah(<?= $num ?>, <?= json_encode($name, JSON_UNESCAPED_UNICODE) ?>)"
                    class="w-10 h-10 rounded-2xl bg-emerald-800 hover:bg-emerald-900 text-white flex items-center justify-center shrink-0">
              <i data-lucide="play" class="w-4 h-4"></i>
            </button>
            <div class="min-w-0">
              <div class="font-bold text-sm truncate"><?= $num ?>. <?= htmlspecialchars($name) ?></div>
              <div class="text-xs opacity-70 truncate"><?= htmlspecialchars($sub) ?> • <?= (int)$s['numberOfAyahs'] ?> <?= htmlspecialchars(I18n::t('ayahs')) ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Tab 2: Seerah & Ghazawat Audio -->
  <section id="audio-tab-seerah" class="hidden space-y-3">
    <?php foreach ($seerah as $idx => $sec):
      $title = $sec['title_' . $lang] ?? $sec['title_ar'];
      $content = $sec['content_' . $lang] ?? $sec['content_ar'];
    ?>
      <div class="noor-card p-5 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3.5 min-w-0">
          <button onclick='NoorApp.speakText(<?= json_encode($title . ". " . $content, JSON_UNESCAPED_UNICODE) ?>, <?= json_encode($lang) ?>)'
                  class="w-11 h-11 rounded-2xl bg-amber-600 hover:bg-amber-700 text-white flex items-center justify-center shrink-0">
            <i data-lucide="volume-2" class="w-5 h-5"></i>
          </button>
          <div class="min-w-0">
            <div class="font-bold text-base"><?= ($idx + 1) ?>. <?= htmlspecialchars($title) ?></div>
            <div class="text-xs opacity-75 line-clamp-1"><?= htmlspecialchars($sec['summary_' . $lang] ?? $sec['summary_ar']) ?></div>
          </div>
        </div>
        <span class="noor-badge-gold text-[10px] font-bold px-2.5 py-1 rounded-full shrink-0"><?= htmlspecialchars($sec['period_years'] ?? '') ?></span>
      </div>
    <?php endforeach; ?>
  </section>

  <!-- Tab 3: Azkar Audio -->
  <section id="audio-tab-azkar" class="hidden space-y-3">
    <?php foreach ($azkar as $item): ?>
      <div class="noor-card p-5 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3.5 min-w-0">
          <button onclick='NoorApp.speakText(<?= json_encode($item["text_ar"], JSON_UNESCAPED_UNICODE) ?>, "ar")'
                  class="w-11 h-11 rounded-2xl bg-emerald-800 hover:bg-emerald-900 text-white flex items-center justify-center shrink-0">
            <i data-lucide="volume-2" class="w-5 h-5"></i>
          </button>
          <div class="min-w-0">
            <p class="font-quran text-lg leading-relaxed truncate" dir="rtl"><?= htmlspecialchars($item['text_ar']) ?></p>
            <div class="text-xs opacity-70"><?= htmlspecialchars($item['reference_' . $lang] ?? $item['reference_ar']) ?></div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </section>
</div>

<script>
window.AudioCenter = (function () {
  function tab(name) {
    ['quran', 'seerah', 'azkar'].forEach((t) => {
      document.getElementById('audio-tab-' + t).classList.toggle('hidden', t !== name);
      const btn = document.getElementById('tab-btn-' + t);
      if (btn) {
        if (t === name) {
          btn.className = 'px-4 py-2.5 rounded-xl bg-emerald-800 text-white text-xs font-bold flex items-center gap-2';
        } else {
          btn.className = 'px-4 py-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/10 text-xs font-bold flex items-center gap-2';
        }
      }
    });
  }

  function playSurah(num, name) {
    const sel = document.getElementById('audio-reciter-select');
    const reciter = sel ? sel.value : 'mishaari_raashid_al_3afaasee';
    const reciterName = sel ? sel.selectedOptions[0].textContent : 'Alafasy';
    const padded = String(num).padStart(3, '0');
    NoorApp.playTrack(`https://download.quranicaudio.com/quran/${reciter}/${padded}.mp3`, name, reciterName);
  }

  function filterSurahs(q) {
    const term = q.trim().toLowerCase();
    document.querySelectorAll('.audio-surah-item').forEach((el) => {
      el.classList.toggle('hidden', term && !(el.dataset.search || '').includes(term));
    });
  }

  return { tab, playSurah, filterSurahs };
})();
</script>
