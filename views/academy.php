<?php
use Noor\I18n;
$lang = I18n::lang();
$activeTab = $_GET['tab'] ?? 'hifz';
$surahs = json_decode(@file_get_contents(__DIR__ . '/../database/surahs114.json') ?: '[]', true) ?: [];

$tajweedLessons = [
  [
    'title_ar' => '1. الإظهار الحلقي', 'title_fr' => 'Al-Izhar Al-Halqi (Prononciation claire)', 'title_en' => 'Al-Izhar (Clear Pronunciation)',
    'rule_ar' => 'إخراج النون الساكنة أو التنوين من مخرجها بغير غنة زائدة إذا جاء بعدها أحد حروف الحلق الستة: (ء هـ ع ح غ خ).',
    'example_ar' => 'مِنْ خَوْفٍ — سَمِيعٌ عَلِيمٌ — أَنْعَمْتَ',
    'color' => 'border-s-emerald-600'
  ],
  [
    'title_ar' => '2. الإدغام (بغنة وبغير غنة)', 'title_fr' => 'Al-Idgham (Fusion)', 'title_en' => 'Al-Idgham (Merging)',
    'rule_ar' => 'إدخال النون الساكنة أو التنوين في أحد حروف (يرملون): بغنة في (ينمو)، وبغير غنة في (ل ر).',
    'example_ar' => 'مَن يَقُولُ — مِن رَّبِّهِمْ — هُدًى لِّلْمُتَّقِينَ',
    'color' => 'border-s-amber-500'
  ],
  [
    'title_ar' => '3. الإقلاب', 'title_fr' => 'Al-Iqlab (Conversion en Mim)', 'title_en' => 'Al-Iqlab (Conversion)',
    'rule_ar' => 'قلب النون الساكنة أو التنوين ميماً مخفاة بغنة إذا جاء بعدها حرف الباء (ب).',
    'example_ar' => 'مِن بَعْدِ — سَمِيعٌ بَصِيرٌ',
    'color' => 'border-s-teal-600'
  ],
  [
    'title_ar' => '4. الإخفاء الحقيقي', 'title_fr' => 'Al-Ikhfa (Dissimulation)', 'title_en' => 'Al-Ikhfa (Concealment)',
    'rule_ar' => 'النطق بالنون الساكنة أو التنوين بحالة وسط بين الإظهار والإدغام مع بقاء الغنة بمقدار حركتين عند 15 حرفاً.',
    'example_ar' => 'مِن شَرِّ — أَنزَلْنَاهُ — كُنتُمْ',
    'color' => 'border-s-emerald-800'
  ],
  [
    'title_ar' => '5. القلقلة', 'title_fr' => 'Al-Qalqalah (Écho)', 'title_en' => 'Al-Qalqalah (Echoing Bounce)',
    'rule_ar' => 'اهتزاز الصوت عند النطق بأحد حروف (ق ط ب ج د) إذا كانت ساكنة.',
    'example_ar' => 'قُلْ هُوَ اللَّهُ أَحَدٌ — الْفَلَقِ — لَمْ يَلِدْ',
    'color' => 'border-s-amber-600'
  ],
];

$hijriOccasions = [
  ['month' => '1 محرم', 'name_ar' => 'رأس السنة الهجرية', 'name_fr' => 'Nouvel An Hégirien', 'name_en' => 'Islamic New Year', 'note_ar' => 'بداية شهر الله المحرم وتاريخ الهجرة النبوية المباركة.'],
  ['month' => '10 محرم', 'name_ar' => 'يوم عاشوراء', 'name_fr' => 'Jour d\'Achoura', 'name_en' => 'Day of Ashura', 'note_ar' => 'يُسن صيامه مع التاسع شكراً لله على نجاة موسى عليه السلام.'],
  ['month' => '12 ربيع الأول', 'name_ar' => 'ذكرى المولد النبوي الشريف', 'name_fr' => 'Naissance du Prophète ﷺ', 'name_en' => 'Prophetic Birth Month', 'note_ar' => 'مناسبة لاستحضار السيرة النبوية واتباع سنته ﷺ.'],
  ['month' => '1 رمضان', 'name_ar' => 'بداية شهر رمضان المبارك', 'name_fr' => 'Début du Ramadan', 'name_en' => 'Start of Ramadan', 'note_ar' => 'شهر الصيام والقرآن، تفتح فيه أبواب الجنة.'],
  ['month' => '21-29 رمضان', 'name_ar' => 'العشر الأواخر وليلة القدر', 'name_fr' => 'Les 10 dernières nuits & Laylat al-Qadr', 'name_en' => 'Last 10 Nights & Laylat al-Qadr', 'note_ar' => 'ليلة خير من ألف شهر، تُلتمس في الأوتار من العشر الأواخر.'],
  ['month' => '1 شوال', 'name_ar' => 'عيد الفطر المبارك', 'name_fr' => 'Aïd al-Fitr', 'name_en' => 'Eid al-Fitr', 'note_ar' => 'يوم الجائزة والفرح بعد إتمام صيام رمضان وإخراج زكاة الفطر.'],
  ['month' => '9 ذو الحجة', 'name_ar' => 'يوم عرفة', 'name_fr' => 'Jour d\'Arafat', 'name_en' => 'Day of Arafah', 'note_ar' => 'أعظم أيام الدعاء، وصيامه لغير الحاج يكفر سنتين.'],
  ['month' => '10 ذو الحجة', 'name_ar' => 'عيد الأضحى المبارك', 'name_fr' => 'Aïd al-Adha', 'name_en' => 'Eid al-Adha', 'note_ar' => 'يوم النحر والأضحية وإحياء سنة الخليل إبراهيم عليه السلام.'],
];

