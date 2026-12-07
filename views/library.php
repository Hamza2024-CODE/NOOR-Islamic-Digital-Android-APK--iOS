<?php
use Noor\I18n;
use Noor\Repository;

$lang = I18n::lang();
$cat = $_GET['category'] ?? '';
$q = $_GET['q'] ?? '';
$books = Repository::getLibraryBooks($cat ?: null, $q ?: null);
?>

<div class="space-y-6">
  <div class="noor-card p-5 space-y-4">
    <div>
      <h1 class="text-2xl font-extrabold flex items-center gap-2">
        <i data-lucide="library" class="w-6 h-6 text-emerald-700 dark:text-emerald-300"></i>
        <span><?= htmlspecialchars(I18n::t('library_title')) ?></span>
      </h1>
      <p class="text-sm opacity-75 mt-1"><?= htmlspecialchars(I18n::t('library_subtitle')) ?></p>
    </div>

    <form method="GET" class="flex flex-wrap gap-3">
      <input type="hidden" name="page" value="library">
      <input type="search" name="q" value="<?= htmlspecialchars($q) ?>"
             placeholder="<?= htmlspecialchars(I18n::t('search_books')) ?>"
             class="w-full sm:w-auto flex-1 sm:min-w-[220px] px-4 py-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/10 text-sm">
      <select name="category" onchange="this.form.submit()" class="px-3.5 py-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/10 border border-emerald-900/15 text-sm font-semibold">
        <option value=""><?= $lang === 'fr' ? 'Toutes les catégories' : ($lang === 'en' ? 'All Categories' : 'جميع التصنيفات') ?></option>
        <option value="tafsir" <?= $cat === 'tafsir' ? 'selected' : '' ?>>Tafsir / التفسير</option>
        <option value="hadith" <?= $cat === 'hadith' ? 'selected' : '' ?>>Hadith / الحديث</option>
        <option value="seerah" <?= $cat === 'seerah' ? 'selected' : '' ?>>Seerah / السيرة</option>
        <option value="azkar" <?= $cat === 'azkar' ? 'selected' : '' ?>>Azkar / الأذكار</option>
        <option value="history" <?= $cat === 'history' ? 'selected' : '' ?>>History / التاريخ</option>
      </select>
      <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-800 text-white text-sm font-bold">
        <i data-lucide="search" class="w-4 h-4 inline"></i>
      </button>
    </form>

    <div class="flex flex-wrap items-center gap-2 text-xs font-bold pt-1">
      <a href="?page=tools&tab=hadith" class="px-3.5 py-1.5 rounded-full bg-emerald-800 text-white hover:bg-emerald-900 transition flex items-center gap-1.5">
        <i data-lucide="scroll-text" class="w-3.5 h-3.5 text-amber-300"></i>
        <span><?= $lang === 'ar' ? 'موسوعة الحديث النبوي' : 'Hadith Encyclopedia' ?></span>
      </a>
      <a href="?page=tools&tab=fiqh" class="px-3.5 py-1.5 rounded-full bg-amber-500/15 text-amber-800 dark:text-amber-300 hover:bg-amber-500/25 transition flex items-center gap-1.5">
        <i data-lucide="book-open" class="w-3.5 h-3.5"></i>
        <span><?= $lang === 'ar' ? 'فقه العبادات المبسط' : 'Simplified Fiqh' ?></span>
      </a>
      <a href="?page=tools&tab=ruqyah" class="px-3.5 py-1.5 rounded-full bg-emerald-700/10 text-emerald-800 dark:text-emerald-300 hover:bg-emerald-700/20 transition flex items-center gap-1.5">
        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
        <span><?= $lang === 'ar' ? 'الرقية الشرعية والاستخارة' : 'Ruqyah & Istikhara' ?></span>
      </a>
    </div>
  </div>

  <!-- Books Grid -->
  <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
    <?php foreach ($books as $b):
      $title = $b['title_' . $lang] ?? $b['title_ar'];
      $author = $b['author_' . $lang] ?? $b['author_ar'];
      $desc = $b['description_' . $lang] ?? $b['description_ar'];
      $pages = $b['pages_ar'] ?? [$b['sample_text_' . $lang] ?? $b['sample_text_ar'] ?? ''];
    ?>
      <div class="noor-card p-5 flex flex-col justify-between space-y-4">
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-emerald-700 dark:text-emerald-300">
              <?= htmlspecialchars($b['cat_' . $lang] ?? $b['cat_ar'] ?? '') ?>
            </span>
            <span class="noor-badge-gold text-[10px] font-bold px-2.5 py-0.5 rounded-full">
              <?= count($pages) ?> <?= $lang === 'ar' ? 'صفحات' : 'pages' ?> • <?= htmlspecialchars($b['license_code'] ?? 'OPEN') ?>
            </span>
          </div>
          <h2 class="text-lg font-extrabold"><?= htmlspecialchars($title) ?></h2>
          <div class="text-xs opacity-75">
            <strong><?= htmlspecialchars(I18n::t('author')) ?>:</strong> <?= htmlspecialchars($author) ?>
          </div>
          <p class="text-sm opacity-80 leading-relaxed"><?= htmlspecialchars($desc) ?></p>
        </div>

        <div class="pt-3 border-t border-emerald-900/10 dark:border-white/10 space-y-2">
          <div class="text-[11px] opacity-70">
            <strong><?= htmlspecialchars(I18n::t('open_source')) ?>:</strong> <?= htmlspecialchars($b['source_name'] ?? '') ?>
          </div>
          <div class="flex items-center gap-2">
            <button onclick='BookFlipReader.open(<?= json_encode($title, JSON_UNESCAPED_UNICODE) ?>, <?= json_encode($author, JSON_UNESCAPED_UNICODE) ?>, <?= json_encode($pages, JSON_UNESCAPED_UNICODE) ?>)'
                    class="flex-1 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold flex items-center justify-center gap-1.5">
              <i data-lucide="book-open-check" class="w-4 h-4"></i>
              <span><?= htmlspecialchars(I18n::t('read_now')) ?></span>
            </button>
            <a href="<?= htmlspecialchars($b['source_url']) ?>" target="_blank" rel="noopener noreferrer"
               class="px-3 py-2.5 rounded-xl border border-emerald-800/25 text-xs font-bold hover:bg-emerald-800/10" title="<?= htmlspecialchars(I18n::t('open_source')) ?>">
              <i data-lucide="external-link" class="w-4 h-4"></i>
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Page-Flipping Book & PDF Reader Modal -->
<div id="book-reader-modal" class="hidden fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5">
  <div class="noor-card max-w-3xl w-full p-5 sm:p-7 space-y-4 max-h-[92vh] flex flex-col">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-emerald-900/10 dark:border-white/10 pb-3">
      <div>
        <h3 id="modal-book-title" class="text-xl font-extrabold"></h3>
        <p id="modal-book-author" class="text-xs opacity-70"></p>
      </div>
      <div class="flex items-center gap-1.5">
        <button onclick="BookFlipReader.font(-2)" class="px-2.5 py-1.5 rounded-xl bg-emerald-900/5 dark:bg-white/10 text-xs font-bold">-A</button>
        <button onclick="BookFlipReader.font(2)" class="px-2.5 py-1.5 rounded-xl bg-emerald-900/5 dark:bg-white/10 text-xs font-bold">+A</button>
        <button type="button" onclick="NoorApp.toggleSepia()" class="sepia-toggle-btn px-2.5 py-1.5 rounded-xl border border-amber-600/35 bg-[#F3E5C2]/40 text-amber-900 dark:text-amber-200 text-xs font-bold flex items-center gap-1">
          <i data-lucide="eye" class="w-3.5 h-3.5"></i>
          <span><?= $lang === 'ar' ? 'ورق دافئ' : 'Sepia' ?></span>
        </button>
        <button onclick="BookFlipReader.speak()" class="px-3 py-1.5 rounded-xl bg-emerald-700/10 text-emerald-800 dark:text-emerald-300 text-xs font-bold flex items-center gap-1">
          <i data-lucide="volume-2" class="w-4 h-4"></i>
          <span><?= $lang === 'ar' ? 'استماع' : 'Listen' ?></span>
        </button>
        <button onclick="BookFlipReader.exportPdf()" class="px-3 py-1.5 rounded-xl bg-amber-500/15 text-amber-800 dark:text-amber-300 text-xs font-bold flex items-center gap-1">
          <i data-lucide="file-down" class="w-4 h-4"></i>
          <span>PDF</span>
        </button>
        <button onclick="BookFlipReader.close()" class="p-2 rounded-xl hover:bg-emerald-900/10">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
    </div>

    <!-- Centered Book Page Surface -->
    <div id="book-page-surface" class="flex-1 overflow-y-auto p-6 sm:p-10 rounded-2xl border-4 border-double border-amber-500/45 bg-[#FAF8F1] dark:bg-[#0F1E19] transition-all duration-300 flex items-center justify-center" dir="rtl">
      <div class="max-w-xl w-full mx-auto text-center space-y-4">
        <div class="w-16 h-0.5 bg-amber-500/50 mx-auto"></div>
        <p id="modal-book-text" class="text-lg sm:text-xl leading-[2.3] font-quran whitespace-pre-line text-emerald-950 dark:text-amber-50"></p>
        <div class="w-16 h-0.5 bg-amber-500/50 mx-auto"></div>
      </div>
    </div>

    <!-- Page Flip Controls -->
    <div class="flex items-center justify-between pt-2">
      <button onclick="BookFlipReader.prev()" class="px-4 py-2 rounded-xl bg-emerald-900/10 dark:bg-white/10 text-xs font-bold flex items-center gap-1.5 hover:bg-emerald-800 hover:text-white transition">
        <i data-lucide="chevron-right" class="w-4 h-4 rtl:rotate-0 ltr:rotate-180"></i>
        <span><?= $lang === 'ar' ? 'الصفحة السابقة' : 'Previous' ?></span>
      </button>
      <span id="book-page-indicator" class="text-xs font-extrabold noor-badge-gold px-3 py-1 rounded-full">1 / 1</span>
      <button onclick="BookFlipReader.next()" class="px-4 py-2 rounded-xl bg-emerald-800 text-white text-xs font-bold flex items-center gap-1.5 hover:bg-emerald-900 transition">
        <span><?= $lang === 'ar' ? 'الصفحة التالية' : 'Next' ?></span>
        <i data-lucide="chevron-left" class="w-4 h-4 rtl:rotate-0 ltr:rotate-180"></i>
      </button>
    </div>
  </div>
