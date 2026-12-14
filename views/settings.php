<?php
use Noor\I18n;
use Noor\Repository;

$lang = I18n::lang();
$reciters = Repository::getReciters();
?>

<div class="space-y-6 max-w-4xl mx-auto">
  <!-- Starry Settings Hero -->
  <section class="noor-starry-hero rounded-3xl p-5 sm:p-7 shadow-xl">
    <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">
      <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-amber-200 text-xs font-semibold mb-2">
          <i data-lucide="settings" class="w-3.5 h-3.5"></i>
          <span><?= $lang === 'fr' ? 'Préférences & Personnalisation' : ($lang === 'en' ? 'Preferences & Personalization' : 'تخصيص التجربة والإعدادات') ?></span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold"><?= htmlspecialchars(I18n::t('nav_settings')) ?></h1>
        <p class="text-xs sm:text-sm text-emerald-100 mt-1">
          <?= $lang === 'fr'
            ? 'Apparence, horaires de prière, notifications d\'Adhan, hors-ligne et langue.'
            : ($lang === 'en'
              ? 'Manage appearance, prayer calculation, Adhan alerts, offline pack, and language.'
              : 'إدارة المظهر، القراءة، مواقيت الصلاة، صوت الأذان والتنبيهات، وحزمة العمل دون إنترنت.') ?>
        </p>
      </div>
    </div>
  </section>

  <!-- 1. Appearance, Language & Reading -->
  <section class="noor-card p-5 sm:p-6 space-y-5">
    <h2 class="text-lg font-extrabold flex items-center gap-2">
      <i data-lucide="palette" class="w-5 h-5 text-emerald-700 dark:text-amber-300"></i>
      <span><?= $lang === 'fr' ? 'Apparence, Langue & Lecture' : ($lang === 'en' ? 'Appearance, Language & Reading' : 'المظهر واللغة وإعدادات القراءة') ?></span>
    </h2>

    <div class="grid sm:grid-cols-2 gap-4">
      <!-- Theme Mode -->
      <div class="p-4 rounded-2xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/10 dark:border-white/10 flex items-center justify-between gap-3">
        <div>
          <div class="text-sm font-extrabold"><?= $lang === 'fr' ? 'Mode d\'affichage' : ($lang === 'en' ? 'Display Theme' : 'وضع الإضاءة') ?></div>
          <div id="settings-theme-lbl" class="text-xs opacity-70 mt-0.5">--</div>
        </div>
        <button type="button" onclick="NoorSettings.toggleTheme()" class="px-3.5 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold flex items-center gap-1.5">
          <i data-lucide="moon-star" class="w-4 h-4"></i>
          <span><?= $lang === 'ar' ? 'تبديل' : 'Switch' ?></span>
        </button>
      </div>

      <!-- Sepia Reading Mode -->
      <div class="p-4 rounded-2xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/10 dark:border-white/10 flex items-center justify-between gap-3">
        <div>
          <div class="text-sm font-extrabold"><?= $lang === 'fr' ? 'Mode Papier Chaud (Sepia)' : ($lang === 'en' ? 'Warm Paper (Sepia) Mode' : 'وضع الورق الدافئ للقراءة') ?></div>
          <div id="settings-sepia-lbl" class="text-xs opacity-70 mt-0.5">--</div>
        </div>
        <button type="button" onclick="NoorSettings.toggleSepia()" class="sepia-toggle-btn px-3.5 py-2 rounded-xl border border-amber-600/35 bg-[#F3E5C2]/60 text-amber-950 text-xs font-bold flex items-center gap-1.5">
          <i data-lucide="eye" class="w-4 h-4"></i>
          <span><?= $lang === 'ar' ? 'تفعيل / إيقاف' : 'Toggle' ?></span>
        </button>
      </div>
    </div>

    <!-- Language Selector -->
    <div class="p-4 rounded-2xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/10 dark:border-white/10 flex flex-wrap items-center justify-between gap-3">
      <div>
        <div class="text-sm font-extrabold"><?= $lang === 'fr' ? 'Langue de l\'application' : ($lang === 'en' ? 'App Language' : 'لغة التطبيق') ?></div>
        <div class="text-xs opacity-70"><?= $lang === 'ar' ? 'العربية (RTL) • الفرنسية • الإنجليزية' : 'Arabic • Français • English' ?></div>
      </div>
      <div class="flex items-center gap-2 text-xs font-bold">
        <a href="?page=settings&lang=ar" class="px-3.5 py-2 rounded-xl <?= $lang === 'ar' ? 'bg-emerald-800 text-white' : 'bg-white/70 dark:bg-white/10' ?>">العربية</a>
        <a href="?page=settings&lang=fr" class="px-3.5 py-2 rounded-xl <?= $lang === 'fr' ? 'bg-emerald-800 text-white' : 'bg-white/70 dark:bg-white/10' ?>">Français</a>
        <a href="?page=settings&lang=en" class="px-3.5 py-2 rounded-xl <?= $lang === 'en' ? 'bg-emerald-800 text-white' : 'bg-white/70 dark:bg-white/10' ?>">English</a>
      </div>
    </div>

    <!-- Quran Font Size & Default Reciter -->
    <div class="grid sm:grid-cols-2 gap-4">
      <div class="p-4 rounded-2xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/10 dark:border-white/10 space-y-2.5">
        <div class="flex items-center justify-between">
          <span class="text-sm font-extrabold"><?= $lang === 'ar' ? 'حجم خط القرآن والمصحف' : 'Quran Font Size' ?></span>
          <span id="settings-font-val" class="noor-badge-gold text-xs font-bold px-2.5 py-0.5 rounded-full">26px</span>
        </div>
        <input type="range" id="settings-font-range" min="18" max="40" value="26" oninput="NoorSettings.setFontSize(this.value)" class="w-full accent-emerald-700">
        <p id="settings-font-preview" class="font-quran text-center text-emerald-950 dark:text-amber-100 leading-loose" dir="rtl">بِسْمِ ٱللَّهِ ٱلرَّحْمَٰنِ ٱلرَّحِيمِ</p>
      </div>

      <div class="p-4 rounded-2xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/10 dark:border-white/10 space-y-2.5">
        <label class="block text-sm font-extrabold"><?= htmlspecialchars(I18n::t('select_reciter')) ?></label>
        <select id="settings-reciter-select" onchange="NoorSettings.setReciter(this.value)"
                class="w-full px-3 py-2.5 rounded-xl bg-white dark:bg-[#13231E] border border-emerald-900/15 text-xs font-bold">
          <?php foreach ($reciters as $r): ?>
            <option value="<?= htmlspecialchars($r['slug']) ?>"><?= htmlspecialchars($r['name_' . $lang] ?? $r['name_ar']) ?></option>
          <?php endforeach; ?>
        </select>
        <p class="text-[11px] opacity-70"><?= $lang === 'ar' ? 'يُستخدم افتراضياً عند فتح القرآن الكريم أو المصحف.' : 'Used as default reciter across Quran & Mushaf.' ?></p>
      </div>
    </div>
  </section>

  <!-- 2. Prayer Times, Location & Manual Offsets -->
  <section class="noor-card p-5 sm:p-6 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <h2 class="text-lg font-extrabold flex items-center gap-2">
        <i data-lucide="compass" class="w-5 h-5 text-amber-600"></i>
        <span><?= $lang === 'fr' ? 'Localisation & Horaires de prière' : ($lang === 'en' ? 'Location & Prayer Calculation' : 'الموقع وطريقة حساب مواقيت الصلاة') ?></span>
      </h2>
      <button type="button" onclick="NoorApp.detectLocation()" class="px-3.5 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold flex items-center gap-1.5">
        <i data-lucide="locate-fixed" class="w-4 h-4"></i>
        <span><?= htmlspecialchars(I18n::t('detect_location')) ?></span>
      </button>
    </div>

    <div class="grid sm:grid-cols-2 gap-4 text-xs">
      <div>
        <label class="block font-bold mb-1 opacity-75"><?= $lang === 'ar' ? 'المدينة الحالية' : 'Current City' ?></label>
        <div id="settings-city-display" class="px-3.5 py-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/5 font-extrabold">Makkah</div>
      </div>
      <div>
        <label class="block font-bold mb-1 opacity-75"><?= htmlspecialchars(I18n::t('calculation_method')) ?></label>
        <select id="settings-calc-method" onchange="NoorSettings.setMethod(this.value)"
                class="w-full px-3.5 py-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/10 border border-emerald-900/15 font-bold">
          <option value="4">Umm Al-Qura (Makkah)</option>
          <option value="3">Muslim World League (MWL)</option>
          <option value="12">UOIF (France)</option>
          <option value="2">ISNA (North America)</option>
          <option value="5">Egyptian General Authority</option>
        </select>
      </div>
    </div>

    <!-- Manual Minute Offsets -->
    <div class="pt-3 border-t border-emerald-900/10 dark:border-white/10 space-y-3">
      <div class="text-xs font-extrabold"><?= $lang === 'ar' ? 'تعديل دقائق المواقيت يدوياً (± دقيقة)' : 'Manual Prayer Offsets (minutes)' ?></div>
      <div class="grid grid-cols-5 gap-2 text-center text-xs">
        <?php foreach (['fajr' => 'fajr', 'dhuhr' => 'dhuhr', 'asr' => 'asr', 'maghrib' => 'maghrib', 'isha' => 'isha'] as $ok => $tKey): ?>
          <div class="p-2 rounded-xl bg-emerald-900/5 dark:bg-white/5">
            <label class="block text-[11px] font-bold mb-1"><?= htmlspecialchars(I18n::t($tKey)) ?></label>
            <input type="number" id="offset-<?= $ok ?>" min="-30" max="30" value="0"
                   class="w-full text-center py-1 rounded-lg bg-white dark:bg-[#13231E] border border-emerald-900/15 font-bold">
          </div>
        <?php endforeach; ?>
      </div>
      <button type="button" onclick="NoorSettings.saveOffsets()" class="px-4 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-emerald-950 text-xs font-extrabold">
        <?= $lang === 'ar' ? 'حفظ تعديلات المواقيت وتحديث التنبيهات' : 'Save Offsets & Update Alerts' ?>
      </button>
    </div>
  </section>

  <!-- 3. Adhan & Notifications -->
  <section class="noor-card p-5 sm:p-6 space-y-4">
    <h2 class="text-lg font-extrabold flex items-center gap-2">
      <i data-lucide="bell-ring" class="w-5 h-5 text-amber-600"></i>
      <span><?= $lang === 'fr' ? 'Adhan & Notifications' : ($lang === 'en' ? 'Adhan & Notifications' : 'الأذان والتنبيهات') ?></span>
    </h2>

    <div class="grid sm:grid-cols-2 gap-4 items-center">
      <div>
        <label class="block text-xs font-bold mb-1.5 opacity-75"><?= $lang === 'ar' ? 'صوت الأذان الافتراضي' : 'Default Adhan Sound' ?></label>
        <select id="settings-adhan-select" onchange="NoorSettings.setAdhan(this.value)"
                class="w-full px-3.5 py-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/10 border border-emerald-900/15 text-xs font-bold">
          <option value="https://www.islamcan.com/audio/adhan/azan1.mp3"><?= $lang === 'ar' ? 'أذان مكة المكرمة' : 'Adhan Makkah' ?></option>
          <option value="https://www.islamcan.com/audio/adhan/azan2.mp3"><?= $lang === 'ar' ? 'أذان المدينة المنورة' : 'Adhan Madinah' ?></option>
          <option value="https://www.islamcan.com/audio/adhan/azan3.mp3"><?= $lang === 'ar' ? 'أذان المسجد الأقصى' : 'Adhan Al-Aqsa' ?></option>
        </select>
      </div>
      <div class="flex flex-wrap items-center gap-2 pt-4 sm:pt-5">
        <button type="button" onclick="NoorApp.enableAutoAdhan()" class="px-3.5 py-2.5 rounded-xl bg-emerald-800 text-white text-xs font-bold flex items-center gap-1.5">
          <i data-lucide="bell" class="w-4 h-4"></i>
          <span><?= $lang === 'ar' ? 'تفعيل التنبيهات والصوت' : 'Enable Alerts' ?></span>
        </button>
        <button type="button" onclick="NoorApp.testPrayerNotification()" class="px-3.5 py-2.5 rounded-xl bg-emerald-700/15 text-emerald-800 dark:text-emerald-200 text-xs font-bold flex items-center gap-1.5">
          <i data-lucide="bell-ring" class="w-4 h-4"></i>
          <span><?= $lang === 'ar' ? 'اختبار الإشعار' : 'Test Alert' ?></span>
        </button>
        <button type="button" onclick="NoorSettings.testAdhan()" class="px-3.5 py-2.5 rounded-xl bg-amber-500/20 text-amber-900 dark:text-amber-300 text-xs font-bold flex items-center gap-1.5">
          <i data-lucide="volume-2" class="w-4 h-4"></i>
          <span><?= $lang === 'ar' ? 'تجربة الأذان' : 'Test Adhan' ?></span>
        </button>
      </div>
      <div id="settings-notif-status" class="sm:col-span-2 text-xs font-semibold opacity-75"></div>
    </div>

    <label class="flex items-center justify-between p-3.5 rounded-2xl bg-emerald-900/5 dark:bg-white/5 cursor-pointer">
      <div>
        <div class="text-xs font-extrabold"><?= $lang === 'ar' ? 'تذكير أذكار الصباح والمساء تلقائياً' : 'Auto Morning & Evening Azkar Reminder' ?></div>
        <div class="text-[11px] opacity-70"><?= $lang === 'ar' ? 'ينبهك تلقائياً عند صلاة الفجر والمغرب' : 'Reminds at Fajr and Maghrib' ?></div>
      </div>
      <input type="checkbox" id="settings-auto-azkar" onchange="NoorApp.toggleAutoAzkar(this.checked)" class="w-4 h-4 accent-emerald-700">
    </label>
  </section>

  <!-- 4. Offline Pack, Server & Reset -->
  <section class="noor-card p-5 sm:p-6 space-y-4">
    <h2 class="text-lg font-extrabold flex items-center gap-2">
      <i data-lucide="hard-drive" class="w-5 h-5 text-emerald-700 dark:text-emerald-300"></i>
      <span><?= $lang === 'fr' ? 'Hors-ligne & Stockage' : ($lang === 'en' ? 'Offline Pack & Storage' : 'العمل دون إنترنت وإدارة البيانات') ?></span>
    </h2>

    <div class="flex flex-wrap items-center justify-between gap-3 p-4 rounded-2xl bg-emerald-900/5 dark:bg-white/5">
      <div>
        <div class="text-sm font-extrabold"><?= $lang === 'ar' ? 'حزمة السور والأذكار دون إنترنت' : 'Offline Surahs & Azkar Pack' ?></div>
        <div id="offline-pack-label" class="text-xs opacity-70 mt-0.5"><?= $lang === 'ar' ? 'تتيح القراءة عند انقطاع الشبكة' : 'Read core Surahs & Azkar offline' ?></div>
      </div>
      <button type="button" onclick="NoorApp.downloadOfflinePack()" class="px-4 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold flex items-center gap-1.5">
        <i data-lucide="download-cloud" class="w-4 h-4"></i>
        <span><?= $lang === 'ar' ? 'تحميل / تحديث الحزمة' : 'Download Pack' ?></span>
      </button>
    </div>

    <div class="grid sm:grid-cols-12 gap-3 items-end">
      <div class="sm:col-span-9">
        <label class="block text-xs font-bold mb-1 opacity-75"><?= $lang === 'ar' ? 'رابط خادم البيانات (API Server URL)' : 'Remote API Server URL' ?></label>
        <input type="url" id="settings-api-base" placeholder="https://noor-h.gt.tc"
               class="w-full px-3.5 py-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/15 text-xs font-mono">
      </div>
      <div class="sm:col-span-3">
        <button type="button" onclick="NoorSettings.saveApiBase()" class="w-full py-2.5 rounded-xl bg-emerald-800 text-white text-xs font-bold">
          <?= htmlspecialchars(I18n::t('save')) ?>
        </button>
      </div>
    </div>

    <div class="pt-3 border-t border-emerald-900/10 dark:border-white/10 space-y-3">
      <div class="flex flex-wrap items-center justify-between gap-3 p-4 rounded-2xl bg-amber-500/10 border border-amber-500/25">
        <div>
          <div class="text-sm font-extrabold flex items-center gap-2">
            <i data-lucide="refresh-cw" class="w-4 h-4 text-amber-600 dark:text-amber-300"></i>
            <span><?= $lang === 'fr' ? 'Mises à jour de l\'application' : ($lang === 'en' ? 'App Updates' : 'تحديثات التطبيق المباشرة') ?></span>
          </div>
          <div id="settings-update-status" class="text-xs opacity-75 mt-0.5">
            <?= $lang === 'ar' ? 'الإصدار المثبّت: v1.0.2' : 'Installed version: v1.0.2' ?>
          </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <button type="button" onclick="NoorApp.checkForAppUpdates(true)"
                  class="px-3.5 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold flex items-center gap-1.5">
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
            <span><?= $lang === 'fr' ? 'Vérifier' : ($lang === 'en' ? 'Check for Updates' : 'فحص التحديثات') ?></span>
          </button>
          <button type="button" id="settings-download-update-btn" onclick="NoorApp.openUpdateDownload()"
                  class="hidden px-3.5 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-emerald-950 text-xs font-extrabold flex items-center gap-1.5">
            <i data-lucide="download" class="w-3.5 h-3.5"></i>
            <span><?= $lang === 'ar' ? 'تحميل التحديث' : 'Download Update' ?></span>
          </button>
        </div>
      </div>

      <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
        <div class="text-xs opacity-75">
          <strong id="settings-app-ver-lbl">NOOR v1.0.2</strong> • <?= $lang === 'ar' ? 'تصميم وتطوير: حمزة أبو بكر الصديق' : 'By Hamza Aboubakr Esseddik' ?>
        </div>
        <button type="button" onclick="NoorSettings.resetDefaults()" class="px-3.5 py-2 rounded-xl border border-rose-500/40 text-rose-600 dark:text-rose-400 text-xs font-bold hover:bg-rose-500/10">
          <?= $lang === 'ar' ? 'استعادة الإعدادات الافتراضية' : 'Reset Default Settings' ?>
        </button>
      </div>
    </div>
  </section>