$quizQuestions = [
  ['q' => 'ما السورة التي تعدل ثلث القرآن الكريم؟', 'opts' => ['سورة الفاتحة', 'سورة الإخلاص', 'سورة الملك', 'سورة الكوثر'], 'ans' => 1, 'exp' => 'أخبر النبي ﷺ أن سورة الإخلاص (قل هو الله أحد) تعدل ثلث القرآن.'],
  ['q' => 'في أي سنة هجرية وقعت غزوة بدر الكبرى؟', 'opts' => ['السنة الأولى', 'السنة الثانية', 'السنة الخامسة', 'السنة الثامنة'], 'ans' => 1, 'exp' => 'وقعت غزوة بدر الكبرى في 17 رمضان من السنة الثانية للهجرة.'],
  ['q' => 'من الصحابي الذي أشار بحفر الخندق في غزوة الأحزاب؟', 'opts' => ['عمر بن الخطاب', 'سلمان الفارسي', 'أبو بكر الصديق', 'خالد بن الوليد'], 'ans' => 1, 'exp' => 'أشار سلمان الفارسي رضي الله عنه بحفر الخندق لحماية المدينة.'],
  ['q' => 'ما أول ما نزل من القرآن الكريم على النبي ﷺ؟', 'opts' => ['سورة الفاتحة', 'أول سورة العلق', 'أول سورة المدثر', 'سورة العصر'], 'ans' => 1, 'exp' => 'أول ما نزل قوله تعالى: (اقْرَأْ بِاسْمِ رَبِّكَ الَّذِي خَلَقَ).'],
  ['q' => 'ما السورة التي تسمى بـ "عروس القرآن" أو "قلب القرآن" في بعض الآثار؟', 'opts' => ['سورة يس / الرحمن', 'سورة الفيل', 'سورة قريش', 'سورة التين'], 'ans' => 0, 'exp' => 'سورتا يس والرحمن من السور ذات الفضل العظيم في القلوب.'],
];
?>