</div>

<script>
window.BookFlipReader = (function () {
  let title = '';
  let author = '';
  let pages = [];
  let idx = 0;
  let fontSize = 20;

  function font(delta) {
    fontSize = Math.min(30, Math.max(15, fontSize + delta));
    const el = document.getElementById('modal-book-text');
    if (el) el.style.fontSize = fontSize + 'px';
  }

  function render() {
    const surface = document.getElementById('book-page-surface');
    if (surface) {
      surface.style.opacity = '0.3';
      surface.style.transform = 'scale(0.98)';
      setTimeout(() => {
        surface.style.opacity = '1';
        surface.style.transform = 'scale(1)';
      }, 150);
    }
    document.getElementById('modal-book-text').textContent = pages[idx] || '';
    document.getElementById('book-page-indicator').textContent = `${idx + 1} / ${pages.length}`;
  }

  function open(t, a, p) {
    title = t;
    author = a;
    pages = Array.isArray(p) && p.length ? p : [''];
    idx = 0;
    document.getElementById('modal-book-title').textContent = title;
    document.getElementById('modal-book-author').textContent = author;
    document.getElementById('book-reader-modal').classList.remove('hidden');
    render();
    if (window.lucide) window.lucide.createIcons();
  }

  function close() {
    if ('speechSynthesis' in window) window.speechSynthesis.cancel();
    document.getElementById('book-reader-modal').classList.add('hidden');
  }

  function next() { if (idx < pages.length - 1) { idx++; render(); } }
  function prev() { if (idx > 0) { idx--; render(); } }
  function speak() { NoorApp.speakText(pages[idx] || '', 'ar'); }

  function exportPdf() {
    const w = window.open('', '_blank');
    if (!w) return;
    const htmlPages = pages.map((p, i) => `<div style="page-break-after:always;padding:30px;border:2px double #C7A45B;margin-bottom:20px;border-radius:12px;"><h3>${title} - (${i + 1})</h3><p style="font-size:18px;line-height:2;white-space:pre-line;">${p}</p></div>`).join('');
    w.document.write(`<html dir="rtl" lang="ar"><head><title>${title}</title></head><body style="font-family:Amiri,Cairo,sans-serif;padding:24px;"><h1>${title}</h1><p><strong>${author}</strong></p>${htmlPages}<script>window.print();<\/script></body></html>`);
    w.document.close();
  }

  return { open, close, next, prev, speak, exportPdf, font };
})();
</script>