</div>

<script>
window.NoorSettings = (function () {
  const lang = document.documentElement.lang || 'ar';

  function refreshUI() {
    const theme = localStorage.getItem('noor_theme') || 'light';
    const themeEl = document.getElementById('settings-theme-lbl');
    if (themeEl) {
      themeEl.textContent = theme === 'dark'
        ? (lang === 'ar' ? 'الوضع الليلي مفعّل' : 'Dark Mode Active')
        : (lang === 'ar' ? 'الوضع النهاري مفعّل' : 'Light Mode Active');
    }

    const sepia = localStorage.getItem('noor_sepia_mode') === '1';
    const sepiaEl = document.getElementById('settings-sepia-lbl');
    if (sepiaEl) {
      sepiaEl.textContent = sepia
        ? (lang === 'ar' ? 'مفعّل' : 'Enabled')
        : (lang === 'ar' ? 'غير مفعّل' : 'Disabled');
    }

    const font = Number(localStorage.getItem('noor_quran_font') || 26);
    const range = document.getElementById('settings-font-range');
    const fontVal = document.getElementById('settings-font-val');
    const preview = document.getElementById('settings-font-preview');
    if (range) range.value = font;
    if (fontVal) fontVal.textContent = font + 'px';
    if (preview) preview.style.fontSize = font + 'px';

    const rec = localStorage.getItem('noor_reciter') || 'mishaari_raashid_al_3afaasee';
    const recSel = document.getElementById('settings-reciter-select');
    if (recSel) recSel.value = rec;

    try {
      const loc = JSON.parse(localStorage.getItem('noor_location') || '{}');
      const cityEl = document.getElementById('settings-city-display');
      const methEl = document.getElementById('settings-calc-method');
      if (cityEl && loc.city) cityEl.textContent = loc.city;
      if (methEl && loc.method) methEl.value = String(loc.method);
    } catch (_) {}

    try {
      const offs = JSON.parse(localStorage.getItem('noor_offsets') || '{}');
      ['fajr', 'dhuhr', 'asr', 'maghrib', 'isha'].forEach((k) => {
        const inp = document.getElementById('offset-' + k);
        if (inp) inp.value = Number(offs[k] || 0);
      });
    } catch (_) {}

    const adhanSel = document.getElementById('settings-adhan-select');
    if (adhanSel) adhanSel.value = localStorage.getItem('noor_adhan_url') || 'https://www.islamcan.com/audio/adhan/azan1.mp3';

    const autoAz = document.getElementById('settings-auto-azkar');
    if (autoAz) autoAz.checked = localStorage.getItem('noor_auto_azkar_reminder') === '1';

    const apiInp = document.getElementById('settings-api-base');
    if (apiInp) apiInp.value = localStorage.getItem('noor_api_base') || 'https://noor-h.gt.tc';

    if (window.NoorNative && window.NoorNative.getAppInfo) {
      window.NoorNative.getAppInfo().then((info) => {
        const verLbl = document.getElementById('settings-app-ver-lbl');
        const updSt = document.getElementById('settings-update-status');
        const v = info?.version || '1.0.2';
        if (verLbl) verLbl.textContent = `NOOR v${v}`;
        if (updSt) updSt.textContent = lang === 'ar' ? `الإصدار المثبّت: v${v}` : `Installed version: v${v}`;
      }).catch(() => {});
    }

    if (window.NoorNative && window.NoorNative.getNotificationDiagnostics) {
      window.NoorNative.getNotificationDiagnostics().then((diag) => {
        const stEl = document.getElementById('settings-notif-status');
        if (!stEl || !diag) return;
        if (diag.display === 'granted') {
          stEl.textContent = diag.exactAlarm === 'denied'
            ? (lang === 'ar' ? `الإشعارات مفعّلة (${diag.pendingCount} مجدول) — يُنصح بتفعيل إذن المنبه الدقيق` : `Alerts active (${diag.pendingCount}) — enable exact alarm`)
            : (lang === 'ar' ? `إشعارات الصلاة مفعّلة ✓ (${diag.pendingCount} إشعار مجدول)` : `Prayer alerts active ✓ (${diag.pendingCount} scheduled)`);
        } else if (diag.display === 'denied') {
          stEl.textContent = lang === 'ar' ? 'الإشعارات مرفوضة من إعدادات الجهاز — اضغط تفعيل أو امنح الإذن من الإعدادات' : 'Notifications denied in device settings';
        }
      }).catch(() => {});
    }
  }

  function toggleTheme() { NoorApp.toggleTheme(); refreshUI(); }
  function toggleSepia() { NoorApp.toggleSepia(); refreshUI(); }

  function setFontSize(val) {
    const v = Math.min(40, Math.max(18, Number(val) || 26));
    localStorage.setItem('noor_quran_font', String(v));
    localStorage.setItem('noor_mushaf_font', String(v));
    refreshUI();
  }

  function setReciter(slug) {
    localStorage.setItem('noor_reciter', slug);
  }

  function setMethod(method) {
    try {
      const loc = JSON.parse(localStorage.getItem('noor_location') || '{"city":"Makkah","lat":21.4225,"lng":39.8262,"method":4}');
      NoorApp.setCity(loc.city || 'Makkah', loc.lat || 21.4225, loc.lng || 39.8262, Number(method));
    } catch (_) {}
  }

  function saveOffsets() {
    const offs = {};
    ['fajr', 'dhuhr', 'asr', 'maghrib', 'isha'].forEach((k) => {
      offs[k] = Number(document.getElementById('offset-' + k)?.value || 0);
    });
    NoorApp.setOffsets(offs);
    alert(lang === 'ar' ? 'تم حفظ تعديلات المواقيت ✓' : 'Prayer offsets saved ✓');
  }

  function setAdhan(url) {
    localStorage.setItem('noor_adhan_url', url);
  }

  function testAdhan() {
    const url = document.getElementById('settings-adhan-select')?.value || 'https://www.islamcan.com/audio/adhan/azan1.mp3';
    NoorApp.playTrack(url, 'Adhan | الأذان', 'NOOR Prayer Alert');
  }

  function saveApiBase() {
    const val = (document.getElementById('settings-api-base')?.value || '').trim();
    if (val) localStorage.setItem('noor_api_base', val);
    else localStorage.removeItem('noor_api_base');
    alert(lang === 'ar' ? 'تم حفظ رابط الخادم ✓' : 'Server URL saved ✓');
  }

  function resetDefaults() {
    const msg = lang === 'ar' ? 'هل تريد استعادة الإعدادات الافتراضية؟' : 'Reset all settings to defaults?';
    if (!confirm(msg)) return;
    ['noor_theme', 'noor_sepia_mode', 'noor_quran_font', 'noor_mushaf_font', 'noor_offsets', 'noor_adhan_url', 'noor_auto_azkar_reminder', 'noor_api_base'].forEach((k) => {
      localStorage.removeItem(k);
    });
    NoorApp.applyTheme('light');
    refreshUI();
  }

  document.addEventListener('DOMContentLoaded', refreshUI);
  return { toggleTheme, toggleSepia, setFontSize, setReciter, setMethod, saveOffsets, setAdhan, testAdhan, saveApiBase, resetDefaults };
})();
</script>
