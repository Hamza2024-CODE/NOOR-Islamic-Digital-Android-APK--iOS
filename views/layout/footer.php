<?php
use Noor\I18n;
use Noor\Icons;

$page = $_GET['page'] ?? 'home';
$lang = I18n::lang();
$creditText = $lang === 'fr'
  ? 'Conçu et développé par Hamza Aboubakr Esseddik'
  : ($lang === 'en'
      ? 'Designed and developed by Hamza Aboubakr Esseddik'
      : 'تم التصميم والتطوير من طرف حمزة أبو بكر الصديق');
?>
  </main>

  <!-- Refined Islamic Platform Footer -->
  <footer class="w-full px-3 sm:px-6 lg:px-8 mt-10 mb-6">
    <div class="noor-card overflow-hidden">
      <div class="p-6 md:p-8 bg-gradient-to-br from-[#0F3329] via-[#123D32] to-[#165C48] text-white">
        <div class="grid md:grid-cols-3 gap-6 items-center">
          <div class="flex items-center gap-3.5">
            <img src="./assets/icons/noor-logo.png" alt="NOOR" class="w-14 h-14 object-contain drop-shadow-md shrink-0">
            <div>
              <div class="text-lg font-extrabold tracking-wide text-amber-200"><?= htmlspecialchars(I18n::t('app_full_name')) ?></div>
              <p class="text-xs text-emerald-100/85 mt-0.5"><?= htmlspecialchars(I18n::t('tagline')) ?></p>
            </div>
          </div>

          <div class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-xs font-semibold text-emerald-100">
            <a href="?page=mushaf" class="hover:text-amber-300 transition"><?= htmlspecialchars(I18n::t('quran_title')) ?></a>
            <a href="?page=prayer" class="hover:text-amber-300 transition"><?= htmlspecialchars(I18n::t('nav_prayer')) ?></a>
            <a href="?page=azkar" class="hover:text-amber-300 transition"><?= htmlspecialchars(I18n::t('nav_azkar')) ?></a>
            <a href="?page=seerah" class="hover:text-amber-300 transition"><?= htmlspecialchars(I18n::t('nav_seerah')) ?></a>
            <a href="?page=library" class="hover:text-amber-300 transition"><?= htmlspecialchars(I18n::t('nav_library')) ?></a>
            <a href="?page=audio" class="hover:text-amber-300 transition"><?= htmlspecialchars(I18n::t('nav_audio')) ?></a>
          </div>

          <div class="flex flex-col md:items-end items-center gap-2 text-xs">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-amber-400/35 text-amber-200 font-bold">
              <i data-lucide="award" class="w-4 h-4 text-amber-300 shrink-0"></i>
              <span><?= htmlspecialchars($creditText) ?></span>
            </div>
            <a href="?page=admin" class="inline-flex items-center gap-1.5 text-emerald-200/80 hover:text-white transition text-[11px]">
              <i data-lucide="lock" class="w-3 h-3"></i>
              <span><?= htmlspecialchars(I18n::t('nav_admin')) ?></span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <!-- Centered Prayer Adhan Alert & Post-Adhan Dua Modal -->
  <div id="adhan-alert-modal" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-md flex items-center justify-center p-4">
    <div class="noor-starry-hero max-w-md w-full rounded-3xl p-6 sm:p-8 text-center border-2 border-amber-400/50 shadow-2xl space-y-5 relative">
      <button onclick="NoorApp.closeAdhanAlert()" aria-label="Close" class="absolute top-4 end-4 p-2 rounded-full bg-white/10 hover:bg-white/20 text-white">
        <i data-lucide="x" class="w-4 h-4"></i>
      </button>

      <div class="relative z-10 space-y-2">
        <img src="./assets/icons/noor-logo.png" alt="NOOR" class="w-16 h-16 mx-auto object-contain drop-shadow-lg">
        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-400/20 border border-amber-400/40 text-amber-200 text-xs font-bold">
          <i data-lucide="bell-ring" class="w-3.5 h-3.5"></i>
          <span><?= $lang === 'ar' ? 'تنبيه الصلاة والأذان' : 'Prayer Time Alert' ?></span>
        </div>
        <h3 id="adhan-modal-prayer" class="text-2xl font-extrabold text-white pt-1">حان الآن موعد الصلاة</h3>
        <div id="adhan-audio-blocked-msg" class="hidden text-[11px] text-amber-200 font-bold">
          <?= $lang === 'ar' ? 'المتصفح منع التشغيل التلقائي للصوت — اضغط أدناه لرفع الأذان' : 'Browser paused autoplay — tap below to play Adhan' ?>
        </div>
        <button type="button" onclick="NoorApp.replayAdhanAudio()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-emerald-950 text-xs font-extrabold shadow-lg transition">
          <i data-lucide="volume-2" class="w-4 h-4"></i>
          <span><?= $lang === 'ar' ? 'رفع / تشغيل الأذان' : 'Play Adhan Sound' ?></span>
        </button>
      </div>

      <!-- Post-Adhan Dua -->
      <div id="adhan-post-dua-box" class="relative z-10 p-4 rounded-2xl bg-white/10 border border-white/15 space-y-2 transition-all">
        <div class="text-xs font-bold text-amber-300"><?= $lang === 'ar' ? 'دعاء بعد الأذان' : 'Dua After Adhan' ?></div>
        <p class="font-quran text-lg sm:text-xl leading-loose text-amber-50" dir="rtl">
          اللَّهُمَّ رَبَّ هَذِهِ الدَّعْوَةِ التَّامَّةِ، وَالصَّلَاةِ الْقَائِمَةِ، آتِ مُحَمَّدًا الْوَسِيلَةَ وَالْفَضِيلَةَ، وَابْعَثْهُ مَقَامًا مَحْمُودًا الَّذِي وَعَدْتَهُ.
        </p>
        <button type="button"
                data-speak="اللَّهُمَّ رَبَّ هَذِهِ الدَّعْوَةِ التَّامَّةِ، وَالصَّلَاةِ الْقَائِمَةِ، آتِ مُحَمَّدًا الْوَسِيلَةَ وَالْفَضِيلَةَ، وَابْعَثْهُ مَقَامًا مَحْمُودًا الَّذِي وَعَدْتَهُ"
                onclick="NoorApp.speakText(this.dataset.speak, 'ar')"
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-amber-400 text-emerald-950 text-xs font-extrabold">
          <i data-lucide="volume-2" class="w-3.5 h-3.5"></i>
          <span><?= $lang === 'ar' ? 'قراءة الدعاء' : 'Recite Dua' ?></span>
        </button>
      </div>

      <button onclick="NoorApp.closeAdhanAlert()" class="relative z-10 w-full py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold">
        <?= $lang === 'ar' ? 'إغلاق' : 'Close' ?>
      </button>
    </div>
  </div>

  <!-- In-App Update Available Modal -->
  <div id="app-update-modal" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-md flex items-center justify-center p-4">
    <div class="noor-card max-w-md w-full p-6 space-y-4 border-2 border-amber-500/45 shadow-2xl text-center">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-800 text-amber-300 flex items-center justify-center shadow-lg">
        <i data-lucide="download-cloud" class="w-7 h-7"></i>
      </div>
      <div class="space-y-1">
        <div class="noor-badge-gold inline-block text-[11px] font-extrabold px-3 py-0.5 rounded-full" id="update-modal-version">v1.0.0</div>
        <h3 class="text-xl font-extrabold"><?= $lang === 'fr' ? 'Mise à jour disponible' : ($lang === 'en' ? 'New App Update Available' : 'يتوفر تحديث جديد للتطبيق') ?></h3>
        <p id="update-modal-notes" class="text-xs opacity-80 leading-relaxed pt-1"></p>
      </div>
      <div class="flex flex-col sm:flex-row gap-2.5 pt-2">
        <button type="button" onclick="NoorApp.openUpdateDownload()" class="flex-1 py-3 px-4 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-extrabold flex items-center justify-center gap-2 shadow">
          <i data-lucide="download" class="w-4 h-4"></i>
          <span><?= $lang === 'fr' ? 'Télécharger maintenant' : ($lang === 'en' ? 'Download Update' : 'تحميل التحديث الآن') ?></span>
        </button>
        <button type="button" onclick="NoorApp.closeUpdateModal()" class="py-3 px-4 rounded-xl bg-emerald-900/10 dark:bg-white/10 text-xs font-bold">
          <?= $lang === 'fr' ? 'Plus tard' : ($lang === 'en' ? 'Later' : 'لاحقاً') ?>
        </button>
      </div>
    </div>
  </div>

  <!-- Global Persistent Audio Player -->
  <div id="global-audio-bar" class="hidden fixed bottom-24 lg:bottom-4 inset-x-3 sm:inset-x-4 max-w-3xl mx-auto z-50 rounded-2xl bg-[#123D32] text-white shadow-2xl border border-amber-500/30 p-3" style="margin-bottom: env(safe-area-inset-bottom, 0px);">
    <div class="w-full bg-white/15 h-1 rounded-full mb-2 overflow-hidden">
      <div id="audio-progress" class="bg-amber-400 h-1 w-0 transition-all"></div>
    </div>
    <div class="flex items-center justify-between gap-2.5">
      <div class="min-w-0">
        <div id="audio-title" class="font-bold text-sm truncate">NOOR Audio</div>
        <div id="audio-speaker" class="text-xs text-emerald-200 truncate"></div>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <select onchange="NoorApp.setSpeed(this.value)" class="bg-white/10 text-xs rounded-lg px-2 py-1 border border-white/15">
          <option value="0.75">0.75x</option>
          <option value="1" selected>1x</option>
          <option value="1.25">1.25x</option>
          <option value="1.5">1.5x</option>
        </select>
        <button id="audio-repeat-btn" onclick="NoorApp.toggleRepeat()" class="p-2 rounded-xl hover:bg-white/10" title="Repeat">
          <i data-lucide="repeat" class="w-4 h-4"></i>
        </button>
        <button id="audio-play-btn" onclick="NoorApp.togglePlay()" class="w-10 h-10 rounded-full bg-amber-500 text-emerald-950 flex items-center justify-center font-bold">
          <i data-lucide="play" class="w-5 h-5"></i>
        </button>
        <button type="button" onclick="NoorApp.closeAudioPlayer()" aria-label="Close audio player" class="p-2 rounded-xl bg-white/10 hover:bg-rose-500/80 text-white transition" title="<?= $lang === 'ar' ? 'إغلاق المشغل' : 'Close player' ?>">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
      </div>
    </div>
  </div>

  <!-- Mobile More Drawer (Glassmorphic Popover for Seerah, Library, Audio, Mushaf) -->
  <div id="mobile-more-drawer" class="hidden lg:hidden fixed bottom-24 inset-x-3 sm:inset-x-4 max-h-[65vh] overflow-y-auto z-50 noor-glass-pill !rounded-3xl p-4 text-white">
    <div class="grid grid-cols-2 gap-2.5 text-xs font-bold">
      <a href="?page=mushaf" class="noor-pill-item <?= $page === 'mushaf' ? 'active' : '' ?> p-3 flex items-center gap-2.5">
        <?= Icons::svg('mushaf', 'w-5 h-5 text-amber-300') ?>
        <span><?= htmlspecialchars(I18n::t('quran_title')) ?></span>
      </a>
      <a href="?page=seerah" class="noor-pill-item <?= $page === 'seerah' ? 'active' : '' ?> p-3 flex items-center gap-2.5">
        <?= Icons::svg('seerah', 'w-5 h-5 text-amber-300') ?>
        <span><?= htmlspecialchars(I18n::t('nav_seerah')) ?></span>
      </a>
      <a href="?page=library" class="noor-pill-item <?= $page === 'library' ? 'active' : '' ?> p-3 flex items-center gap-2.5">
        <?= Icons::svg('library', 'w-5 h-5 text-amber-300') ?>
        <span><?= htmlspecialchars(I18n::t('nav_library')) ?></span>
      </a>
      <a href="?page=audio" class="noor-pill-item <?= $page === 'audio' ? 'active' : '' ?> p-3 flex items-center gap-2.5">
        <?= Icons::svg('audio', 'w-5 h-5 text-amber-300') ?>
        <span><?= htmlspecialchars(I18n::t('nav_audio')) ?></span>
      </a>
      <a href="?page=tools" class="noor-pill-item <?= $page === 'tools' ? 'active' : '' ?> p-3 flex items-center gap-2.5">
        <?= Icons::svg('seerah', 'w-5 h-5 text-amber-300') ?>
        <span><?= htmlspecialchars(I18n::t('nav_tools')) ?></span>
      </a>
      <a href="?page=tools&tab=cards" class="noor-pill-item p-3 flex items-center gap-2.5">
        <?= Icons::svg('azkar', 'w-5 h-5 text-amber-300') ?>
        <span><?= $lang === 'fr' ? 'Cartes Daawa' : ($lang === 'en' ? 'Dawah Cards' : 'بطاقات دعوية') ?></span>
      </a>
      <a href="?page=academy" class="noor-pill-item <?= $page === 'academy' ? 'active' : '' ?> p-3 flex items-center gap-2.5">
        <?= Icons::svg('quran', 'w-5 h-5 text-amber-300') ?>
        <span><?= htmlspecialchars(I18n::t('nav_academy')) ?></span>
      </a>
      <a href="?page=community" class="noor-pill-item <?= $page === 'community' ? 'active' : '' ?> p-3 flex items-center gap-2.5">
        <?= Icons::svg('prayer', 'w-5 h-5 text-amber-300') ?>
        <span><?= htmlspecialchars(I18n::t('nav_community')) ?></span>
      </a>
      <a href="?page=tv" target="_blank" class="noor-pill-item <?= $page === 'tv' ? 'active' : '' ?> p-3 flex items-center gap-2.5">
        <?= Icons::svg('home', 'w-5 h-5 text-amber-300') ?>
        <span><?= htmlspecialchars(I18n::t('nav_tv')) ?></span>
      </a>
      <a href="?page=settings" class="noor-pill-item <?= $page === 'settings' ? 'active' : '' ?> p-3 flex items-center gap-2.5">
        <?= Icons::svg('settings', 'w-5 h-5 text-amber-300') ?>
        <span><?= htmlspecialchars(I18n::t('nav_settings')) ?></span>
      </a>
    </div>
  </div>

  <!-- Mobile Floating Glassmorphic Pill Bottom Navigation (Exact Reference Style) -->
  <nav class="lg:hidden fixed bottom-2.5 sm:bottom-3 inset-x-2.5 sm:inset-x-4 z-40" style="padding-bottom: env(safe-area-inset-bottom, 0px);">
    <div class="max-w-lg mx-auto noor-glass-pill px-2.5 py-2 flex items-center justify-between gap-1">
      <?php
      $mobilePillItems = [
        'home' => ['nav_home', 'home'],
        'quran' => ['nav_quran', 'mushaf'],
        'prayer' => ['nav_prayer', 'prayer'],
        'azkar' => ['nav_azkar', 'azkar'],
      ];
      foreach ($mobilePillItems as $slug => [$labelKey, $iconName]):
        $isActive = $page === $slug;
      ?>
        <a href="?page=<?= $slug ?>"
           class="noor-pill-item <?= $isActive ? 'active px-4 py-2.5' : 'p-2.5' ?> flex items-center gap-2 text-xs font-bold">
          <?= Icons::svg($iconName, 'w-5 h-5') ?>
          <?php if ($isActive): ?>
            <span><?= htmlspecialchars(I18n::t($labelKey)) ?></span>
          <?php endif; ?>
        </a>
      <?php endforeach; ?>

      <button type="button"
              onclick="document.getElementById('mobile-more-drawer').classList.toggle('hidden')"
              aria-label="More"
              class="noor-pill-item <?= in_array($page, ['mushaf','seerah','library','audio','tools','academy','community','settings'], true) ? 'active px-4 py-2.5' : 'p-2.5' ?> flex items-center gap-2 text-xs font-bold">
        <?= Icons::svg('more', 'w-5 h-5') ?>
        <?php if (in_array($page, ['mushaf','seerah','library','audio','tools','academy','community','settings'], true)): ?>
          <span><?= $lang === 'ar' ? 'المزيد' : 'More' ?></span>
        <?php endif; ?>
      </button>
    </div>
  </nav>

  <script src="./assets/js/capacitor-bridge.js"></script>
  <script src="./assets/js/app.js"></script>
</body>
</html>