<div class="space-y-6">
  <!-- Starry Academy Hero -->
  <section class="noor-starry-hero rounded-3xl p-5 sm:p-7 shadow-xl space-y-4">
    <div class="relative z-10">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-amber-200 text-xs font-semibold mb-2">
        <i data-lucide="graduation-cap" class="w-4 h-4"></i>
        <span><?= $lang === 'fr' ? 'Académie NOOR' : ($lang === 'en' ? 'NOOR Smart Academy' : 'أكاديمية نور الذكية') ?></span>
      </div>
      <h1 class="text-2xl sm:text-3xl font-extrabold">
        <?= $lang === 'fr' ? 'Mémorisation, Quiz, Tajwid & Calendrier Hégirien' : ($lang === 'en' ? 'Hifz Academy, Islamic Quiz, Tajweed & Hijri Calendar' : 'أكاديمية الحفظ، المسابقات، التجويد والتقويم الهجري') ?>
      </h1>
    </div>

    <div class="relative z-10 flex flex-nowrap overflow-x-auto sm:flex-wrap no-scrollbar pb-1 gap-2">
      <?php
      $tabs = [
        'hifz'     => [$lang === 'ar' ? 'أكاديمية حفظ القرآن' : 'Hifz Academy', 'book-open-check'],
        'tasmee'   => [$lang === 'ar' ? 'التسميع الصوتي (الميكروفون)' : 'Voice Tasmee Test', 'mic'],
        'khatmah'  => [$lang === 'ar' ? 'مخطط الختمة اليومي' : ($lang === 'fr' ? 'Planificateur Khatmah' : 'Daily Khatmah Planner'), 'calendar-check'],
        'quiz'     => [$lang === 'ar' ? 'المسابقات والشهادات' : 'Islamic Quiz', 'trophy'],
        'tajweed'  => [$lang === 'ar' ? 'تعلم التجويد' : 'Learn Tajweed', 'sparkles'],
        'calendar' => [$lang === 'ar' ? 'التقويم الإسلامي' : 'Hijri Calendar', 'calendar'],
      ];
      foreach ($tabs as $tKey => [$tLabel, $tIcon]):
        $isAct = $activeTab === $tKey;
      ?>
        <button type="button" onclick="NoorAcademy.tab('<?= $tKey ?>')" id="acad-btn-<?= $tKey ?>"
                class="acad-tab-btn whitespace-nowrap shrink-0 px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 transition <?= $isAct ? 'bg-amber-400 text-emerald-950 shadow' : 'bg-white/10 text-white hover:bg-white/20' ?>">
          <i data-lucide="<?= $tIcon ?>" class="w-4 h-4"></i>
          <span><?= htmlspecialchars($tLabel) ?></span>
        </button>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 1. Quran Hifz Academy -->
  <section id="acad-tab-hifz" class="acad-panel <?= $activeTab === 'hifz' ? '' : 'hidden' ?> space-y-5">
    <div class="noor-card p-5 space-y-4">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h2 class="text-lg font-extrabold"><?= $lang === 'ar' ? 'خطة الحفظ والمراجعة اليومية' : 'Daily Hifz & Revision Progress' ?></h2>
          <p class="text-xs opacity-75"><?= $lang === 'ar' ? 'اضغط على أي سورة لتسجيل إتمام حفظها ومتابعة نسبتك من الختمة' : 'Click any Surah to mark it memorized' ?></p>
        </div>
        <div class="text-end">
          <div id="hifz-acad-count" class="text-2xl font-extrabold text-emerald-800 dark:text-amber-300">0 / 114</div>
          <div class="text-[11px] opacity-70" id="hifz-acad-pct">0%</div>
        </div>
      </div>
      <div class="w-full bg-emerald-900/10 dark:bg-white/10 h-2.5 rounded-full overflow-hidden">
        <div id="hifz-acad-bar" class="bg-emerald-700 h-2.5 w-0 transition-all duration-300"></div>
      </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-2.5">
      <?php foreach ($surahs as $s): $num = (int)$s['number']; ?>
        <button type="button" onclick="NoorAcademy.toggleHifz(<?= $num ?>)" id="hifz-surah-<?= $num ?>"
                class="noor-card p-3 text-start text-xs font-bold hover:border-emerald-600/50 transition flex items-center justify-between gap-2">
          <span class="truncate"><?= $num ?>. <?= htmlspecialchars($lang === 'ar' ? $s['name'] : $s['englishName']) ?></span>
          <i data-lucide="check-circle-2" class="w-4 h-4 opacity-25 shrink-0 hifz-ic"></i>
        </button>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 2. Islamic Quiz & Certificate -->
  <section id="acad-tab-quiz" class="acad-panel <?= $activeTab === 'quiz' ? '' : 'hidden' ?> max-w-3xl mx-auto space-y-5">
    <div class="noor-card p-6 space-y-5">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-lg font-extrabold flex items-center gap-2">
          <i data-lucide="trophy" class="w-5 h-5 text-amber-600"></i>
          <span><?= $lang === 'ar' ? 'مسابقة نور في القرآن والسيرة' : 'NOOR Islamic Knowledge Quiz' ?></span>
        </h2>
        <span id="quiz-score-badge" class="noor-badge-gold text-xs font-bold px-3 py-1 rounded-full">0 / <?= count($quizQuestions) ?></span>
      </div>

      <div id="quiz-container" class="space-y-4"></div>

      <div id="quiz-cert-box" class="hidden pt-4 border-t border-emerald-900/10 dark:border-white/10 space-y-3 text-center">
        <div class="flex flex-wrap items-center justify-center gap-2">
          <input type="text" id="cert-user-name" placeholder="<?= $lang === 'ar' ? 'اكتب اسمك على الشهادة...' : 'Your name on certificate...' ?>"
                 class="px-4 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/15 text-sm">
          <button onclick="NoorAcademy.renderCert()" class="px-4 py-2 rounded-xl bg-emerald-800 text-white text-xs font-bold">
            <?= $lang === 'ar' ? 'إنشاء شهادة الإنجاز' : 'Generate Certificate' ?>
          </button>
          <button onclick="NoorAcademy.downloadCert()" class="px-4 py-2 rounded-xl bg-amber-500 text-emerald-950 text-xs font-extrabold">
            <?= $lang === 'ar' ? 'تحميل الشهادة PNG' : 'Download PNG' ?>
          </button>
        </div>
        <canvas id="cert-canvas" width="800" height="500" class="w-full max-w-xl mx-auto rounded-2xl shadow-xl border border-amber-500/40"></canvas>
      </div>
    </div>
  </section>

  <!-- 3. Learn Tajweed -->
  <section id="acad-tab-tajweed" class="acad-panel <?= $activeTab === 'tajweed' ? '' : 'hidden' ?> space-y-4">
    <div class="grid md:grid-cols-2 gap-4">
      <?php foreach ($tajweedLessons as $tj): ?>
        <div class="noor-card p-5 space-y-3 border-s-4 <?= $tj['color'] ?>">
          <div class="flex items-center justify-between gap-2">
            <h3 class="font-extrabold text-base"><?= htmlspecialchars($tj['title_' . $lang] ?? $tj['title_ar']) ?></h3>
            <button type="button" data-speak="<?= htmlspecialchars($tj['rule_ar'] . '. ' . $tj['example_ar'], ENT_QUOTES) ?>"
                    onclick="NoorApp.speakText(this.dataset.speak, 'ar')"
                    class="p-2 rounded-xl bg-emerald-700/10 text-emerald-800 dark:text-emerald-300">
              <i data-lucide="volume-2" class="w-4 h-4"></i>
            </button>
          </div>
          <p class="text-sm opacity-85 leading-relaxed"><?= htmlspecialchars($tj['rule_ar']) ?></p>
          <div class="p-3 rounded-xl bg-emerald-900/5 dark:bg-white/5 font-quran text-2xl text-emerald-900 dark:text-amber-200 text-center" dir="rtl">
            <?= htmlspecialchars($tj['example_ar']) ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 4. Islamic Hijri Calendar & Moon Sighting Note -->
  <section id="acad-tab-calendar" class="acad-panel <?= $activeTab === 'calendar' ? '' : 'hidden' ?> space-y-5">
    <div class="noor-card p-5 border-s-4 border-s-amber-500 space-y-2">
      <h2 class="font-extrabold text-base flex items-center gap-2">
        <i data-lucide="moon" class="w-5 h-5 text-amber-600"></i>
        <span><?= $lang === 'ar' ? 'توضيح اختلاف رؤية الهلال' : 'Note on Moon Sighting Differences' ?></span>
      </h2>
      <p class="text-xs sm:text-sm opacity-85 leading-relaxed">
        <?= $lang === 'ar'
          ? 'قد يختلف دخول الأشهر الهجرية (مثل رمضان وشوال وذي الحجة) بيوم واحد بين البلدان تبعاً لاعتماد الرؤية البصرية الشرعية للهلال أو الحساب الفلكي وتوافق المطالع؛ لذا يُنصح بمتابعة الجهة العلمية الرسمية في بلدك.'
          : 'Hijri month start dates (Ramadan, Shawwal, Dhul-Hijjah) may vary by 1 day across regions depending on local crescent moon sighting vs. astronomical calculation.' ?>
      </p>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <?php foreach ($hijriOccasions as $occ): ?>
        <div class="noor-card p-5 space-y-2">
          <span class="noor-badge-gold text-xs font-bold px-3 py-1 rounded-full inline-block"><?= htmlspecialchars($occ['month']) ?></span>
          <h3 class="font-extrabold text-base pt-1"><?= htmlspecialchars($occ['name_' . $lang] ?? $occ['name_ar']) ?></h3>
          <p class="text-xs opacity-75 leading-relaxed"><?= htmlspecialchars($occ['note_ar']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 5. Daily Khatmah Planner -->
  <section id="acad-tab-khatmah" class="acad-panel <?= $activeTab === 'khatmah' ? '' : 'hidden' ?> space-y-5">
    <div class="noor-card p-5 sm:p-6 space-y-5">
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
          <h2 class="text-xl font-extrabold flex items-center gap-2">
            <i data-lucide="calendar-check" class="w-5 h-5 text-emerald-700 dark:text-amber-300"></i>
            <span><?= $lang === 'fr' ? 'Planificateur quotidien de Khatmah (604 pages)' : ($lang === 'en' ? 'Daily Quran Khatmah Planner (604 Pages)' : 'مخطط الختمة اليومي التلقائي (604 صفحات)') ?></span>
          </h2>
          <p class="text-xs opacity-75 mt-1">
            <?= $lang === 'fr'
              ? 'Choisissez votre durée et obtenez automatiquement le nombre de pages après chaque prière.'
              : ($lang === 'en'
                ? 'Choose your target Khatmah duration to auto-calculate pages needed after each of the 5 prayers.'
                : 'اختر مدة الختمة ليحسب النظام تلقائياً عدد الصفحات المطلوب قراءتها يومياً وبعد كل صلاة.') ?>
          </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <?php foreach ([15, 30, 60, 90] as $daysOpt): ?>
            <button type="button" onclick="NoorAcademy.setKhatmahDays(<?= $daysOpt ?>)" data-khatmah-days="<?= $daysOpt ?>"
                    class="khatmah-day-btn px-3.5 py-2 rounded-xl text-xs font-extrabold border border-emerald-900/15 dark:border-white/15 hover:bg-emerald-700 hover:text-white transition">
              <?= $daysOpt ?> <?= $lang === 'ar' ? 'يوماً' : ($lang === 'fr' ? 'jours' : 'days') ?>
            </button>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-center">
        <div class="p-4 rounded-2xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/10 dark:border-white/10">
          <div class="text-[11px] opacity-70"><?= $lang === 'ar' ? 'الورد اليومي' : 'Daily Target' ?></div>
          <div id="khatmah-per-day" class="text-2xl font-extrabold text-emerald-800 dark:text-amber-300 mt-1">20</div>
          <div class="text-[11px] opacity-65"><?= $lang === 'ar' ? 'صفحة / يوم' : 'pages / day' ?></div>
        </div>
        <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/25">
          <div class="text-[11px] opacity-70"><?= $lang === 'ar' ? 'بعد كل صلاة' : 'Per Prayer (5x)' ?></div>
          <div id="khatmah-per-prayer" class="text-2xl font-extrabold text-amber-700 dark:text-amber-300 mt-1">4</div>
          <div class="text-[11px] opacity-65"><?= $lang === 'ar' ? 'صفحات / صلاة' : 'pages / prayer' ?></div>
        </div>
        <div class="p-4 rounded-2xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/10 dark:border-white/10">
          <div class="text-[11px] opacity-70"><?= $lang === 'ar' ? 'الصفحة الحالية' : 'Current Page' ?></div>
          <div id="khatmah-cur-page" class="text-2xl font-extrabold mt-1">0 / 604</div>
          <div class="text-[11px] opacity-65" id="khatmah-pct">0%</div>
        </div>
        <div class="p-4 rounded-2xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/10 dark:border-white/10">
          <div class="text-[11px] opacity-70"><?= $lang === 'ar' ? 'المتبقي للختمة' : 'Remaining' ?></div>
          <div id="khatmah-rem-pages" class="text-2xl font-extrabold mt-1">604</div>
          <div class="text-[11px] opacity-65"><?= $lang === 'ar' ? 'صفحة متبقية' : 'pages left' ?></div>
        </div>
      </div>

      <div class="w-full bg-emerald-900/10 dark:bg-white/10 h-3 rounded-full overflow-hidden">
        <div id="khatmah-bar" class="bg-gradient-to-r from-emerald-700 to-amber-500 h-3 w-0 transition-all duration-300"></div>
      </div>

      <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
        <div class="flex flex-wrap items-center gap-2">
          <button type="button" onclick="NoorAcademy.addKhatmahPages(null, true)" class="px-4 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-extrabold flex items-center gap-1.5">
            <i data-lucide="plus-circle" class="w-4 h-4"></i>
            <span id="khatmah-btn-prayer-label">+4 <?= $lang === 'ar' ? 'صفحات (ورد صلاة)' : 'Pages (Prayer Wird)' ?></span>
          </button>
          <button type="button" onclick="NoorAcademy.addKhatmahPages(null, false)" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-emerald-950 text-xs font-extrabold flex items-center gap-1.5">
            <i data-lucide="check-check" class="w-4 h-4"></i>
            <span id="khatmah-btn-day-label">+20 <?= $lang === 'ar' ? 'صفحة (ورد اليوم)' : 'Pages (Daily Wird)' ?></span>
          </button>
          <button type="button" onclick="NoorAcademy.openKhatmahInMushaf()" class="px-4 py-2.5 rounded-xl border border-emerald-700/35 text-xs font-bold flex items-center gap-1.5 hover:bg-emerald-700/10">
            <i data-lucide="book-open-check" class="w-4 h-4 text-amber-600"></i>
            <span><?= $lang === 'ar' ? 'متابعة القراءة في المصحف' : 'Open in Mushaf' ?></span>
          </button>
        </div>
        <button type="button" onclick="NoorAcademy.resetKhatmah()" class="text-xs font-bold text-rose-600 hover:underline">
          <?= $lang === 'ar' ? 'بدء ختمة جديدة' : 'Start New Khatmah' ?>
        </button>
      </div>
    </div>
  </section>

  <!-- 6. Voice Tasmee (Microphone Recitation Checker) -->
  <section id="acad-tab-tasmee" class="acad-panel <?= $activeTab === 'tasmee' ? '' : 'hidden' ?> max-w-4xl mx-auto space-y-5">
    <div class="noor-card p-5 sm:p-6 space-y-5">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h2 class="text-xl font-extrabold flex items-center gap-2">
            <i data-lucide="mic" class="w-5 h-5 text-emerald-700 dark:text-amber-300"></i>
            <span><?= $lang === 'ar' ? 'التسميع الصوتي الذكي للقرآن الكريم' : 'Voice Quran Recitation Test (Tasmee)' ?></span>
          </h2>
          <p class="text-xs opacity-75 mt-1">
            <?= $lang === 'ar'
              ? 'اختر السورة والآية، أخفِ النص، واضغط الميكروفون لتلاوتها ومطابقتها كلمة بكلمة.'
              : 'Select a Surah & Ayah, hide the text, and recite using your microphone to check word accuracy.' ?>
          </p>
        </div>
        <span id="tasmee-score-badge" class="noor-badge-gold text-xs font-extrabold px-3.5 py-1 rounded-full">--%</span>
      </div>

      <!-- Controls -->
      <div class="grid sm:grid-cols-12 gap-3 text-xs font-bold">
        <div class="sm:col-span-5">
          <label class="block mb-1 opacity-75"><?= $lang === 'ar' ? 'السورة' : 'Surah' ?></label>
          <select id="tasmee-surah" onchange="NoorAcademy.loadTasmeeSurah(this.value)"
                  class="w-full px-3 py-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/10 border border-emerald-900/15">
            <?php foreach ($surahs as $s): ?>
              <option value="<?= (int)$s['number'] ?>" <?= (int)$s['number'] === 1 ? 'selected' : '' ?>>
                <?= (int)$s['number'] ?>. <?= htmlspecialchars($lang === 'ar' ? $s['name'] : $s['englishName']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="sm:col-span-3">
          <label class="block mb-1 opacity-75"><?= $lang === 'ar' ? 'رقم الآية' : 'Ayah #' ?></label>
          <select id="tasmee-ayah" onchange="NoorAcademy.selectTasmeeAyah(this.value)"
                  class="w-full px-3 py-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/10 border border-emerald-900/15"></select>
        </div>
        <div class="sm:col-span-4 flex items-end gap-2">
          <button type="button" onclick="NoorAcademy.toggleTasmeeHide()" id="tasmee-hide-btn"
                  class="flex-1 py-2.5 px-3 rounded-xl bg-amber-500/15 text-amber-800 dark:text-amber-300 border border-amber-500/30 flex items-center justify-center gap-1.5">
            <i data-lucide="eye-off" class="w-4 h-4"></i>
            <span id="tasmee-hide-lbl"><?= $lang === 'ar' ? 'إخفاء الآية' : 'Hide Ayah' ?></span>
          </button>
          <button type="button" onclick="NoorAcademy.playTasmeeAyah()"
                  class="py-2.5 px-3 rounded-xl bg-emerald-800 text-white flex items-center gap-1.5" title="استماع للآية">
            <i data-lucide="volume-2" class="w-4 h-4"></i>
          </button>
        </div>
      </div>

      <!-- Target Ayah Display -->
      <div class="p-5 rounded-2xl border-2 border-dashed border-amber-500/40 bg-emerald-900/[0.03] dark:bg-white/[0.03] text-center space-y-2">
        <p id="tasmee-target-text" class="font-quran text-2xl sm:text-3xl leading-loose text-emerald-950 dark:text-amber-100 transition-all" dir="rtl">...</p>
        <p id="tasmee-hint-text" class="hidden text-xs font-bold text-amber-700 dark:text-amber-300" dir="rtl"></p>
      </div>

      <!-- Mic + Transcript Input -->
      <div class="space-y-3">
        <div class="flex flex-wrap items-center gap-2.5">
          <button type="button" onclick="NoorAcademy.toggleTasmeeMic()" id="tasmee-mic-btn"
                  class="px-5 py-3 rounded-2xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-extrabold flex items-center gap-2 shadow-lg transition">
            <i data-lucide="mic" class="w-4 h-4"></i>
            <span id="tasmee-mic-lbl"><?= $lang === 'ar' ? 'ابدأ التسميع بالميكروفون' : 'Start Mic Recitation' ?></span>
          </button>
          <button type="button" onclick="NoorAcademy.verifyTasmee()"
                  class="px-4 py-3 rounded-2xl bg-amber-400 hover:bg-amber-300 text-emerald-950 text-xs font-extrabold flex items-center gap-1.5">
            <i data-lucide="check-circle-2" class="w-4 h-4"></i>
            <span><?= $lang === 'ar' ? 'فحص ومطابقة التسميع' : 'Check Recitation' ?></span>
          </button>
          <button type="button" onclick="NoorAcademy.nextTasmeeAyah()"
                  class="px-4 py-3 rounded-2xl border border-emerald-900/15 dark:border-white/15 text-xs font-bold">
            <?= $lang === 'ar' ? 'الآية التالية ←' : 'Next Ayah' ?>
          </button>
          <span id="tasmee-mic-status" class="text-xs font-bold opacity-75"></span>
        </div>

        <textarea id="tasmee-spoken" rows="2" dir="rtl"
                  placeholder="<?= $lang === 'ar' ? 'سيظهر ما تتلوه هنا تلقائياً عند التحدث بالميكروفون (أو اكتب التسميع يدوياً للفحص)...' : 'Spoken Arabic text will appear here automatically...' ?>"
                  class="w-full p-3.5 rounded-2xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/15 font-quran text-xl leading-relaxed"></textarea>
      </div>

      <!-- Word-by-word Comparison Result -->
      <div id="tasmee-result-box" class="hidden p-4 rounded-2xl bg-emerald-900/5 dark:bg-white/5 space-y-2">
        <div class="text-xs font-extrabold opacity-80"><?= $lang === 'ar' ? 'نتيجة المطابقة كلمة بكلمة (الأخضر صحيح • الأحمر يحتاج مراجعة):' : 'Word Comparison:' ?></div>
        <div id="tasmee-words-diff" class="flex flex-wrap gap-2 font-quran text-2xl leading-loose" dir="rtl"></div>
      </div>
    </div>
  </section>
</div>

<script>
window.NoorAcademy = (function () {
  const quizData = <?= json_encode($quizQuestions, JSON_UNESCAPED_UNICODE) ?>;
  let memorized = JSON.parse(localStorage.getItem('noor_hifz_surahs') || '[]');
  let quizIdx = 0;
  let score = 0;

  function tab(name) {
    document.querySelectorAll('.acad-panel').forEach((p) => p.classList.add('hidden'));
    const el = document.getElementById('acad-tab-' + name);
    if (el) el.classList.remove('hidden');

    document.querySelectorAll('.acad-tab-btn').forEach((b) => {
      b.className = 'acad-tab-btn whitespace-nowrap shrink-0 px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 transition bg-white/10 text-white hover:bg-white/20';
    });
    const act = document.getElementById('acad-btn-' + name);
    if (act) act.className = 'acad-tab-btn whitespace-nowrap shrink-0 px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 transition bg-amber-400 text-emerald-950 shadow';
  }

  function renderHifz() {
    document.querySelectorAll('[id^="hifz-surah-"]').forEach((btn) => {
      const id = Number(btn.id.replace('hifz-surah-', ''));
      const on = memorized.includes(id);
      btn.classList.toggle('bg-emerald-800', on);
      btn.classList.toggle('text-white', on);
      const ic = btn.querySelector('.hifz-ic');
      if (ic) ic.classList.toggle('opacity-100', on);
    });
    const pct = Math.round((memorized.length / 114) * 100);
    document.getElementById('hifz-acad-count').textContent = `${memorized.length} / 114`;
    document.getElementById('hifz-acad-pct').textContent = `${pct}%`;
    document.getElementById('hifz-acad-bar').style.width = `${pct}%`;
  }

  function toggleHifz(id) {
    const idx = memorized.indexOf(id);
    if (idx === -1) memorized.push(id); else memorized.splice(idx, 1);
    localStorage.setItem('noor_hifz_surahs', JSON.stringify(memorized));
    renderHifz();
  }

  function renderQuiz() {
    const box = document.getElementById('quiz-container');
    if (!box) return;
    if (quizIdx >= quizData.length) {
      box.innerHTML = `<div class="p-5 rounded-2xl bg-emerald-800 text-white text-center font-bold">أتممت المسابقة بنجاح! نتيجتك: ${score} / ${quizData.length}</div>`;
      document.getElementById('quiz-cert-box').classList.remove('hidden');
      renderCert();
      return;
    }
    const q = quizData[quizIdx];
    box.innerHTML = `
      <div class="space-y-3">
        <div class="text-xs opacity-70">سؤال ${quizIdx + 1} من ${quizData.length}</div>
        <h3 class="text-lg font-extrabold">${q.q}</h3>
        <div class="grid sm:grid-cols-2 gap-2.5">
          ${q.opts.map((opt, i) => `
            <button type="button" onclick="NoorAcademy.answer(${i})" class="p-3.5 rounded-xl border border-emerald-900/15 dark:border-white/15 hover:bg-emerald-700 hover:text-white text-start text-sm font-bold transition">
              ${opt}
            </button>
          `).join('')}
        </div>
        <div id="quiz-feedback" class="text-xs font-semibold hidden"></div>
      </div>
    `;
  }

  function answer(choice) {
    const q = quizData[quizIdx];
    const fb = document.getElementById('quiz-feedback');
    if (choice === q.ans) score++;
    document.getElementById('quiz-score-badge').textContent = `${score} / ${quizData.length}`;
    if (fb) {
      fb.textContent = (choice === q.ans ? '✓ إجابة صحيحة: ' : '✗ الصواب: ') + q.exp;
      fb.classList.remove('hidden');
    }
    setTimeout(() => { quizIdx++; renderQuiz(); }, 1300);
  }

  function renderCert() {
    const canvas = document.getElementById('cert-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const name = document.getElementById('cert-user-name')?.value || 'طالب العلم';

    const grad = ctx.createLinearGradient(0, 0, 800, 500);
    grad.addColorStop(0, '#09221C');
    grad.addColorStop(1, '#165B48');
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, 800, 500);

    ctx.strokeStyle = '#C7A45B';
    ctx.lineWidth = 6;
    ctx.strokeRect(24, 24, 752, 452);

    ctx.fillStyle = '#E2C483';
    ctx.textAlign = 'center';
    ctx.font = 'bold 34px Cairo, sans-serif';
    ctx.fillText('شهادة إنجاز — منصة نور الإسلامية', 400, 110);

    ctx.fillStyle = '#FFFFFF';
    ctx.font = 'bold 26px Cairo, sans-serif';
    ctx.fillText('تُمنح هذه الشهادة إلى:', 400, 190);
    ctx.fillStyle = '#FDE68A';
    ctx.font = 'bold 40px Cairo, sans-serif';
    ctx.fillText(name, 400, 260);

    ctx.fillStyle = '#E2E8F0';
    ctx.font = 'bold 22px Cairo, sans-serif';
    ctx.fillText(`لاجتيازه المسابقة الإسلامية بنتيجة ${score} من ${quizData.length}`, 400, 340);
    ctx.fillStyle = '#C7A45B';
    ctx.font = 'bold 18px Cairo, sans-serif';
    ctx.fillText('NOOR Islamic Digital Platform', 400, 420);
  }

  function downloadCert() {
    const canvas = document.getElementById('cert-canvas');
    if (!canvas) return;
    const a = document.createElement('a');
    a.download = 'noor-certificate.png';
    a.href = canvas.toDataURL('image/png');
    a.click();
  }

  document.addEventListener('DOMContentLoaded', () => {
    renderHifz();
    renderQuiz();
    renderKhatmah();
    loadTasmeeSurah(1);
  });

  // Voice Tasmee Logic (Web Speech API Arabic + Offline Fallback)
  let tasmeeAyahs = [];
  let tasmeeIdx = 0;
  let tasmeeHidden = false;
  let recognition = null;
  let isListening = false;

  function normAr(s) {
    return (s || '')
      .replace(/[\u064B-\u065F\u0670\u06D6-\u06ED\u0640]/g, '')
      .replace(/[أإآٱ]/g, 'ا')
      .replace(/ى/g, 'ي')
      .replace(/ة/g, 'ه')
      .replace(/[^\u0621-\u064A\s]/g, ' ')
      .replace(/\s+/g, ' ')
      .trim();
  }

  async function loadTasmeeSurah(surahId) {
    const selAyah = document.getElementById('tasmee-ayah');
    if (selAyah) selAyah.innerHTML = '<option>...</option>';
    let ayahs = [];
    try {
      const res = await fetch(`https://api.alquran.cloud/v1/surah/${surahId}/quran-uthmani`);
      const json = await res.json();
      if (json?.data?.ayahs) ayahs = json.data.ayahs;
    } catch (_) {}

    if (!ayahs.length) {
      try {
        const offline = JSON.parse(localStorage.getItem('noor_offline_surahs') || '{}');
        if (offline[String(surahId)]?.uthmani?.ayahs) ayahs = offline[String(surahId)].uthmani.ayahs;
      } catch (_) {}
    }
    tasmeeAyahs = ayahs;
    if (selAyah && ayahs.length) {
      selAyah.innerHTML = ayahs.map((a, idx) => `<option value="${idx}">${a.numberInSurah}</option>`).join('');
      selectTasmeeAyah(0);
    }
  }

  function selectTasmeeAyah(idx) {
    tasmeeIdx = Number(idx) || 0;
    const a = tasmeeAyahs[tasmeeIdx];
    const targetEl = document.getElementById('tasmee-target-text');
    const hintEl = document.getElementById('tasmee-hint-text');
    const resBox = document.getElementById('tasmee-result-box');
    const spokenEl = document.getElementById('tasmee-spoken');
    if (!a || !targetEl) return;
    targetEl.textContent = a.text;
    targetEl.classList.toggle('blur-md', tasmeeHidden);
    targetEl.classList.toggle('select-none', tasmeeHidden);
    if (hintEl) {
      const firstWord = (a.text || '').split(' ')[0] || '';
      hintEl.textContent = (tasmeeHidden ? 'تلميح البداية: ' + firstWord + ' ...' : '');
      hintEl.classList.toggle('hidden', !tasmeeHidden);
    }
    if (resBox) resBox.classList.add('hidden');
    if (spokenEl) spokenEl.value = '';
    const badge = document.getElementById('tasmee-score-badge');
    if (badge) badge.textContent = '--%';
  }

  function nextTasmeeAyah() {
    if (tasmeeIdx < tasmeeAyahs.length - 1) {
      const sel = document.getElementById('tasmee-ayah');
      tasmeeIdx++;
      if (sel) sel.value = String(tasmeeIdx);
      selectTasmeeAyah(tasmeeIdx);
    }
  }

  function toggleTasmeeHide() {
    tasmeeHidden = !tasmeeHidden;
    const lbl = document.getElementById('tasmee-hide-lbl');
    if (lbl) lbl.textContent = tasmeeHidden ? <?= json_encode($lang === 'ar' ? 'إظهار الآية' : 'Show Ayah') ?> : <?= json_encode($lang === 'ar' ? 'إخفاء الآية' : 'Hide Ayah') ?>;
    selectTasmeeAyah(tasmeeIdx);
  }

  function playTasmeeAyah() {
    const a = tasmeeAyahs[tasmeeIdx];
    if (!a || !a.number) return;
    NoorApp.playTrack(`https://cdn.islamic.network/quran/audio/128/ar.alafasy/${a.number}.mp3`, `آية ${a.numberInSurah}`, 'Mishary Alafasy');
  }

  function toggleTasmeeMic() {
    const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
    const statusEl = document.getElementById('tasmee-mic-status');
    const micLbl = document.getElementById('tasmee-mic-lbl');
    const micBtn = document.getElementById('tasmee-mic-btn');
    if (!SR) {
      if (statusEl) statusEl.textContent = <?= json_encode($lang === 'ar' ? 'الميكروفون غير مدعوم في هذا المتصفح (استخدم Chrome أو اكتب النص يدوياً).' : 'SpeechRecognition not supported in this browser; type text instead.') ?>;
      return;
    }
    if (isListening && recognition) {
      recognition.stop();
      return;
    }
    recognition = new SR();
    recognition.lang = 'ar-SA';
    recognition.continuous = true;
    recognition.interimResults = true;
    recognition.onstart = () => {
      isListening = true;
      if (micBtn) micBtn.classList.add('bg-rose-600', 'animate-pulse');
      if (micLbl) micLbl.textContent = <?= json_encode($lang === 'ar' ? 'إيقاف الميكروفون' : 'Stop Mic') ?>;
      if (statusEl) statusEl.textContent = <?= json_encode($lang === 'ar' ? 'جارٍ الاستماع لتلاوتك...' : 'Listening...') ?>;
    };
    recognition.onresult = (event) => {
      let transcript = '';
      for (let i = 0; i < event.results.length; i++) {
        transcript += event.results[i][0].transcript + ' ';
      }
      const box = document.getElementById('tasmee-spoken');
      if (box) box.value = transcript.trim();
    };
    recognition.onerror = (ev) => {
      if (statusEl) statusEl.textContent = 'Mic error: ' + (ev.error || 'denied');
    };
    recognition.onend = () => {
      isListening = false;
      if (micBtn) micBtn.classList.remove('bg-rose-600', 'animate-pulse');
      if (micLbl) micLbl.textContent = <?= json_encode($lang === 'ar' ? 'ابدأ التسميع بالميكروفون' : 'Start Mic Recitation') ?>;
      if (document.getElementById('tasmee-spoken')?.value.trim()) verifyTasmee();
    };
    recognition.start();
  }

  function verifyTasmee() {
    const a = tasmeeAyahs[tasmeeIdx];
    const spokenRaw = document.getElementById('tasmee-spoken')?.value || '';
    const diffEl = document.getElementById('tasmee-words-diff');
    const resBox = document.getElementById('tasmee-result-box');
    const badge = document.getElementById('tasmee-score-badge');
    if (!a || !diffEl || !resBox) return;

    const origWords = (a.text || '').split(/\s+/).filter(Boolean);
    const spokenWords = normAr(spokenRaw).split(/\s+/).filter(Boolean);

    let matched = 0;
    let searchPtr = 0;
    diffEl.innerHTML = origWords.map((w) => {
      const nw = normAr(w);
      if (!nw) return `<span>${w}</span>`;
      const foundIdx = spokenWords.findIndex((sw, idx) => idx >= Math.max(0, searchPtr - 1) && (sw === nw || (nw.length > 3 && sw.includes(nw)) || (sw.length > 3 && nw.includes(sw))));
      if (foundIdx !== -1) {
        matched++;
        searchPtr = foundIdx + 1;
        return `<span class="px-2 py-0.5 rounded-lg bg-emerald-500/20 text-emerald-800 dark:text-emerald-300 font-bold">${w}</span>`;
      }
      return `<span class="px-2 py-0.5 rounded-lg bg-rose-500/20 text-rose-700 dark:text-rose-300 underline font-bold">${w}</span>`;
    }).join(' ');

    const pct = origWords.length ? Math.round((matched / origWords.length) * 100) : 0;
    if (badge) badge.textContent = `${pct}%`;
    resBox.classList.remove('hidden');
    if (tasmeeHidden && pct === 100) {
      const targetEl = document.getElementById('tasmee-target-text');
      if (targetEl) targetEl.classList.remove('blur-md');
    }
  }

  function getKhatmahState() {
    return {
      days: Number(localStorage.getItem('noor_khatmah_days') || 30),
      page: Number(localStorage.getItem('noor_khatmah_page') || 0)
    };
  }

  function renderKhatmah() {
    const { days, page } = getKhatmahState();
    const perDay = Math.ceil(604 / Math.max(1, days));
    const perPrayer = Math.max(1, Math.ceil(perDay / 5));
    const clampedPage = Math.min(604, Math.max(0, page));
    const pct = Math.round((clampedPage / 604) * 100);

    document.querySelectorAll('.khatmah-day-btn').forEach((btn) => {
      const active = Number(btn.dataset.khatmahDays) === days;
      btn.classList.toggle('bg-emerald-800', active);
      btn.classList.toggle('text-white', active);
    });

    const setTxt = (id, v) => { const e = document.getElementById(id); if (e) e.textContent = v; };
    setTxt('khatmah-per-day', perDay);
    setTxt('khatmah-per-prayer', perPrayer);
    setTxt('khatmah-cur-page', `${clampedPage} / 604`);
    setTxt('khatmah-pct', `${pct}%`);
    setTxt('khatmah-rem-pages', Math.max(0, 604 - clampedPage));
    setTxt('khatmah-btn-prayer-label', `+${perPrayer} ` + <?= json_encode($lang === 'ar' ? 'صفحات (ورد صلاة)' : 'Pages (Prayer)') ?>);
    setTxt('khatmah-btn-day-label', `+${perDay} ` + <?= json_encode($lang === 'ar' ? 'صفحة (ورد اليوم)' : 'Pages (Day)') ?>);
    const bar = document.getElementById('khatmah-bar');
    if (bar) bar.style.width = `${pct}%`;
  }

  function setKhatmahDays(d) {
    localStorage.setItem('noor_khatmah_days', String(d));
    renderKhatmah();
  }

  function addKhatmahPages(customAmount, isPrayerWird) {
    const { days, page } = getKhatmahState();
    const perDay = Math.ceil(604 / Math.max(1, days));
    const perPrayer = Math.max(1, Math.ceil(perDay / 5));
    const delta = customAmount ?? (isPrayerWird ? perPrayer : perDay);
    localStorage.setItem('noor_khatmah_page', String(Math.min(604, page + delta)));
    renderKhatmah();
  }

  function resetKhatmah() {
    localStorage.setItem('noor_khatmah_page', '0');
    renderKhatmah();
  }

  function openKhatmahInMushaf() {
    const { page } = getKhatmahState();
    localStorage.setItem('noor_mushaf_page', String(Math.max(1, Math.min(604, page + 1))));
    window.location.href = '?page=mushaf';
  }

  return {
    tab, toggleHifz, answer, renderCert, downloadCert, setKhatmahDays, addKhatmahPages, resetKhatmah, openKhatmahInMushaf,
    loadTasmeeSurah, selectTasmeeAyah, nextTasmeeAyah, toggleTasmeeHide, playTasmeeAyah, toggleTasmeeMic, verifyTasmee
  };
})();
</script>
