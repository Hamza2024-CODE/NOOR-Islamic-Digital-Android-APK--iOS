<?php
use Noor\I18n;
use Noor\Repository;

$lang = I18n::lang();
$seerah = Repository::getSeerahSections();
$books = array_slice(Repository::getLibraryBooks(), 0, 3);
$tracks = Repository::getAudioTracks();
$azkarAll = Repository::getAzkarItems();
$featuredSeerah = $seerah[0] ?? null;
$featuredTrack = $tracks[0] ?? null;

$greeting = $lang === 'fr' ? 'As-salamou alaykoum' : ($lang === 'en' ? 'As-salamu alaykum' : 'السلام عليكم ورحمة الله');
$lastReadLabel = $lang === 'fr' ? 'Dernière lecture' : ($lang === 'en' ? 'Last Read' : 'آخر قراءة');
$continueLabel = $lang === 'fr' ? 'Continuer' : ($lang === 'en' ? 'Continue' : 'متابعة');
$trackerLabel = $lang === 'fr' ? 'Suivi des prières' : ($lang === 'en' ? 'Prayer Tracker' : 'متابعة الصلوات اليومية');
?>

<div class="space-y-5 lg:space-y-6">
  <!-- Top Grid: Starry Hero + 5 Atmospheric Prayer Circles (Full width on Mobile, 12-col split on Desktop/TV) -->
  <div class="grid lg:grid-cols-12 gap-5 items-stretch">
    <!-- Starry Night Hero -->
    <section class="lg:col-span-7 noor-starry-hero rounded-3xl p-5 sm:p-7 shadow-xl flex flex-col justify-between">
      <div class="relative z-10 flex items-start justify-between gap-4">
        <div>
          <p class="text-xs sm:text-sm text-emerald-200 font-semibold"><?= htmlspecialchars($greeting) ?></p>
          <h1 class="text-xl sm:text-2xl md:text-3xl font-extrabold mt-0.5"><?= htmlspecialchars(I18n::t('app_full_name')) ?></h1>
          <div class="inline-flex items-center gap-2 mt-2 px-3 py-1 rounded-full bg-white/10 text-amber-200 text-xs font-semibold">
            <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
            <span id="current-city-label">Makkah</span>
            <span>•</span>
            <span id="hijri-date-display"><?= date('d M Y') ?></span>
          </div>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center shrink-0">
          <i data-lucide="moon-star" class="w-6 h-6 text-amber-300"></i>
        </div>
      </div>

      <!-- Large Crisp Digital Clock & Next Prayer -->
      <div class="relative z-10 my-5 flex flex-wrap items-end justify-between gap-4">
        <div>
          <div id="live-clock" class="text-3xl sm:text-5xl xl:text-6xl font-extrabold tracking-tight font-mono leading-none">
            <?= date('H:i') ?>
          </div>
          <div class="text-xs text-emerald-200 mt-1.5"><?= htmlspecialchars(I18n::t('tagline')) ?></div>
        </div>
        <div class="bg-white/10 backdrop-blur-md rounded-2xl px-4 py-2.5 border border-white/15 text-end">
          <div class="text-[11px] text-emerald-200"><?= htmlspecialchars(I18n::t('next_prayer')) ?></div>
          <div class="flex items-baseline gap-2.5">
            <span id="next-prayer-name" class="text-lg font-extrabold text-amber-300"><?= htmlspecialchars(I18n::t('dhuhr')) ?></span>
            <span id="next-prayer-time" class="text-xs text-white/80">--:--</span>
          </div>
          <div id="next-prayer-countdown" class="text-sm font-mono font-bold text-white/95">--:--:--</div>
          <button type="button" id="home-adhan-arm-btn" onclick="NoorApp.enableAutoAdhan()"
                  class="mt-2 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-400 text-emerald-950 border border-amber-300 text-[11px] font-extrabold hover:bg-amber-300 transition">
            <i data-lucide="bell-ring" class="w-3.5 h-3.5"></i>
            <span><?= $lang === 'ar' ? 'تفعيل صوت الأذان التلقائي' : 'Arm Auto-Adhan Sound' ?></span>
          </button>
        </div>
      </div>

      <!-- 5 Atmospheric Prayer Circles -->
      <div class="relative z-10 pt-4 border-t border-white/15 grid grid-cols-5 gap-1 sm:gap-2 text-center">
        <?php
        $prayerCircles = [
          'Fajr' => ['fajr', 'sky-fajr', 'sunrise'],
          'Dhuhr' => ['dhuhr', 'sky-dhuhr', 'sun'],
          'Asr' => ['asr', 'sky-asr', 'sun-medium'],
          'Maghrib' => ['maghrib', 'sky-maghrib', 'sunset'],
          'Isha' => ['isha', 'sky-isha', 'moon'],
        ];
        foreach ($prayerCircles as $pKey => [$tKey, $skyCls, $icon]):
        ?>
          <div class="flex flex-col items-center gap-1.5">
            <span class="text-[11px] font-semibold text-emerald-100"><?= htmlspecialchars(I18n::t($tKey)) ?></span>
            <div class="sky-circle <?= $skyCls ?>">
              <i data-lucide="<?= $icon ?>" class="w-4 h-4"></i>
            </div>
            <span data-prayer-time="<?= $pKey ?>" class="text-xs font-bold font-mono">--:--</span>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Right Column on Desktop/TV: Last Read Emerald Card + Prayer Tracker -->
    <div class="lg:col-span-5 flex flex-col gap-5">
      <!-- Last Read Quran Banner -->
      <div class="noor-last-read rounded-3xl p-5 sm:p-6 shadow-lg flex items-center justify-between gap-4">
        <div class="space-y-2 relative z-10">
          <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full bg-white/15 text-amber-200">
            <i data-lucide="book-open" class="w-3.5 h-3.5"></i>
            <span><?= htmlspecialchars($lastReadLabel) ?></span>
          </span>
          <div id="home-last-surah" class="font-quran text-2xl sm:text-3xl font-bold text-white">سورة الفاتحة</div>
          <div class="text-xs text-emerald-100" id="home-last-ayah">Ayah 1</div>
          <a href="?page=mushaf" class="inline-flex items-center gap-2 mt-1 px-4 py-2 rounded-full bg-white text-emerald-950 font-extrabold text-xs hover:bg-amber-100 transition shadow">
            <span><?= htmlspecialchars($continueLabel) ?></span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5 rtl:rotate-180"></i>
          </a>
        </div>
        <!-- Clean Vector Open Quran Illustration -->
        <svg viewBox="0 0 120 100" class="w-28 h-24 shrink-0 drop-shadow-md" aria-hidden="true">
          <path d="M18 72 L60 88 L102 72 L96 84 L60 96 L24 84 Z" fill="#C7A45B"/>
          <path d="M12 28 C28 22, 46 24, 60 34 C74 24, 92 22, 108 28 L104 70 C88 64, 72 66, 60 76 C48 66, 32 64, 16 70 Z" fill="#F7F6F0" stroke="#C7A45B" stroke-width="2.5"/>
          <line x1="60" y1="34" x2="60" y2="76" stroke="#C7A45B" stroke-width="2"/>
          <line x1="25" y1="42" x2="50" y2="45" stroke="#167D60" stroke-width="2" stroke-linecap="round" opacity="0.5"/>
          <line x1="25" y1="52" x2="50" y2="55" stroke="#167D60" stroke-width="2" stroke-linecap="round" opacity="0.5"/>
          <line x1="70" y1="45" x2="95" y2="42" stroke="#167D60" stroke-width="2" stroke-linecap="round" opacity="0.5"/>
          <line x1="70" y1="55" x2="95" y2="52" stroke="#167D60" stroke-width="2" stroke-linecap="round" opacity="0.5"/>
        </svg>
      </div>

      <!-- Daily Prayer Tracker -->
      <div class="noor-card p-5 flex-1 flex flex-col justify-center">
        <div class="flex items-center justify-between mb-3">
          <h2 class="font-extrabold text-sm flex items-center gap-2">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-700 dark:text-emerald-300"></i>
            <span><?= htmlspecialchars($trackerLabel) ?></span>
          </h2>
          <span id="prayer-tracker-summary" class="text-xs font-bold text-emerald-700 dark:text-amber-300">0 / 5</span>
        </div>
        <div class="grid grid-cols-5 gap-2 text-center">
          <?php foreach (['Fajr' => 'fajr', 'Dhuhr' => 'dhuhr', 'Asr' => 'asr', 'Maghrib' => 'maghrib', 'Isha' => 'isha'] as $pKey => $tKey): ?>
            <button onclick="PrayerTracker.toggle('<?= $pKey ?>')" id="tracker-btn-<?= $pKey ?>"
                    class="py-2.5 px-1 rounded-2xl border border-emerald-900/10 dark:border-white/10 hover:border-emerald-600/40 transition flex flex-col items-center gap-1.5">
              <span class="w-6 h-6 rounded-full border-2 border-emerald-700/40 flex items-center justify-center tracker-dot">
                <i data-lucide="check" class="w-3.5 h-3.5 hidden"></i>
              </span>
              <span class="text-[11px] font-bold"><?= htmlspecialchars(I18n::t($tKey)) ?></span>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- 8-Tile Clean Icon Grid (4x2 on Mobile, 8x1 on Desktop/TV) -->
  <section class="noor-card p-4 sm:p-5">
    <div class="grid grid-cols-4 lg:grid-cols-8 gap-3 text-center">
      <?php
      $tiles = [
        ['quran', 'nav_quran', 'book-open'],
        ['azkar', 'nav_azkar', 'sparkles'],
        ['prayer', 'qibla_direction', 'compass'],
        ['azkar&category=after-prayer', 'tasbih_counter', 'fingerprint'],
        ['seerah', 'nav_seerah', 'landmark'],
        ['library', 'nav_library', 'library'],
        ['audio', 'nav_audio', 'headphones'],
        ['prayer', 'nav_prayer', 'clock'],
      ];
      foreach ($tiles as [$slug, $labelKey, $icon]):
      ?>
        <a href="?page=<?= $slug ?>" class="group flex flex-col items-center gap-2 p-2 rounded-2xl hover:bg-emerald-900/5 dark:hover:bg-white/5 transition">
          <div class="w-12 h-12 rounded-2xl bg-emerald-800/10 dark:bg-emerald-400/10 text-emerald-800 dark:text-emerald-300 group-hover:bg-emerald-800 group-hover:text-white transition flex items-center justify-center">
            <i data-lucide="<?= $icon ?>" class="w-5 h-5"></i>
          </div>
          <span class="text-xs font-bold leading-tight line-clamp-1"><?= htmlspecialchars(I18n::t($labelKey)) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
    <div class="mt-3 pt-3 border-t border-emerald-900/10 dark:border-white/10 flex flex-wrap items-center justify-center gap-2 text-xs font-bold">
      <a href="?page=tools&tab=manasik" class="px-3 py-1.5 rounded-full bg-emerald-800/10 dark:bg-white/10 hover:bg-emerald-800 hover:text-white transition"><?= $lang === 'ar' ? 'دليل العمرة والحج' : 'Umrah & Hajj' ?></a>
      <a href="?page=tools&tab=ruqyah" class="px-3 py-1.5 rounded-full bg-amber-500/15 text-amber-800 dark:text-amber-300 hover:bg-amber-500 hover:text-emerald-950 transition"><?= $lang === 'ar' ? 'الرقية الشرعية والاستخارة' : 'Ruqyah & Istikhara' ?></a>
      <a href="?page=tools&tab=fiqh" class="px-3 py-1.5 rounded-full bg-emerald-800/10 dark:bg-white/10 hover:bg-emerald-800 hover:text-white transition"><?= $lang === 'ar' ? 'فقه العبادات المبسط' : 'Simplified Fiqh' ?></a>
      <a href="?page=tools&tab=hadith" class="px-3 py-1.5 rounded-full bg-emerald-800/10 dark:bg-white/10 hover:bg-emerald-800 hover:text-white transition"><?= $lang === 'ar' ? 'موسوعة الحديث' : 'Hadith Encyclopedia' ?></a>
      <a href="?page=academy&tab=tasmee" class="px-3 py-1.5 rounded-full bg-emerald-800 text-white hover:bg-emerald-900 transition"><?= $lang === 'ar' ? 'التسميع الصوتي للحفظ' : 'Voice Tasmee' ?></a>
      <a href="?page=community" class="px-3 py-1.5 rounded-full bg-emerald-800/10 dark:bg-white/10 hover:bg-emerald-800 hover:text-white transition"><?= $lang === 'ar' ? 'أقرب المساجد والأسرة' : 'Mosques & Family' ?></a>
    </div>
  </section>

  <!-- Animated & Interactive Azkar / Duas Carousel + Daily Audio & Seerah (Balanced Desktop/TV Grid) -->
  <div class="grid lg:grid-cols-12 gap-5">
    <section class="lg:col-span-7 noor-card p-5 md:p-6 relative overflow-hidden border-s-4 border-s-amber-500">
      <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div class="flex items-center gap-2.5">
          <div class="w-9 h-9 rounded-xl bg-amber-500/15 text-amber-700 dark:text-amber-300 flex items-center justify-center">
            <i data-lucide="sparkles" class="w-5 h-5"></i>
          </div>
          <div>
            <h2 class="font-extrabold text-base md:text-lg">
              <?= $lang === 'fr' ? 'Invocations & Azkar en direct' : ($lang === 'en' ? 'Live Animated Azkar & Duas' : 'أذكار وأدعية متحركة ومقروءة') ?>
            </h2>
            <p class="text-xs opacity-70">
              <?= $lang === 'fr' ? 'Lisez et comptez directement sans quitter la page' : ($lang === 'en' ? 'Read and count effortlessly right on the homepage' : 'اقرأ وسبّح مباشرة براحة تامة دون مغادرة الصفحة الرئيسية') ?>
            </p>
          </div>
        </div>

        <div class="flex items-center gap-1.5">
          <button onclick="HomeAzkar.prev()" aria-label="Previous" class="p-2 rounded-xl bg-emerald-900/5 dark:bg-white/10 hover:bg-emerald-900/15 transition">
            <i data-lucide="chevron-right" class="w-4 h-4 rtl:rotate-0 ltr:rotate-180"></i>
          </button>
          <button id="azkar-autoplay-btn" onclick="HomeAzkar.toggleAuto()" aria-label="Toggle autoplay" class="p-2 rounded-xl bg-emerald-900/5 dark:bg-white/10 hover:bg-emerald-900/15 transition">
            <i data-lucide="pause" class="w-4 h-4"></i>
          </button>
          <button onclick="HomeAzkar.next()" aria-label="Next" class="p-2 rounded-xl bg-emerald-900/5 dark:bg-white/10 hover:bg-emerald-900/15 transition">
            <i data-lucide="chevron-left" class="w-4 h-4 rtl:rotate-0 ltr:rotate-180"></i>
          </button>
        </div>
      </div>

      <div id="home-azkar-stage" class="transition-all duration-500 ease-out space-y-3 min-h-[135px]">
        <p id="home-azkar-ar" class="font-quran text-xl sm:text-2xl md:text-3xl leading-loose text-emerald-950 dark:text-amber-100" dir="rtl"></p>
        <p id="home-azkar-trans" class="text-sm opacity-80 leading-relaxed"></p>
        <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-emerald-900/10 dark:border-white/10">
          <span id="home-azkar-ref" class="noor-badge-gold text-xs font-bold px-3 py-1 rounded-full"></span>
          <div class="flex items-center gap-2">
            <button onclick="HomeAzkar.speak()" class="px-3 py-2 rounded-xl bg-emerald-700/10 text-emerald-800 dark:text-emerald-300 hover:bg-emerald-700 hover:text-white text-xs font-bold flex items-center gap-1.5 transition">
              <i data-lucide="volume-2" class="w-4 h-4"></i>
              <span><?= $lang === 'fr' ? 'Écouter' : ($lang === 'en' ? 'Listen' : 'استماع') ?></span>
            </button>
            <button onclick="HomeAzkar.tap()" class="px-4 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold flex items-center gap-1.5 transition active:scale-95">
              <i data-lucide="fingerprint" class="w-4 h-4"></i>
              <span id="home-azkar-counter">0 / 1</span>
            </button>
            <a href="?page=azkar" class="px-3 py-2 rounded-xl border border-emerald-800/20 text-xs font-bold hover:bg-emerald-800/10 flex items-center gap-1">
              <span><?= htmlspecialchars(I18n::t('nav_azkar')) ?></span>
              <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Featured Seerah + Listening -->
    <div class="lg:col-span-5 flex flex-col gap-5">
      <?php if ($featuredSeerah): ?>
        <div class="noor-card p-5 flex-1 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-2">
              <span class="text-xs font-bold text-emerald-700 dark:text-emerald-300 flex items-center gap-1.5">
                <i data-lucide="landmark" class="w-4 h-4"></i>
                <?= htmlspecialchars(I18n::t('featured_seerah')) ?>
              </span>
              <span class="text-xs opacity-65"><?= htmlspecialchars($featuredSeerah['period_years'] ?? '') ?></span>
            </div>
            <h3 class="text-lg font-extrabold mb-1.5"><?= htmlspecialchars($featuredSeerah['title_' . $lang] ?? $featuredSeerah['title_ar']) ?></h3>
            <p class="text-sm opacity-80 leading-relaxed"><?= htmlspecialchars($featuredSeerah['summary_' . $lang] ?? $featuredSeerah['summary_ar']) ?></p>
          </div>
          <div class="mt-4 pt-3 border-t border-emerald-900/10 dark:border-white/10 flex items-center justify-between">
            <a href="?page=seerah" class="text-xs font-bold text-emerald-700 dark:text-emerald-300 hover:underline inline-flex items-center gap-1">
              <span><?= htmlspecialchars(I18n::t('read_now')) ?></span>
              <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
            </a>
            <?php if ($featuredTrack): ?>
              <button onclick="NoorApp.playTrack('<?= htmlspecialchars($featuredTrack['audio_url']) ?>', '<?= htmlspecialchars($featuredTrack['title_' . $lang] ?? $featuredTrack['title_ar']) ?>', '<?= htmlspecialchars($featuredTrack['speaker_' . $lang] ?? $featuredTrack['speaker_ar']) ?>')"
                      class="px-3 py-1.5 rounded-xl bg-emerald-800 text-white text-xs font-bold flex items-center gap-1.5">
                <i data-lucide="play" class="w-3.5 h-3.5"></i>
                <span><?= htmlspecialchars(I18n::t('daily_listening')) ?></span>
              </button>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>

      <div class="noor-card p-5">
        <div class="flex items-center justify-between mb-3">
          <h3 class="font-bold text-sm flex items-center gap-2">
            <i data-lucide="library" class="w-4 h-4 text-emerald-700 dark:text-emerald-300"></i>
            <span><?= htmlspecialchars(I18n::t('recent_books')) ?></span>
          </h3>
          <a href="?page=library" class="text-xs font-bold text-emerald-700 dark:text-emerald-300 hover:underline"><?= htmlspecialchars(I18n::t('nav_library')) ?></a>
        </div>
        <div class="grid sm:grid-cols-3 lg:grid-cols-1 gap-2">
          <?php foreach ($books as $b): ?>
            <a href="?page=library" class="block p-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/5 hover:bg-emerald-900/10 transition">
              <div class="flex items-center justify-between gap-2">
                <div class="font-bold text-xs truncate"><?= htmlspecialchars($b['title_' . $lang] ?? $b['title_ar']) ?></div>
                <span class="text-[10px] px-2 py-0.5 rounded-full noor-badge-gold shrink-0"><?= htmlspecialchars($b['license_code'] ?? 'OPEN') ?></span>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Web-Only Mobile App Download Section (Auto-hidden inside APK / iOS App) -->
  <?php
  $apkLocal = file_exists(__DIR__ . '/../downloads/noor-android.apk');
  $ipaLocal = file_exists(__DIR__ . '/../downloads/noor-ios.ipa');
  $apkHref = $apkLocal ? './downloads/noor-android.apk' : 'https://github.com/Hamza2024-CODE/NOOR-Islamic-Digital-Android-APK--iOS/releases';
  $ipaHref = $ipaLocal ? './downloads/noor-ios.ipa' : 'https://github.com/Hamza2024-CODE/NOOR-Islamic-Digital-Android-APK--iOS/releases';
  ?>
  <section class="web-only-download-banner noor-starry-hero rounded-3xl p-5 sm:p-7 shadow-xl">
    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
      <div class="space-y-2">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-400/20 border border-amber-300/35 text-amber-200 text-xs font-bold">
          <i data-lucide="smartphone" class="w-4 h-4"></i>
          <span><?= $lang === 'fr' ? 'Application Mobile Officielle' : ($lang === 'en' ? 'Official Mobile App' : 'تطبيق الهاتف الرسمي (Android & iOS)') ?></span>
        </div>
        <h2 class="text-xl sm:text-2xl font-extrabold text-white">
          <?= $lang === 'fr' ? 'Téléchargez l\'application NOOR sur votre téléphone' : ($lang === 'en' ? 'Download the NOOR Mobile App' : 'حمّل تطبيق نور على هاتفك الآن') ?>
        </h2>
        <p class="text-xs sm:text-sm text-emerald-100/85 max-w-2xl">
          <?= $lang === 'fr'
            ? 'Profitez des horaires de prière, du Saint Coran hors-ligne, de la Qibla et des rappels d\'Adhan.'
            : ($lang === 'en'
              ? 'Enjoy offline Quran reading, accurate prayer alerts, Qibla compass, and Azkar right on your device.'
              : 'تصفح القرآن الكريم، مواقيت الصلاة مع تنبيهات الأذان، الأذكار والقبلة بتجربة تطبيق سريعة ومستقلة.') ?>
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-3 shrink-0">
        <a href="<?= htmlspecialchars($apkHref) ?>" <?= $apkLocal ? 'download="NOOR-Islamic-Platform.apk"' : 'target="_blank" rel="noopener noreferrer"' ?>
           class="px-5 py-3 rounded-2xl bg-amber-400 hover:bg-amber-300 text-emerald-950 font-extrabold text-xs sm:text-sm flex items-center gap-2 shadow-lg transition">
          <i data-lucide="download" class="w-4 h-4"></i>
          <span><?= $lang === 'fr' ? 'Télécharger Android (APK)' : ($lang === 'en' ? 'Download Android (APK)' : 'تحميل للأندرويد (APK)') ?></span>
        </a>

        <?php if ($ipaLocal): ?>
          <a href="<?= htmlspecialchars($ipaHref) ?>" download="NOOR-Islamic-Platform.ipa"
             class="px-5 py-3 rounded-2xl bg-white/15 hover:bg-white/25 text-white border border-white/25 font-extrabold text-xs sm:text-sm flex items-center gap-2 transition">
            <i data-lucide="apple" class="w-4 h-4"></i>
            <span><?= $lang === 'fr' ? 'Télécharger iOS (IPA)' : ($lang === 'en' ? 'Download iOS (IPA)' : 'تحميل للآيفون (IPA)') ?></span>
          </a>
        <?php else: ?>
          <button type="button" onclick="NoorApp.installPwa()"
                  class="px-5 py-3 rounded-2xl bg-white/15 hover:bg-white/25 text-white border border-white/25 font-extrabold text-xs sm:text-sm flex items-center gap-2 transition">
            <i data-lucide="plus-square" class="w-4 h-4"></i>
            <span><?= $lang === 'fr' ? 'Installer sur iPhone (iOS)' : ($lang === 'en' ? 'Install on iPhone (iOS)' : 'تثبيت على آيفون (iOS)') ?></span>
          </button>
        <?php endif; ?>
      </div>
    </div>
  </section>
