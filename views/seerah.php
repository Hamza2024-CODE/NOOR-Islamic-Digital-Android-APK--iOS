<?php
use Noor\I18n;
use Noor\Repository;

$lang = I18n::lang();
$sections = Repository::getSeerahSections();
?>

<div class="space-y-6">
  <!-- Starry Seerah Hero -->
  <section class="noor-starry-hero rounded-3xl p-5 sm:p-7 shadow-xl space-y-4">
    <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">
      <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-amber-200 text-xs font-semibold mb-2">
          <i data-lucide="landmark" class="w-3.5 h-3.5"></i>
          <span><?= $lang === 'ar' ? 'السيرة النبوية والغزوات الشريفة' : 'Chronological Prophetic Biography' ?></span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold"><?= htmlspecialchars(I18n::t('seerah_title')) ?></h1>
        <p class="text-xs sm:text-sm text-emerald-100 mt-1"><?= htmlspecialchars(I18n::t('seerah_subtitle')) ?></p>
      </div>

      <div class="flex items-center gap-2">
        <button onclick="SeerahReader.changeFont(-1)" class="px-3 py-1.5 rounded-xl bg-white/10 text-xs font-bold">-A</button>
        <button onclick="SeerahReader.changeFont(1)" class="px-3 py-1.5 rounded-xl bg-white/10 text-xs font-bold">+A</button>
        <span id="seerah-progress-badge" class="px-3 py-1.5 rounded-xl bg-amber-400 text-emerald-950 text-xs font-extrabold">
          0 / <?= count($sections) ?>
        </span>
      </div>
    </div>

    <div class="relative z-10">
      <input type="search" oninput="SeerahReader.filter(this.value)"
             placeholder="<?= $lang === 'fr' ? 'Rechercher dans la Sîra et les batailles...' : ($lang === 'en' ? 'Search Seerah & Battles...' : 'ابحث في السيرة والغزوات (بدر، أحد، الخندق، فتح مكة...)') ?>"
             class="w-full px-4 py-2.5 rounded-xl bg-white/10 border border-white/20 text-white placeholder-emerald-200 text-sm focus:outline-none">
    </div>
  </section>

  <!-- Visual Chronological Timeline -->
  <div id="seerah-list" class="relative space-y-6 before:hidden md:before:block before:absolute before:top-4 before:bottom-4 before:start-6 before:w-0.5 before:bg-gradient-to-b before:from-amber-500 before:to-emerald-700">
    <?php foreach ($sections as $idx => $s):
      $id = (int)$s['id'];
      $title = $s['title_' . $lang] ?? $s['title_ar'];
      $content = $s['content_' . $lang] ?? $s['content_ar'];
      $lessons = $s['lessons_' . $lang] ?? $s['lessons_ar'];
    ?>
      <article class="seerah-card relative md:ps-16" data-search="<?= htmlspecialchars(mb_strtolower($title . ' ' . $content)) ?>">
        <!-- Timeline Node -->
        <div class="hidden md:flex absolute start-2 top-6 w-9 h-9 rounded-full bg-emerald-800 text-amber-300 border-4 border-[#F4F5F0] dark:border-[#0C1613] items-center justify-center font-extrabold text-xs shadow">
          <?= $idx + 1 ?>
        </div>

        <div class="noor-card p-5 md:p-6 space-y-4">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
              <?php if (!empty($s['period_years'])): ?>
                <span class="noor-badge-gold text-[11px] font-bold px-2.5 py-0.5 rounded-full"><?= htmlspecialchars($s['period_years']) ?></span>
              <?php endif; ?>
              <h2 class="text-lg md:text-xl font-extrabold text-emerald-950 dark:text-amber-200 mt-1.5"><?= ($idx + 1) ?>. <?= htmlspecialchars($title) ?></h2>
            </div>

            <div class="flex items-center gap-2">
              <button onclick='SeerahReader.speak(<?= json_encode($title . ". " . $content, JSON_UNESCAPED_UNICODE) ?>, this)'
                      class="px-3 py-1.5 rounded-xl bg-emerald-700/10 text-emerald-800 dark:text-emerald-300 hover:bg-emerald-700 hover:text-white text-xs font-bold flex items-center gap-1.5 transition">
                <i data-lucide="volume-2" class="w-4 h-4"></i>
                <span><?= $lang === 'fr' ? 'Écouter' : ($lang === 'en' ? 'Listen' : 'استماع') ?></span>
              </button>
              <button id="seerah-read-btn-<?= $id ?>" onclick="SeerahReader.toggleRead(<?= $id ?>)"
                      class="px-3 py-1.5 rounded-xl border border-emerald-800/20 text-xs font-bold flex items-center gap-1.5 transition">
                <i data-lucide="check-circle" class="w-4 h-4"></i>
                <span><?= $lang === 'fr' ? 'Lu' : ($lang === 'en' ? 'Mark Read' : 'تمت القراءة') ?></span>
              </button>
            </div>
          </div>

          <p class="seerah-body text-base leading-loose opacity-90"><?= nl2br(htmlspecialchars($content)) ?></p>

          <?php if (!empty($lessons)): ?>
            <div class="p-4 rounded-2xl bg-emerald-900/5 dark:bg-white/5 border-s-4 border-amber-500">
              <div class="text-xs font-bold text-emerald-800 dark:text-amber-300 mb-1 flex items-center gap-1.5">
                <i data-lucide="lightbulb" class="w-4 h-4"></i>
                <span><?= htmlspecialchars(I18n::t('lessons_learned')) ?></span>
              </div>
              <p class="text-sm opacity-85"><?= htmlspecialchars($lessons) ?></p>
            </div>
          <?php endif; ?>

          <div class="text-xs opacity-70 pt-2 border-t border-emerald-900/10 dark:border-white/10 flex items-center gap-2">
            <i data-lucide="book-marked" class="w-4 h-4 text-amber-600 shrink-0"></i>
            <span><strong><?= htmlspecialchars(I18n::t('references')) ?>:</strong> <?= htmlspecialchars($s['references_text']) ?></span>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</div>

