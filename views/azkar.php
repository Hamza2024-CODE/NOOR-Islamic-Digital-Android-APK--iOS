<?php
use Noor\I18n;
use Noor\Repository;

$lang = I18n::lang();
$selectedCat = $_GET['category'] ?? 'morning';
$categories = Repository::getAzkarCategories();
$items = Repository::getAzkarItems($selectedCat);
?>

<div class="space-y-6">
  <!-- Starry Azkar Hero -->
  <section class="noor-starry-hero rounded-3xl p-5 sm:p-7 shadow-xl">
    <div class="relative z-10 space-y-4">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-amber-200 text-xs font-semibold mb-2">
            <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
            <span><?= $lang === 'ar' ? 'حصن المسلم — موثقة بالأسانيد' : 'Authentic Quran & Sunnah' ?></span>
          </div>
          <h1 class="text-2xl sm:text-3xl font-extrabold"><?= htmlspecialchars(I18n::t('azkar_title')) ?></h1>
          <p class="text-xs sm:text-sm text-emerald-100 mt-1"><?= htmlspecialchars(I18n::t('azkar_subtitle')) ?></p>
        </div>
      </div>

      <!-- Category Pills with Icons -->
      <div class="flex flex-wrap gap-2 pt-2">
        <?php foreach ($categories as $cat):
          $active = $cat['slug'] === $selectedCat
            ? 'bg-amber-400 text-emerald-950 font-extrabold shadow'
            : 'bg-white/10 text-white hover:bg-white/20';
        ?>
          <a href="?page=azkar&category=<?= htmlspecialchars($cat['slug']) ?>" class="px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 transition <?= $active ?>">
            <i data-lucide="<?= htmlspecialchars($cat['icon'] ?? 'sparkles') ?>" class="w-4 h-4"></i>
            <span><?= htmlspecialchars($cat['title_' . $lang] ?? $cat['title_ar']) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Azkar Cards -->
  <div class="grid md:grid-cols-2 gap-5">
    <?php foreach ($items as $item):
      $target = (int)$item['repeat_count'];
      $ref = $item['reference_' . $lang] ?? $item['reference_ar'];
    ?>
      <div data-azkar-cat="<?= htmlspecialchars($item['category_slug'] ?? '') ?>" class="noor-card p-5 sm:p-6 flex flex-col justify-between space-y-4 border-s-4 border-s-amber-500">
        <div class="space-y-3">
          <div class="flex items-center justify-between gap-2">
            <span class="noor-badge-gold text-[11px] font-bold px-3 py-1 rounded-full">
              <?= htmlspecialchars($item['hadith_grade'] ?? 'Sahih') ?> • <?= htmlspecialchars($ref) ?>
            </span>
            <button onclick="NoorApp.resetZikr(<?= (int)$item['id'] ?>, <?= $target ?>)" class="text-xs opacity-65 hover:opacity-100 flex items-center gap-1">
              <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
              <span><?= htmlspecialchars(I18n::t('reset')) ?></span>
            </button>
          </div>

          <p class="font-quran text-2xl sm:text-3xl leading-[2.5] text-emerald-950 dark:text-amber-50" dir="rtl">
            <?= htmlspecialchars($item['text_ar']) ?>
          </p>

          <?php if ($lang !== 'ar'): ?>
            <p class="text-sm opacity-85 leading-relaxed">
              <?= htmlspecialchars($lang === 'fr' ? $item['translation_fr'] : $item['translation_en']) ?>
            </p>
          <?php endif; ?>
        </div>

        <div class="pt-3 border-t border-emerald-900/10 dark:border-white/10 flex flex-wrap items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <button id="zikr-btn-<?= (int)$item['id'] ?>"
                    onclick="NoorApp.incrementZikr(<?= (int)$item['id'] ?>, <?= $target ?>)"
                    class="px-4 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white transition font-bold text-xs flex items-center gap-2 active:scale-95">
              <i data-lucide="fingerprint" class="w-4 h-4"></i>
              <span><?= htmlspecialchars(I18n::t('tasbih_counter')) ?></span>
            </button>
            <button type="button"
                    data-speak="<?= htmlspecialchars($item['text_ar'], ENT_QUOTES) ?>"
                    onclick="NoorApp.speakText(this.dataset.speak, 'ar')"
                    class="px-3.5 py-2.5 rounded-xl bg-emerald-700/10 text-emerald-800 dark:text-emerald-300 hover:bg-emerald-700 hover:text-white transition font-bold text-xs flex items-center gap-1.5">
              <i data-lucide="volume-2" class="w-4 h-4"></i>
              <span><?= $lang === 'fr' ? 'Écouter' : ($lang === 'en' ? 'Listen' : 'استماع') ?></span>
            </button>
            <button type="button"
                    data-share="<?= htmlspecialchars($item['text_ar'], ENT_QUOTES) ?>"
                    onclick="NoorApp.shareText('whatsapp', this.dataset.share)"
                    class="p-2.5 rounded-xl bg-emerald-600/10 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-600 hover:text-white transition"
                    title="<?= $lang === 'ar' ? 'مشاركة عبر واتساب' : 'Share on WhatsApp' ?>">
              <i data-lucide="share-2" class="w-4 h-4"></i>
            </button>
            <button type="button"
                    data-share="<?= htmlspecialchars($item['text_ar'], ENT_QUOTES) ?>"
                    onclick="NoorApp.shareText('copy', this.dataset.share)"
                    class="p-2.5 rounded-xl bg-amber-500/10 text-amber-700 dark:text-amber-300 hover:bg-amber-500 hover:text-emerald-950 transition"
                    title="<?= $lang === 'ar' ? 'نسخ الذكر' : 'Copy' ?>">
              <i data-lucide="copy" class="w-4 h-4"></i>
            </button>
          </div>
          <div id="zikr-count-<?= (int)$item['id'] ?>" data-zikr-init="<?= (int)$item['id'] ?>" data-zikr-target="<?= $target ?>" class="text-base font-extrabold font-mono text-emerald-800 dark:text-amber-300">
            0 / <?= $target ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const today = new Date().toISOString().slice(0, 10);
  document.querySelectorAll('[data-zikr-init]').forEach((el) => {
    const id = el.dataset.zikrInit;
    const target = Number(el.dataset.zikrTarget);
    const saved = Number(localStorage.getItem(`noor_zikr_${today}_${id}`) || 0);
    el.textContent = `${saved} / ${target}`;
  });
});
</script>