</div>

<script>
// Live Clock
setInterval(() => {
  const el = document.getElementById('live-clock');
  if (el) {
    const now = new Date();
    el.textContent = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
  }
}, 1000);

// Prayer Tracker
window.PrayerTracker = (function () {
  const key = 'noor_prayers_' + new Date().toISOString().slice(0, 10);
  let done = JSON.parse(localStorage.getItem(key) || '[]');

  function render() {
    ['Fajr', 'Dhuhr', 'Asr', 'Maghrib', 'Isha'].forEach((p) => {
      const btn = document.getElementById('tracker-btn-' + p);
      if (!btn) return;
      const isDone = done.includes(p);
      const dot = btn.querySelector('.tracker-dot');
      const icon = btn.querySelector('.tracker-dot i, .tracker-dot svg');
      if (isDone) {
        btn.classList.add('bg-emerald-700/10', 'border-emerald-700/40');
        if (dot) dot.classList.add('bg-emerald-700', 'border-emerald-700', 'text-white');
        if (icon) icon.classList.remove('hidden');
      } else {
        btn.classList.remove('bg-emerald-700/10', 'border-emerald-700/40');
        if (dot) dot.classList.remove('bg-emerald-700', 'border-emerald-700', 'text-white');
        if (icon) icon.classList.add('hidden');
      }
    });
    const sum = document.getElementById('prayer-tracker-summary');
    if (sum) sum.textContent = `${done.length} / 5`;
  }

  function toggle(p) {
    const idx = done.indexOf(p);
    if (idx === -1) done.push(p);
    else done.splice(idx, 1);
    localStorage.setItem(key, JSON.stringify(done));
    render();
  }

  document.addEventListener('DOMContentLoaded', render);
  return { toggle };
})();

