<?php
use Noor\I18n;
$lang = I18n::lang();
$activeTab = $_GET['tab'] ?? 'names';
$allowedTabs = ['names', 'hadith', 'manasik', 'ruqyah', 'fiqh', 'zakat', 'fasting', 'cards'];
if (!in_array($activeTab, $allowedTabs, true)) {
    $activeTab = 'names';
}

$names99 = json_decode(@file_get_contents(__DIR__ . '/../database/names99.json') ?: '[]', true) ?: [];
$kb = require __DIR__ . '/../database/hadith_fiqh_manasik.php';
$hadiths = $kb['hadiths'];
$umrahSteps = $kb['umrah_steps'];
$hajjSteps = $kb['hajj_steps'];
$ruqyahVerses = $kb['ruqyah_verses'];
$ruqyahDuas = $kb['ruqyah_duas'];
$fiqhCards = $kb['fiqh_cards'];
?>

<div class="space-y-6">
  <!-- Starry Tools & Encyclopedia Hero + Tabs -->
  <section class="noor-starry-hero rounded-3xl p-5 sm:p-7 shadow-xl space-y-4">
    <div class="relative z-10">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-amber-200 text-xs font-semibold mb-2">
        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
        <span><?= $lang === 'fr' ? 'Encyclopédie & Outils Islamiques' : ($lang === 'en' ? 'Islamic Knowledge & Tools' : 'الزاد الإيماني والموسوعة الشرعية') ?></span>
      </div>
      <h1 class="text-2xl sm:text-3xl font-extrabold">
        <?= $lang === 'fr'
          ? 'Hadiths, Omra & Hajj, Roqya, Fiqh, Noms d\'Allah & Zakat'
          : ($lang === 'en'
            ? 'Hadith Encyclopedia, Umrah & Hajj, Ruqyah, Fiqh & Tools'
            : 'موسوعة الحديث، دليل العمرة والحج، الرقية، فقه العبادات والزكاة') ?>
      </h1>
    </div>

    <div class="relative z-10 flex flex-nowrap overflow-x-auto sm:flex-wrap no-scrollbar pb-1 gap-2">
      <?php
      $tabs = [
        'names'   => [$lang === 'ar' ? 'أسماء الله الحسنى' : '99 Names', 'star'],
        'hadith'  => [$lang === 'ar' ? 'موسوعة الحديث النبوي' : 'Hadith Encyclopedia', 'scroll-text'],
        'manasik' => [$lang === 'ar' ? 'دليل العمرة والحج' : 'Umrah & Hajj Guide', 'compass'],
        'ruqyah'  => [$lang === 'ar' ? 'الرقية الشرعية والاستخارة' : 'Ruqyah & Istikhara', 'shield-check'],
        'fiqh'    => [$lang === 'ar' ? 'فقه العبادات المبسط' : 'Simplified Fiqh', 'book-open'],
        'zakat'   => [$lang === 'ar' ? 'حاسبة الزكاة' : 'Zakat', 'calculator'],
        'fasting' => [$lang === 'ar' ? 'متتبع الصيام' : 'Fasting', 'calendar-check'],
        'cards'   => [$lang === 'ar' ? 'بطاقات دعوية' : 'Dawah Cards', 'image'],
      ];
      foreach ($tabs as $tKey => [$tLabel, $tIcon]):
        $isAct = $activeTab === $tKey;
      ?>
        <button type="button" onclick="ToolsHub.tab('<?= $tKey ?>')" id="tools-btn-<?= $tKey ?>"
                class="tools-tab-btn whitespace-nowrap shrink-0 px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 transition <?= $isAct ? 'bg-amber-400 text-emerald-950 shadow' : 'bg-white/10 text-white hover:bg-white/20' ?>">
          <i data-lucide="<?= $tIcon ?>" class="w-4 h-4"></i>
          <span><?= htmlspecialchars($tLabel) ?></span>
        </button>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 1. 99 Names of Allah -->
  <section id="tools-tab-names" class="tools-panel <?= $activeTab === 'names' ? '' : 'hidden' ?> space-y-4">
    <input type="search" oninput="ToolsHub.filterNames(this.value)"
           placeholder="<?= $lang === 'ar' ? 'ابحث في أسماء الله الحسنى...' : 'Search 99 Names...' ?>"
           class="w-full px-4 py-2.5 rounded-xl noor-card text-sm">
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3.5">
      <?php foreach ($names99 as $nm): ?>
        <div class="name99-card noor-card p-4 flex flex-col justify-between space-y-2 border-t-2 border-t-amber-500/60"
             data-search="<?= htmlspecialchars(mb_strtolower($nm['ar'] . ' ' . $nm['en'] . ' ' . $nm['fr'] . ' ' . $nm['desc_ar'])) ?>">
          <div class="flex items-center justify-between">
            <span class="w-6 h-6 rounded-full bg-emerald-800/10 dark:bg-amber-400/10 text-[11px] font-bold flex items-center justify-center"><?= (int)$nm['n'] ?></span>
            <button type="button"
                    data-speak="<?= htmlspecialchars($nm['ar'] . '. ' . $nm['desc_ar'], ENT_QUOTES) ?>"
                    onclick="NoorApp.speakText(this.dataset.speak, 'ar')"
                    class="p-1.5 rounded-lg hover:bg-emerald-800/10 text-emerald-700 dark:text-amber-300">
              <i data-lucide="volume-2" class="w-4 h-4"></i>
            </button>
          </div>
          <div class="font-quran text-2xl sm:text-3xl font-bold text-center text-emerald-950 dark:text-amber-200 py-1"><?= htmlspecialchars($nm['ar']) ?></div>
          <div class="text-xs font-bold text-center text-emerald-700 dark:text-emerald-300"><?= htmlspecialchars($lang === 'fr' ? $nm['fr'] : $nm['en']) ?></div>
          <p class="text-[11px] opacity-75 text-center leading-relaxed"><?= htmlspecialchars($nm['desc_ar']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 2. Interactive Prophetic Hadith Encyclopedia -->
  <section id="tools-tab-hadith" class="tools-panel <?= $activeTab === 'hadith' ? '' : 'hidden' ?> space-y-4">
    <div class="noor-card p-4 space-y-3">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <input type="search" id="hadith-search-input" oninput="ToolsHub.filterHadith()"
               placeholder="<?= $lang === 'ar' ? 'ابحث في الأربعين النووية والصحيحين ورياض الصالحين (بدون تشكيل)...' : 'Search authentic Hadiths...' ?>"
               class="w-full sm:w-auto flex-1 sm:min-w-[200px] px-4 py-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/5 text-sm">
        <a href="https://sunnah.com/" target="_blank" rel="noopener noreferrer" class="px-4 py-2.5 rounded-xl bg-emerald-800 text-white text-xs font-bold flex items-center gap-1.5">
          <span>Sunnah.com</span>
          <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
        </a>
      </div>
      <div class="flex flex-wrap gap-2 text-xs font-bold">
        <?php foreach ([
          'all' => $lang === 'ar' ? 'الكل (' . count($hadiths) . ')' : 'All',
          'nawawi' => $lang === 'ar' ? 'الأربعون النووية' : 'Al-Nawawi 40',
          'sahihain' => $lang === 'ar' ? 'مختارات الصحيحين (البخاري ومسلم)' : 'Bukhari & Muslim',
          'riyad' => $lang === 'ar' ? 'رياض الصالحين' : 'Riyad as-Salihin',
        ] as $hcKey => $hcLbl): ?>
          <button type="button" onclick="ToolsHub.setHadithCat('<?= $hcKey ?>')" id="hcat-btn-<?= $hcKey ?>"
                  class="hcat-btn px-3.5 py-1.5 rounded-full transition <?= $hcKey === 'all' ? 'bg-emerald-800 text-white' : 'bg-emerald-900/10 dark:bg-white/10 hover:bg-emerald-800/20' ?>">
            <?= htmlspecialchars($hcLbl) ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
      <?php foreach ($hadiths as $h): ?>
        <article class="hadith-card noor-card p-5 space-y-3 border-s-4 border-s-emerald-700 flex flex-col justify-between"
                 data-cat="<?= htmlspecialchars($h['cat']) ?>"
                 data-search="<?= htmlspecialchars(mb_strtolower($h['ar'] . ' ' . $h['vocab_ar'] . ' ' . $h['en'] . ' ' . $h['fr'] . ' ' . $h['collection'] . ' ' . $h['cat_label'])) ?>">
          <div class="space-y-2.5">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <span class="noor-badge-gold text-[11px] font-bold px-3 py-0.5 rounded-full">
                <?= htmlspecialchars($h['cat_label']) ?> • <?= htmlspecialchars($h['grade']) ?>
              </span>
              <span class="text-[11px] opacity-65 font-semibold"><?= htmlspecialchars($h['collection']) ?></span>
            </div>
            <p class="font-quran text-xl sm:text-2xl leading-loose text-emerald-950 dark:text-amber-50" dir="rtl"><?= htmlspecialchars($h['ar']) ?></p>
            <div class="p-3 rounded-xl bg-emerald-900/5 dark:bg-white/5 text-xs leading-relaxed">
              <strong class="text-emerald-800 dark:text-amber-300"><?= $lang === 'ar' ? 'شرح المفردات والفائدة:' : 'Explanation:' ?></strong>
              <?= htmlspecialchars($h['vocab_ar']) ?>
            </div>
            <?php if ($lang !== 'ar'): ?>
              <p class="text-xs opacity-80 leading-relaxed"><?= htmlspecialchars($lang === 'fr' ? $h['fr'] : $h['en']) ?></p>
            <?php endif; ?>
          </div>

          <div class="pt-3 border-t border-emerald-900/10 dark:border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs font-bold">
            <button type="button"
                    data-speak="<?= htmlspecialchars($h['ar'] . '. ' . $h['vocab_ar'], ENT_QUOTES) ?>"
                    onclick="NoorApp.speakText(this.dataset.speak, 'ar')"
                    class="px-3 py-1.5 rounded-lg bg-emerald-700/10 text-emerald-800 dark:text-emerald-300 hover:bg-emerald-700 hover:text-white transition flex items-center gap-1.5">
              <i data-lucide="volume-2" class="w-4 h-4"></i>
              <span><?= $lang === 'ar' ? 'استماع للحديث والشرح' : 'Listen' ?></span>
            </button>
            <div class="flex items-center gap-1.5">
              <button type="button"
                      data-share="<?= htmlspecialchars($h['ar'] . ' [' . $h['collection'] . ']', ENT_QUOTES) ?>"
                      onclick="NoorApp.shareText('whatsapp', this.dataset.share)"
                      class="p-2 rounded-lg bg-emerald-600/10 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-600 hover:text-white transition" title="WhatsApp">
                <i data-lucide="share-2" class="w-4 h-4"></i>
              </button>
              <button type="button"
                      data-share="<?= htmlspecialchars($h['ar'] . ' [' . $h['collection'] . ']', ENT_QUOTES) ?>"
                      onclick="NoorApp.shareText('copy', this.dataset.share)"
                      class="p-2 rounded-lg bg-amber-500/10 text-amber-700 dark:text-amber-300 hover:bg-amber-500 hover:text-emerald-950 transition" title="Copy">
                <i data-lucide="copy" class="w-4 h-4"></i>
              </button>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 3. Step-by-Step Umrah & Hajj Guide -->
  <section id="tools-tab-manasik" class="tools-panel <?= $activeTab === 'manasik' ? '' : 'hidden' ?> space-y-6">
    <!-- Interactive 7-Round Tawaf & Sa'i Counters -->
    <div class="grid sm:grid-cols-2 gap-4">
      <div class="noor-card p-5 flex items-center justify-between gap-4 border-s-4 border-s-amber-500">
        <div>
          <h2 class="font-extrabold text-base"><?= $lang === 'ar' ? 'عدّاد أشواط الطواف (7 أشواط)' : 'Tawaf Lap Counter (7 Laps)' ?></h2>
          <p class="text-xs opacity-70 mt-0.5"><?= $lang === 'ar' ? 'يبدأ وينتهي عند الحجر الأسود' : 'Starts & ends at Black Stone' ?></p>
        </div>
        <div class="flex items-center gap-2">
          <button type="button" onclick="ToolsHub.stepRitual('tawaf', 1, 7)" class="px-4 py-2.5 rounded-xl bg-emerald-800 text-white font-extrabold text-sm">
            <span id="ritual-tawaf-val">0 / 7</span> +
          </button>
          <button type="button" onclick="ToolsHub.stepRitual('tawaf', 0, 7)" class="p-2.5 rounded-xl bg-emerald-900/10 dark:bg-white/10 text-xs font-bold" title="Reset">
            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
          </button>
        </div>
      </div>

      <div class="noor-card p-5 flex items-center justify-between gap-4 border-s-4 border-s-emerald-700">
        <div>
          <h2 class="font-extrabold text-base"><?= $lang === 'ar' ? 'عدّاد أشواط السعي (الصفا والمروة)' : 'Sa\'i Lap Counter (7 Laps)' ?></h2>
          <p class="text-xs opacity-70 mt-0.5"><?= $lang === 'ar' ? 'يبدأ بالصفا وينتهي بالمروة' : 'Starts at Safa, ends at Marwa' ?></p>
        </div>
        <div class="flex items-center gap-2">
          <button type="button" onclick="ToolsHub.stepRitual('sai', 1, 7)" class="px-4 py-2.5 rounded-xl bg-emerald-800 text-white font-extrabold text-sm">
            <span id="ritual-sai-val">0 / 7</span> +
          </button>
          <button type="button" onclick="ToolsHub.stepRitual('sai', 0, 7)" class="p-2.5 rounded-xl bg-emerald-900/10 dark:bg-white/10 text-xs font-bold" title="Reset">
            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Umrah Steps -->
    <div class="space-y-3">
      <h2 class="text-xl font-extrabold flex items-center gap-2">
        <i data-lucide="compass" class="w-5 h-5 text-amber-500"></i>
        <span><?= $lang === 'ar' ? 'أولاً: مناسك العمرة خطوة بخطوة' : 'Umrah Step-by-Step' ?></span>
      </h2>
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($umrahSteps as $us): ?>
          <div class="noor-card p-5 space-y-3 flex flex-col justify-between">
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <span class="px-3 py-1 rounded-full bg-emerald-800 text-white text-xs font-extrabold">
                  <?= $lang === 'ar' ? 'الخطوة ' . (int)$us['step'] : 'Step ' . (int)$us['step'] ?>
                </span>
                <button type="button"
                        data-speak="<?= htmlspecialchars($us['title_ar'] . '. ' . $us['desc_ar'] . ' ' . $us['dua_ar'], ENT_QUOTES) ?>"
                        onclick="NoorApp.speakText(this.dataset.speak, 'ar')"
                        class="p-2 rounded-lg bg-emerald-700/10 text-emerald-800 dark:text-emerald-300">
                  <i data-lucide="volume-2" class="w-4 h-4"></i>
                </button>
              </div>
              <h3 class="text-base font-extrabold"><?= htmlspecialchars($us['title_' . $lang] ?? $us['title_ar']) ?></h3>
              <p class="text-xs opacity-80 leading-relaxed"><?= htmlspecialchars($us['desc_ar']) ?></p>
            </div>
            <div class="p-3 rounded-xl bg-amber-500/10 border border-amber-500/25 font-quran text-base font-bold text-amber-900 dark:text-amber-200" dir="rtl">
              <?= htmlspecialchars($us['dua_ar']) ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Hajj Chronological Steps -->
    <div class="space-y-3">
      <h2 class="text-xl font-extrabold flex items-center gap-2">
        <i data-lucide="landmark" class="w-5 h-5 text-emerald-700 dark:text-amber-300"></i>
        <span><?= $lang === 'ar' ? 'ثانياً: مناسك الحج مرتبة حسب الأيام' : 'Hajj Steps by Day' ?></span>
      </h2>
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($hajjSteps as $hs): ?>
          <div class="noor-card p-5 space-y-2.5 border-s-4 border-s-amber-500">
            <div class="flex items-center justify-between">
              <span class="noor-badge-gold text-xs font-extrabold px-3 py-1 rounded-full"><?= htmlspecialchars($hs['day']) ?></span>
              <button type="button"
                      data-speak="<?= htmlspecialchars($hs['title_ar'] . '. ' . $hs['desc_ar'], ENT_QUOTES) ?>"
                      onclick="NoorApp.speakText(this.dataset.speak, 'ar')"
                      class="p-1.5 rounded-lg bg-emerald-700/10 text-emerald-800 dark:text-emerald-300">
                <i data-lucide="volume-2" class="w-4 h-4"></i>
              </button>
            </div>
            <h3 class="font-extrabold text-sm"><?= htmlspecialchars($hs['title_ar']) ?></h3>
            <p class="text-xs opacity-80 leading-relaxed"><?= htmlspecialchars($hs['desc_ar']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 4. Full Ruqyah & Istikhara Prayer -->
  <section id="tools-tab-ruqyah" class="tools-panel <?= $activeTab === 'ruqyah' ? '' : 'hidden' ?> space-y-6">
    <!-- Salat al-Istikhara -->
    <div class="noor-card p-5 sm:p-6 border-s-4 border-s-amber-500 space-y-4">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h2 class="text-xl font-extrabold flex items-center gap-2">
            <i data-lucide="compass" class="w-5 h-5 text-amber-500"></i>
            <span><?= $lang === 'ar' ? 'صلاة الاستخارة وصفتها ودعاؤها المأثور' : 'Salat al-Istikhara Guide & Dua' ?></span>
          </h2>
          <p class="text-xs opacity-75 mt-1">
            <?= $lang === 'ar'
              ? 'يصلي المسلم ركعتين نافلة من غير الفريضة، ثم يقرأ هذا الدعاء بعد التسليم أو قبله ويسمي حاجته متوكلاً على الله.'
              : 'Pray 2 voluntary Rak\'ahs and recite the prophetic Istikhara supplication.' ?>
          </p>
        </div>
        <div class="flex items-center gap-2">
          <button type="button"
                  data-speak="اللَّهُمَّ إِنِّي أَسْتَخِيرُكَ بِعِلْمِكَ، وَأَسْتَقْدِرُكَ بِقُدْرَتِكَ، وَأَسْأَلُكَ مِنْ فَضْلِكَ الْعَظِيمِ، فَإِنَّكَ تَقْدِرُ وَلَا أَقْدِرُ، وَتَعْلَمُ وَلَا أَعْلَمُ، وَأَنْتَ عَلَّامُ الْغُيُوبِ، اللَّهُمَّ إِنْ كُنْتَ تَعْلَمُ أَنَّ هَذَا الأَمْرَ خَيْرٌ لِي فِي دِينِي وَمَعَاشِي وَعَاقِبَةِ أَمْرِي فَاقْدُرْهُ لِي وَيَسِّرْهُ لِي ثُمَّ بَارِكْ لِي فِيهِ، وَإِنْ كُنْتَ تَعْلَمُ أَنَّ هَذَا الأَمْرَ شَرٌّ لِي فِي دِينِي وَمَعَاشِي وَعَاقِبَةِ أَمْرِي فَاصْرِفْهُ عَنِّي وَاصْرِفْنِي عَنْهُ وَاقْدُرْ لِيَ الْخَيْرَ حَيْثُ كَانَ ثُمَّ أَرْضِنِي بِهِ."
                  onclick="NoorApp.speakText(this.dataset.speak, 'ar')"
                  class="px-4 py-2 rounded-xl bg-emerald-800 text-white text-xs font-bold flex items-center gap-1.5">
            <i data-lucide="volume-2" class="w-4 h-4"></i>
            <span><?= $lang === 'ar' ? 'استماع لدعاء الاستخارة' : 'Listen' ?></span>
          </button>
        </div>
      </div>
      <p class="font-quran text-xl sm:text-2xl leading-loose text-emerald-950 dark:text-amber-100 p-4 rounded-2xl bg-amber-500/10" dir="rtl">
        «اللَّهُمَّ إِنِّي أَسْتَخِيرُكَ بِعِلْمِكَ، وَأَسْتَقْدِرُكَ بِقُدْرَتِكَ، وَأَسْأَلُكَ مِنْ فَضْلِكَ الْعَظِيمِ، فَإِنَّكَ تَقْدِرُ وَلَا أَقْدِرُ، وَتَعْلَمُ وَلَا أَعْلَمُ، وَأَنْتَ عَلَّامُ الْغُيُوبِ، اللَّهُمَّ إِنْ كُنْتَ تَعْلَمُ أَنَّ هَذَا الأَمْرَ خَيْرٌ لِي فِي دِينِي وَمَعَاشِي وَعَاقِبَةِ أَمْرِي فَاقْدُرْهُ لِي وَيَسِّرْهُ لِي ثُمَّ بَارِكْ لِي فِيهِ، وَإِنْ كُنْتَ تَعْلَمُ أَنَّ هَذَا الأَمْرَ شَرٌّ لِي فِي دِينِي وَمَعَاشِي وَعَاقِبَةِ أَمْرِي فَاصْرِفْهُ عَنِّي وَاصْرِفْنِي عَنْهُ وَاقْدُرْ لِيَ الْخَيْرَ حَيْثُ كَانَ ثُمَّ أَرْضِنِي بِهِ» — <span class="text-sm font-sans opacity-75">صحيح البخاري (1162)</span>
      </p>
    </div>

    <!-- Full Quranic & Prophetic Ruqyah -->
    <div class="noor-card p-5 sm:p-6 space-y-4">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h2 class="text-xl font-extrabold flex items-center gap-2">
            <i data-lucide="shield-check" class="w-5 h-5 text-emerald-700 dark:text-emerald-400"></i>
            <span><?= $lang === 'ar' ? 'الرقية الشرعية الكاملة بالصوت والنص' : 'Complete Audio & Text Ruqyah' ?></span>
          </h2>
          <p class="text-xs opacity-70"><?= $lang === 'ar' ? 'من القرآن الكريم والسنة النبوية الصحيحة للشفاء والتحصين' : 'Authentic Quranic & Prophetic Ruqyah' ?></p>
        </div>
        <button type="button" onclick="ToolsHub.playFullRuqyah()" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-emerald-950 text-xs font-extrabold flex items-center gap-2 shadow">
          <i data-lucide="play" class="w-4 h-4"></i>
          <span><?= $lang === 'ar' ? 'قراءة الرقية كاملة صوتياً' : 'Play Full Ruqyah' ?></span>
        </button>
      </div>

      <div class="grid md:grid-cols-2 gap-4">
        <?php foreach ($ruqyahVerses as $rv): ?>
          <div class="p-4 rounded-2xl border border-emerald-900/10 dark:border-white/10 space-y-2.5 bg-emerald-900/[0.02] dark:bg-white/[0.02]">
            <div class="flex items-center justify-between gap-2">
              <span class="font-extrabold text-sm text-emerald-800 dark:text-amber-300"><?= htmlspecialchars($rv['title_ar']) ?></span>
              <div class="flex items-center gap-1.5">
                <span class="noor-badge-gold text-[10px] font-bold px-2 py-0.5 rounded-full"><?= (int)$rv['repeat'] ?>x</span>
                <button type="button"
                        data-speak="<?= htmlspecialchars($rv['text_ar'], ENT_QUOTES) ?>"
                        onclick="NoorApp.speakText(this.dataset.speak, 'ar')"
                        class="p-1.5 rounded-lg bg-emerald-800 text-white">
                  <i data-lucide="volume-2" class="w-3.5 h-3.5"></i>
                </button>
              </div>
            </div>
            <p class="font-quran text-xl leading-loose text-right" dir="rtl"><?= htmlspecialchars($rv['text_ar']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <h3 class="text-base font-extrabold pt-2"><?= $lang === 'ar' ? 'أدعية الرقية النبوية المأثورة' : 'Prophetic Ruqyah Duas' ?></h3>
      <div class="grid md:grid-cols-2 gap-3">
        <?php foreach ($ruqyahDuas as $rd): ?>
          <div class="p-4 rounded-2xl border border-amber-500/25 bg-amber-500/[0.05] space-y-2">
            <p class="font-quran text-lg font-bold leading-relaxed" dir="rtl"><?= htmlspecialchars($rd['text_ar']) ?></p>
            <div class="flex items-center justify-between text-xs pt-1">
              <span class="opacity-70 font-semibold"><?= htmlspecialchars($rd['ref']) ?></span>
              <div class="flex items-center gap-1.5">
                <button type="button"
                        data-speak="<?= htmlspecialchars($rd['text_ar'], ENT_QUOTES) ?>"
                        onclick="NoorApp.speakText(this.dataset.speak, 'ar')"
                        class="px-3 py-1 rounded-lg bg-emerald-800 text-white font-bold flex items-center gap-1">
                  <i data-lucide="volume-2" class="w-3.5 h-3.5"></i>
                  <span><?= (int)$rd['repeat'] ?>x</span>
                </button>
                <button type="button"
                        data-share="<?= htmlspecialchars($rd['text_ar'], ENT_QUOTES) ?>"
                        onclick="NoorApp.shareText('whatsapp', this.dataset.share)"
                        class="p-1.5 rounded-lg bg-emerald-700/10 text-emerald-800 dark:text-emerald-300">
                  <i data-lucide="share-2" class="w-3.5 h-3.5"></i>
                </button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 5. Simplified Fiqh of Worship Cards -->
  <section id="tools-tab-fiqh" class="tools-panel <?= $activeTab === 'fiqh' ? '' : 'hidden' ?> space-y-4">
    <div class="grid md:grid-cols-2 gap-5">
      <?php foreach ($fiqhCards as $fc): ?>
        <article class="noor-card p-5 sm:p-6 space-y-3 border-t-4 border-t-emerald-700">
          <div class="flex items-center justify-between gap-2">
            <h2 class="text-lg font-extrabold flex items-center gap-2">
              <i data-lucide="<?= htmlspecialchars($fc['icon']) ?>" class="w-5 h-5 text-amber-600"></i>
              <span><?= htmlspecialchars($fc['title_' . $lang] ?? $fc['title_ar']) ?></span>
            </h2>
            <div class="flex items-center gap-2">
              <span class="noor-badge-gold text-[11px] font-bold px-2.5 py-0.5 rounded-full"><?= htmlspecialchars($fc['badge_ar']) ?></span>
              <button type="button"
                      data-speak="<?= htmlspecialchars($fc['title_ar'] . '. ' . implode(' ', $fc['points_ar']), ENT_QUOTES) ?>"
                      onclick="NoorApp.speakText(this.dataset.speak, 'ar')"
                      class="p-1.5 rounded-lg bg-emerald-700/10 text-emerald-800 dark:text-emerald-300">
                <i data-lucide="volume-2" class="w-4 h-4"></i>
              </button>
            </div>
          </div>
          <ul class="space-y-2 text-xs sm:text-sm leading-relaxed opacity-90 list-disc ps-5">
            <?php foreach ($fc['points_ar'] as $pt): ?>
              <li><?= htmlspecialchars($pt) ?></li>
            <?php endforeach; ?>
          </ul>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 6. Zakat Calculator -->
  <section id="tools-tab-zakat" class="tools-panel <?= $activeTab === 'zakat' ? '' : 'hidden' ?> max-w-2xl mx-auto">
    <div class="noor-card p-6 space-y-4">
      <h2 class="text-lg font-extrabold flex items-center gap-2">
        <i data-lucide="calculator" class="w-5 h-5 text-emerald-700"></i>
        <span><?= $lang === 'ar' ? 'حاسبة الزكاة المبسطة (2.5%)' : 'Zakat Calculator (2.5%)' ?></span>
      </h2>
      <div class="grid sm:grid-cols-2 gap-3 text-xs">
        <div>
          <label class="block font-bold mb-1"><?= $lang === 'ar' ? 'النقد والمدخرات البنكية' : 'Cash & Savings' ?></label>
          <input type="number" id="zk-cash" value="0" oninput="ToolsHub.calcZakat()" class="w-full px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/15">
        </div>
        <div>
          <label class="block font-bold mb-1"><?= $lang === 'ar' ? 'قيمة الأسهم والتجارة' : 'Investments & Trade' ?></label>
          <input type="number" id="zk-trade" value="0" oninput="ToolsHub.calcZakat()" class="w-full px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/15">
        </div>
        <div>
          <label class="block font-bold mb-1"><?= $lang === 'ar' ? 'الذهب (بالغرام)' : 'Gold (grams)' ?></label>
          <input type="number" id="zk-gold-g" value="0" oninput="ToolsHub.calcZakat()" class="w-full px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/15">
        </div>
        <div>
          <label class="block font-bold mb-1"><?= $lang === 'ar' ? 'سعر غرام الذهب عيار 24' : 'Gold Price / gram' ?></label>
          <input type="number" id="zk-gold-price" value="80" oninput="ToolsHub.calcZakat()" class="w-full px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/15">
        </div>
        <div class="sm:col-span-2">
          <label class="block font-bold mb-1"><?= $lang === 'ar' ? 'الديون المستحقة عليك (تُخصم)' : 'Debts to deduct' ?></label>
          <input type="number" id="zk-debts" value="0" oninput="ToolsHub.calcZakat()" class="w-full px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/15">
        </div>
      </div>
      <div class="p-4 rounded-2xl bg-emerald-800 text-white flex flex-wrap items-center justify-between gap-3">
        <div>
          <div class="text-xs text-emerald-200"><?= $lang === 'ar' ? 'النصاب المقدر (85 غرام ذهب)' : 'Nisab (85g Gold)' ?>: <strong id="zk-nisab">6800</strong></div>
          <div class="text-xs text-emerald-200 mt-0.5"><?= $lang === 'ar' ? 'صافي الوعاء الزكوي' : 'Net Zakatable Wealth' ?>: <strong id="zk-net">0</strong></div>
        </div>
        <div class="text-end">
          <div class="text-xs text-amber-200"><?= $lang === 'ar' ? 'الزكاة الواجبة (2.5%)' : 'Zakat Due (2.5%)' ?></div>
          <div id="zk-due" class="text-2xl font-extrabold text-amber-300">0.00</div>
        </div>
      </div>
    </div>
  </section>

  <!-- 7. Fasting Tracker -->
  <section id="tools-tab-fasting" class="tools-panel <?= $activeTab === 'fasting' ? '' : 'hidden' ?> max-w-3xl mx-auto">
    <div class="noor-card p-6 space-y-4">
      <div class="flex items-center justify-between">
        <h2 class="text-lg font-extrabold flex items-center gap-2">
          <i data-lucide="calendar-check" class="w-5 h-5 text-emerald-700"></i>
          <span><?= $lang === 'ar' ? 'متتبع الصيام التطوعي والرمضاني' : 'Fasting Tracker' ?></span>
        </h2>
        <span id="fasting-count-badge" class="noor-badge-gold text-xs font-bold px-3 py-1 rounded-full">0</span>
      </div>
      <div class="grid sm:grid-cols-2 gap-3 text-xs">
        <?php
        $fastDays = [
          'mon' => $lang === 'ar' ? 'صيام يوم الاثنين' : 'Monday Sunnah Fast',
          'thu' => $lang === 'ar' ? 'صيام يوم الخميس' : 'Thursday Sunnah Fast',
          'w13' => $lang === 'ar' ? 'الأيام البيض — 13 هجري' : 'White Day — 13th Hijri',
          'w14' => $lang === 'ar' ? 'الأيام البيض — 14 هجري' : 'White Day — 14th Hijri',
          'w15' => $lang === 'ar' ? 'الأيام البيض — 15 هجري' : 'White Day — 15th Hijri',
          'arafah' => $lang === 'ar' ? 'صيام يوم عرفة (9 ذو الحجة)' : 'Day of Arafah',
          'ashura' => $lang === 'ar' ? 'صيام يوم عاشوراء (10 محرم)' : 'Day of Ashura',
          'shawwal' => $lang === 'ar' ? 'ست من شوال' : 'Six Days of Shawwal',
        ];
        foreach ($fastDays as $fKey => $fLabel):
        ?>
          <button type="button" onclick="ToolsHub.toggleFast('<?= $fKey ?>')" id="fast-btn-<?= $fKey ?>"
                  class="p-3.5 rounded-2xl border border-emerald-900/15 dark:border-white/15 flex items-center justify-between font-bold transition">
            <span><?= htmlspecialchars($fLabel) ?></span>
            <i data-lucide="check-circle-2" class="w-5 h-5 opacity-30 fast-icon"></i>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 8. Dawah Card Generator -->
  <section id="tools-tab-cards" class="tools-panel <?= $activeTab === 'cards' ? '' : 'hidden' ?> max-w-4xl mx-auto">
    <div class="noor-card p-6 grid md:grid-cols-2 gap-6 items-center">
      <div class="space-y-3 text-xs">
        <h2 class="text-lg font-extrabold"><?= $lang === 'ar' ? 'مصمم البطاقات الدعوية' : 'Dawah Card Designer' ?></h2>
        <div>
          <label class="block font-bold mb-1"><?= $lang === 'ar' ? 'نص الآية أو الذكر أو الحديث' : 'Verse / Dua / Hadith Text' ?></label>
          <textarea id="dc-text" rows="3" oninput="ToolsHub.drawCard()" class="w-full px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/15">فَإِنَّ مَعَ الْعُسْرِ يُسْرًا ۝ إِنَّ مَعَ الْعُسْرِ يُسْرًا</textarea>
        </div>
        <div>
          <label class="block font-bold mb-1"><?= $lang === 'ar' ? 'المصدر' : 'Source' ?></label>
          <input type="text" id="dc-ref" value="سورة الشرح : 5-6" oninput="ToolsHub.drawCard()" class="w-full px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/15">
        </div>
        <div>
          <label class="block font-bold mb-1"><?= $lang === 'ar' ? 'نمط التصميم' : 'Theme' ?></label>
          <select id="dc-theme" onchange="ToolsHub.drawCard()" class="w-full px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/10 border border-emerald-900/15 font-bold">
            <option value="emerald">الأخضر الملكي الليلي</option>
            <option value="ivory">العاجي والذهبي</option>
            <option value="dark">الأسود الفخم</option>
          </select>
        </div>
        <button onclick="ToolsHub.downloadCard()" class="w-full py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-bold flex items-center justify-center gap-2">
          <i data-lucide="download" class="w-4 h-4"></i>
          <span><?= $lang === 'ar' ? 'تحميل البطاقة (PNG)' : 'Download Card (PNG)' ?></span>
        </button>
      </div>
      <div class="flex justify-center">
        <canvas id="dawah-canvas" width="600" height="600" class="w-full max-w-[340px] rounded-2xl shadow-xl border border-amber-500/35"></canvas>
      </div>
    </div>
  </section>
</div>

<script>
window.ToolsHub = (function () {
  let hadithCat = 'all';
  const ritualState = { tawaf: 0, sai: 0 };

  function normAr(s) {
    return (s || '').toLowerCase()
      .replace(/[\u064B-\u065F\u0670\u06D6-\u06ED]/g, '')
      .replace(/[أإآ]/g, 'ا')
      .replace(/ة/g, 'ه')
      .replace(/ى/g, 'ي');
  }

  function tab(name) {
    document.querySelectorAll('.tools-panel').forEach((p) => p.classList.add('hidden'));
    const el = document.getElementById('tools-tab-' + name);
    if (el) el.classList.remove('hidden');

    document.querySelectorAll('.tools-tab-btn').forEach((b) => {
      b.className = 'tools-tab-btn whitespace-nowrap shrink-0 px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 transition bg-white/10 text-white hover:bg-white/20';
    });
    const act = document.getElementById('tools-btn-' + name);
    if (act) act.className = 'tools-tab-btn whitespace-nowrap shrink-0 px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 transition bg-amber-400 text-emerald-950 shadow';
    if (name === 'cards') drawCard();
  }

  function filterNames(q) {
    const t = normAr(q.trim());
    document.querySelectorAll('.name99-card').forEach((c) => c.classList.toggle('hidden', t && !normAr(c.dataset.search || '').includes(t)));
  }

  function setHadithCat(cat) {
    hadithCat = cat;
    document.querySelectorAll('.hcat-btn').forEach((b) => {
      const on = b.id === 'hcat-btn-' + cat;
      b.className = 'hcat-btn px-3.5 py-1.5 rounded-full transition ' + (on ? 'bg-emerald-800 text-white' : 'bg-emerald-900/10 dark:bg-white/10 hover:bg-emerald-800/20');
    });
    filterHadith();
  }

  function filterHadith() {
    const q = document.getElementById('hadith-search-input')?.value || '';
    const t = normAr(q.trim());
    document.querySelectorAll('.hadith-card').forEach((c) => {
      const catOk = hadithCat === 'all' || c.dataset.cat === hadithCat;
      const qOk = !t || normAr(c.dataset.search || '').includes(t);
      c.classList.toggle('hidden', !(catOk && qOk));
    });
  }

  function stepRitual(key, delta, max) {
    if (delta === 0) ritualState[key] = 0;
    else ritualState[key] = (ritualState[key] >= max) ? 1 : (ritualState[key] + delta);
    const el = document.getElementById('ritual-' + key + '-val');
    if (el) el.textContent = `${ritualState[key]} / ${max}`;
  }

  function playFullRuqyah() {
    const texts = [
      ...<?= json_encode(array_column($ruqyahVerses, 'text_ar'), JSON_UNESCAPED_UNICODE) ?>,
      ...<?= json_encode(array_column($ruqyahDuas, 'text_ar'), JSON_UNESCAPED_UNICODE) ?>
    ];
    NoorApp.speakText(texts.join(' '), 'ar');
  }

  function calcZakat() {
    const cash = Number(document.getElementById('zk-cash')?.value || 0);
    const trade = Number(document.getElementById('zk-trade')?.value || 0);
    const goldG = Number(document.getElementById('zk-gold-g')?.value || 0);
    const goldP = Number(document.getElementById('zk-gold-price')?.value || 80);
    const debts = Number(document.getElementById('zk-debts')?.value || 0);
    const nisab = 85 * goldP;
    const net = Math.max(0, cash + trade + (goldG * goldP) - debts);
    const due = net >= nisab ? net * 0.025 : 0;
    document.getElementById('zk-nisab').textContent = nisab.toFixed(0);
    document.getElementById('zk-net').textContent = net.toFixed(2);
    document.getElementById('zk-due').textContent = due.toFixed(2);
  }

  let fastLog = JSON.parse(localStorage.getItem('noor_fasting_log') || '[]');
  function renderFasting() {
    document.querySelectorAll('[id^="fast-btn-"]').forEach((btn) => {
      const k = btn.id.replace('fast-btn-', '');
      const on = fastLog.includes(k);
      btn.classList.toggle('bg-emerald-800', on);
      btn.classList.toggle('text-white', on);
      const ic = btn.querySelector('.fast-icon');
      if (ic) ic.classList.toggle('opacity-100', on);
    });
    const b = document.getElementById('fasting-count-badge');
    if (b) b.textContent = String(fastLog.length);
  }
  function toggleFast(k) {
    const idx = fastLog.indexOf(k);
    if (idx === -1) fastLog.push(k); else fastLog.splice(idx, 1);
    localStorage.setItem('noor_fasting_log', JSON.stringify(fastLog));
    renderFasting();
  }

  function drawCard() {
    const canvas = document.getElementById('dawah-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const text = document.getElementById('dc-text')?.value || '';
    const ref = document.getElementById('dc-ref')?.value || '';
    const theme = document.getElementById('dc-theme')?.value || 'emerald';

    const themes = {
      emerald: { bg1: '#09221C', bg2: '#165B48', fg: '#FFFFFF', gold: '#E2C483' },
      ivory:   { bg1: '#FAF7EE', bg2: '#EFE8D5', fg: '#123D32', gold: '#9A7730' },
      dark:    { bg1: '#0D1110', bg2: '#1A2421', fg: '#F7F6F0', gold: '#C7A45B' }
    }[theme];

    const grad = ctx.createLinearGradient(0, 0, 600, 600);
    grad.addColorStop(0, themes.bg1);
    grad.addColorStop(1, themes.bg2);
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, 600, 600);

    ctx.strokeStyle = themes.gold;
    ctx.lineWidth = 4;
    ctx.strokeRect(24, 24, 552, 552);

    ctx.fillStyle = themes.fg;
    ctx.textAlign = 'center';
    ctx.font = 'bold 34px Amiri, Cairo, serif';
    const lines = text.split('\n');
    lines.forEach((ln, i) => ctx.fillText(ln, 300, 250 + i * 54, 500));

    ctx.fillStyle = themes.gold;
    ctx.font = 'bold 20px Cairo, sans-serif';
    ctx.fillText(ref, 300, 460);
    ctx.font = 'bold 18px Cairo, sans-serif';
    ctx.fillText('منصة نور الإسلامية | NOOR', 300, 535);
  }

  function downloadCard() {
    const canvas = document.getElementById('dawah-canvas');
    if (!canvas) return;
    const a = document.createElement('a');
    a.download = 'noor-dawah-card.png';
    a.href = canvas.toDataURL('image/png');
    a.click();
  }

  document.addEventListener('DOMContentLoaded', () => {
    calcZakat();
    renderFasting();
    drawCard();
  });

  return { tab, filterNames, setHadithCat, filterHadith, stepRitual, playFullRuqyah, calcZakat, toggleFast, drawCard, downloadCard };
})();
</script>