<script>
window.SeerahReader = (function () {
  const total = <?= count($sections) ?>;
  const lang = <?= json_encode($lang) ?>;
  let fontSize = Number(localStorage.getItem('noor_seerah_font') || 16);
  let readIds = JSON.parse(localStorage.getItem('noor_seerah_read') || '[]');

  function applyFont() {
    document.querySelectorAll('.seerah-body').forEach((el) => { el.style.fontSize = fontSize + 'px'; });
  }

  function changeFont(delta) {
    fontSize = Math.min(26, Math.max(14, fontSize + delta * 2));
    localStorage.setItem('noor_seerah_font', String(fontSize));
    applyFont();
  }

  function renderReadState() {
    readIds.forEach((id) => {
      const btn = document.getElementById('seerah-read-btn-' + id);
      if (btn) btn.classList.add('bg-emerald-800', 'text-white', 'border-emerald-800');
    });
    const badge = document.getElementById('seerah-progress-badge');
    if (badge) badge.textContent = `${readIds.length} / ${total}`;
  }

  function toggleRead(id) {
    const idx = readIds.indexOf(id);
    const btn = document.getElementById('seerah-read-btn-' + id);
    if (idx === -1) readIds.push(id);
    else {
      readIds.splice(idx, 1);
      if (btn) btn.classList.remove('bg-emerald-800', 'text-white', 'border-emerald-800');
    }
    localStorage.setItem('noor_seerah_read', JSON.stringify(readIds));
    renderReadState();
  }

  function speak(text) { NoorApp.speakText(text, lang); }

  function filter(q) {
    const term = q.trim().toLowerCase();
    document.querySelectorAll('.seerah-card').forEach((card) => {
      card.classList.toggle('hidden', term && !(card.dataset.search || '').includes(term));
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    applyFont();
    renderReadState();
  });

  return { changeFont, toggleRead, speak, filter };
})();
</script>