// Animated Home Azkar
window.HomeAzkar = (function () {
  const items = <?= json_encode($azkarAll, JSON_UNESCAPED_UNICODE) ?>;
  const lang = <?= json_encode($lang) ?>;
  let idx = 0;
  let auto = true;

  function render() {
    if (!items.length) return;
    const item = items[idx];
    const stage = document.getElementById('home-azkar-stage');
    if (stage) {
      stage.style.opacity = '0.35';
      setTimeout(() => { stage.style.opacity = '1'; }, 120);
    }
    document.getElementById('home-azkar-ar').textContent = item.text_ar;
    document.getElementById('home-azkar-trans').textContent =
      lang === 'fr' ? item.translation_fr : (lang === 'en' ? item.translation_en : '');
    document.getElementById('home-azkar-ref').textContent =
      (item.hadith_grade || 'Sahih') + ' • ' + (item['reference_' + lang] || item.reference_ar);

    const key = `noor_home_zikr_${new Date().toISOString().slice(0, 10)}_${item.id}`;
    const count = Number(localStorage.getItem(key) || 0);
    document.getElementById('home-azkar-counter').textContent = `${count} / ${item.repeat_count}`;
  }

  function next() { idx = (idx + 1) % items.length; render(); }
  function prev() { idx = (idx - 1 + items.length) % items.length; render(); }

  function tap() {
    if (!items.length) return;
    const item = items[idx];
    const key = `noor_home_zikr_${new Date().toISOString().slice(0, 10)}_${item.id}`;
    let count = Number(localStorage.getItem(key) || 0);
    if (count < item.repeat_count) {
      count += 1;
      localStorage.setItem(key, String(count));
    }
    document.getElementById('home-azkar-counter').textContent = `${count} / ${item.repeat_count}`;
    if (count >= item.repeat_count) setTimeout(next, 500);
  }

  function toggleAuto() {
    auto = !auto;
    const btn = document.getElementById('azkar-autoplay-btn');
    if (btn) {
      btn.innerHTML = `<i data-lucide="${auto ? 'pause' : 'play'}" class="w-4 h-4"></i>`;
      if (window.lucide) window.lucide.createIcons();
    }
  }

  function speak() {
    if (!items.length) return;
    NoorApp.speakText(items[idx].text_ar, 'ar');
  }

  document.addEventListener('DOMContentLoaded', () => {
    render();
    setInterval(() => { if (auto) next(); }, 9000);
  });

  return { next, prev, tap, toggleAuto, speak };
})();
</script>
