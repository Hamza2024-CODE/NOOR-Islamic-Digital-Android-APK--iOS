<?php
use Noor\I18n;
$lang = I18n::lang();
?>

<div class="space-y-6">
  <!-- Starry Prayer Hero + 5 Atmospheric Sky Circles -->
  <section class="noor-starry-hero rounded-3xl p-5 sm:p-7 shadow-xl">
    <div class="relative z-10 flex flex-wrap items-center justify-between gap-4 mb-6">
      <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-amber-200 text-xs font-semibold mb-2">
          <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
          <span id="current-city-label">Makkah</span>
          <span>•</span>
          <span id="hijri-date-display"><?= date('d M Y') ?></span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold"><?= htmlspecialchars(I18n::t('prayer_title')) ?></h1>
        <p class="text-xs sm:text-sm text-emerald-100 mt-1"><?= htmlspecialchars(I18n::t('prayer_subtitle')) ?></p>
      </div>

      <div class="bg-white/10 backdrop-blur-md rounded-2xl px-5 py-3 border border-white/15 text-end">
        <div class="text-[11px] text-emerald-200"><?= htmlspecialchars(I18n::t('next_prayer')) ?></div>
        <div class="flex items-baseline gap-2.5 justify-end">
          <span id="next-prayer-name" class="text-xl font-extrabold text-amber-300"><?= htmlspecialchars(I18n::t('dhuhr')) ?></span>
          <span id="next-prayer-time" class="text-sm text-white/85">--:--</span>
        </div>
        <div id="next-prayer-countdown" class="text-2xl font-mono font-bold tracking-wider">--:--:--</div>
      </div>
    </div>

    <!-- 5 Atmospheric Sky Prayer Cards -->
    <div class="relative z-10 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 text-center">
      <?php
      $prayerCards = [
        'Fajr' => ['fajr', 'sky-fajr', 'sunrise'],
        'Sunrise' => ['sunrise', 'sky-asr', 'sun-medium'],
        'Dhuhr' => ['dhuhr', 'sky-dhuhr', 'sun'],
        'Asr' => ['asr', 'sky-asr', 'sun'],
        'Maghrib' => ['maghrib', 'sky-maghrib', 'sunset'],
        'Isha' => ['isha', 'sky-isha', 'moon'],
      ];
      foreach ($prayerCards as $pKey => [$tKey, $skyCls, $icon]):
      ?>
        <div class="rounded-2xl bg-white/10 backdrop-blur-sm border border-white/15 p-3.5 flex flex-col items-center gap-2">
          <div class="sky-circle <?= $skyCls ?>">
            <i data-lucide="<?= $icon ?>" class="w-4 h-4"></i>
          </div>
          <div class="text-xs font-bold text-emerald-100"><?= htmlspecialchars(I18n::t($tKey)) ?></div>
          <div data-prayer-time="<?= $pKey ?>" class="text-lg font-extrabold font-mono text-amber-200">--:--</div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Location Auto-Detect & Worldwide Search -->
  <div class="noor-card p-5 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <h2 class="font-extrabold text-base flex items-center gap-2">
        <i data-lucide="globe" class="w-5 h-5 text-emerald-700 dark:text-emerald-300"></i>
        <span><?= $lang === 'fr' ? 'Localisation & Méthode de calcul' : ($lang === 'en' ? 'Location & Calculation Method' : 'تحديد الموقع وطريقة الحساب') ?></span>
      </h2>
      <div class="flex flex-wrap items-center gap-2">
        <span id="location-status" class="text-xs font-semibold text-emerald-700 dark:text-amber-300"></span>
        <button onclick="NoorApp.detectLocation()" class="px-4 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold flex items-center gap-2">
          <i data-lucide="locate-fixed" class="w-4 h-4"></i>
          <span><?= htmlspecialchars(I18n::t('detect_location')) ?></span>
        </button>
      </div>
    </div>

    <div class="relative">
      <input type="search"
             oninput="clearTimeout(window._cityTimer); window._cityTimer = setTimeout(() => NoorApp.searchCityWorldwide(this.value), 350)"
             placeholder="<?= $lang === 'fr' ? 'Rechercher n\'importe quelle ville ou pays...' : ($lang === 'en' ? 'Search any city or country worldwide...' : 'ابحث عن أي مدينة أو دولة في العالم (الجزائر، الرباط، الرياض، باريس...)') ?>"
             class="w-full px-4 py-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/15 text-sm">
      <div id="worldwide-city-results" class="mt-1 rounded-xl bg-white dark:bg-[#162621] shadow-lg border border-emerald-900/10 max-h-56 overflow-y-auto"></div>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label class="block text-xs font-bold mb-1.5 opacity-75"><?= htmlspecialchars(I18n::t('select_city')) ?></label>
        <select id="city-preset-select" onchange="const o=this.selectedOptions[0]; NoorApp.setCity(o.text, o.dataset.lat, o.dataset.lng, document.getElementById('calc-method-select').value)"
                class="w-full px-3.5 py-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/10 border border-emerald-900/15 text-sm font-semibold">
          <option data-lat="21.4225" data-lng="39.8262">Makkah / مكة المكرمة (Saudi Arabia)</option>
          <option data-lat="24.4672" data-lng="39.6111">Madinah / المدينة المنورة (Saudi Arabia)</option>
          <option data-lat="24.7136" data-lng="46.6753">Riyadh / الرياض (Saudi Arabia)</option>
          <option data-lat="25.2048" data-lng="55.2708">Dubai / دبي (UAE)</option>
          <option data-lat="25.2854" data-lng="51.5310">Doha / الدوحة (Qatar)</option>
          <option data-lat="29.3759" data-lng="47.9774">Kuwait City / الكويت (Kuwait)</option>
          <option data-lat="31.9454" data-lng="35.9284">Amman / عمّان (Jordan)</option>
          <option data-lat="31.7683" data-lng="35.2137">Al-Quds / القدس (Palestine)</option>
          <option data-lat="33.3152" data-lng="44.3661">Baghdad / بغداد (Iraq)</option>
          <option data-lat="30.0444" data-lng="31.2357">Cairo / القاهرة (Egypt)</option>
          <option data-lat="36.8065" data-lng="10.1815">Tunis / تونس (Tunisia)</option>
          <option data-lat="36.7538" data-lng="3.0588">Algiers / الجزائر (Algeria)</option>
          <option data-lat="33.5731" data-lng="-7.5898">Casablanca / الدار البيضاء (Morocco)</option>
          <option data-lat="34.0209" data-lng="-6.8416">Rabat / الرباط (Morocco)</option>
          <option data-lat="41.0082" data-lng="28.9784">Istanbul / إسطنبول (Turkey)</option>
          <option data-lat="48.8566" data-lng="2.3522">Paris / باريس (France)</option>
          <option data-lat="45.7640" data-lng="4.8357">Lyon / ليون (France)</option>
          <option data-lat="51.5074" data-lng="-0.1278">London / لندن (UK)</option>
          <option data-lat="52.5200" data-lng="13.4050">Berlin / برلين (Germany)</option>
          <option data-lat="40.4168" data-lng="-3.7038">Madrid / مدريد (Spain)</option>
          <option data-lat="40.7128" data-lng="-74.0060">New York / نيويورك (USA)</option>
          <option data-lat="43.6532" data-lng="-79.3832">Toronto / تورونتو (Canada)</option>
          <option data-lat="3.1390" data-lng="101.6869">Kuala Lumpur / كوالالمبور (Malaysia)</option>
          <option data-lat="-6.2088" data-lng="106.8456">Jakarta / جاكرتا (Indonesia)</option>
          <option data-lat="33.6844" data-lng="73.0479">Islamabad / إسلام آباد (Pakistan)</option>
          <option data-lat="14.7167" data-lng="-17.4677">Dakar / داكار (Senegal)</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-bold mb-1.5 opacity-75"><?= htmlspecialchars(I18n::t('calculation_method')) ?></label>
        <select id="calc-method-select" onchange="const c=document.getElementById('city-preset-select').selectedOptions[0]; NoorApp.setCity(c.text, c.dataset.lat, c.dataset.lng, this.value)"
                class="w-full px-3.5 py-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/10 border border-emerald-900/15 text-sm font-semibold">
          <option value="4">Umm Al-Qura (Makkah)</option>
          <option value="3">Muslim World League (MWL)</option>
          <option value="12">UOIF (France)</option>
          <option value="2">ISNA (North America)</option>
          <option value="5">Egyptian General Authority</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Notifications, Adhan Upload & Qibla Compass -->
  <div class="grid md:grid-cols-2 gap-5">
    <div class="noor-card p-6 space-y-4">
      <h2 class="text-lg font-extrabold flex items-center gap-2">
        <i data-lucide="bell-ring" class="w-5 h-5 text-amber-600"></i>
        <span><?= htmlspecialchars(I18n::t('enable_notifications')) ?></span>
      </h2>
      <div class="flex flex-wrap items-center gap-2.5">
        <button type="button" onclick="NoorApp.requestNotificationPermission()" class="px-4 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold flex items-center gap-1.5">
          <i data-lucide="bell-check" class="w-4 h-4"></i>
          <span><?= htmlspecialchars(I18n::t('enable_notifications')) ?></span>
        </button>
        <button type="button" onclick="NoorApp.testPrayerNotification()" class="px-3.5 py-2.5 rounded-xl bg-amber-500/20 text-amber-800 dark:text-amber-300 text-xs font-bold flex items-center gap-1.5">
          <i data-lucide="send" class="w-3.5 h-3.5"></i>
          <span><?= $lang === 'ar' ? 'تجربة إشعار الصلاة' : 'Test Notification' ?></span>
        </button>
      </div>
      <div id="notif-status" class="text-xs opacity-75 font-semibold"></div>

      <div class="pt-3 border-t border-emerald-900/10 dark:border-white/10 space-y-3">
        <div class="flex items-center justify-between gap-2">
          <label class="text-xs font-bold opacity-80">
            <?= $lang === 'fr' ? 'Son de l\'Adhan' : ($lang === 'en' ? 'Adhan Audio' : 'صوت الأذان') ?>
          </label>
          <div class="flex items-center gap-2">
            <button type="button" onclick="AdhanManager.playSelected()" class="px-3 py-1.5 rounded-xl bg-amber-500/20 text-amber-800 dark:text-amber-300 text-xs font-bold flex items-center gap-1.5">
              <i data-lucide="volume-2" class="w-4 h-4"></i>
              <span><?= $lang === 'fr' ? 'Tester l\'Adhan' : ($lang === 'en' ? 'Test Adhan' : 'تشغيل الأذان الآن') ?></span>
            </button>
            <button type="button" onclick="NoorApp.triggerAdhanAlert('Dhuhr')" class="px-3 py-1.5 rounded-xl bg-emerald-800 text-white text-xs font-bold flex items-center gap-1.5">
              <i data-lucide="bell-ring" class="w-4 h-4"></i>
              <span><?= $lang === 'ar' ? 'معاينة تنبيه الأذان والدعاء' : 'Preview Alert + Dua' ?></span>
            </button>
          </div>
        </div>

        <select id="adhan-sound-select" onchange="AdhanManager.saveSelection(this.value)"
                class="w-full px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/10 border border-emerald-900/15 text-xs font-semibold">
          <option value="https://www.islamcan.com/audio/adhan/azan1.mp3"><?= $lang === 'ar' ? 'أذان مكة المكرمة' : 'Adhan Makkah' ?></option>
          <option value="https://www.islamcan.com/audio/adhan/azan2.mp3"><?= $lang === 'ar' ? 'أذان المدينة المنورة' : 'Adhan Madinah' ?></option>
          <option value="https://www.islamcan.com/audio/adhan/azan3.mp3"><?= $lang === 'ar' ? 'أذان المسجد الأقصى' : 'Adhan Al-Aqsa' ?></option>
        </select>

        <div class="flex flex-wrap items-center gap-2">
          <label class="flex-1 cursor-pointer px-3 py-2 rounded-xl border border-dashed border-emerald-700/40 hover:bg-emerald-700/5 text-xs font-bold flex items-center justify-center gap-2">
            <i data-lucide="upload" class="w-4 h-4 text-emerald-700"></i>
            <span><?= $lang === 'fr' ? 'Importer un Adhan (MP3/WAV)' : ($lang === 'en' ? 'Upload Custom Adhan (MP3/WAV)' : 'رفع ملف أذان مخصص من جهازك') ?></span>
            <input type="file" accept=".mp3,.wav,.ogg,.m4a" class="hidden" onchange="AdhanManager.upload(this.files[0])">
          </label>
          <span id="adhan-upload-status" class="text-[11px] font-semibold"></span>
        </div>

        <!-- Auto Morning & Evening Azkar Reminder -->
        <div class="pt-3 border-t border-emerald-900/10 dark:border-white/10 flex flex-wrap items-center justify-between gap-2">
          <div>
            <div class="text-xs font-extrabold flex items-center gap-1.5">
              <i data-lucide="sun-moon" class="w-4 h-4 text-amber-500"></i>
              <span><?= $lang === 'fr' ? 'Rappel automatique Azkar Matin & Soir' : ($lang === 'en' ? 'Auto Morning & Evening Azkar Reminder' : 'التذكير والاستماع التلقائي لأذكار الصباح والمساء') ?></span>
            </div>
            <p class="text-[11px] opacity-70"><?= $lang === 'ar' ? 'تذكير صوتي ذكي تلقائياً عند الفجر والمغرب' : 'Automatic audio reminder at Fajr and Maghrib' ?></p>
          </div>
          <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-bold">
            <input type="checkbox" id="auto-azkar-toggle" onchange="NoorApp.toggleAutoAzkar(this.checked)" class="w-4 h-4 accent-emerald-700">
            <span><?= $lang === 'ar' ? 'تفعيل' : 'Enable' ?></span>
          </label>
        </div>
      </div>
    </div>

    <div class="noor-card p-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-start">
      <div class="space-y-2">
        <h2 class="text-lg font-extrabold flex items-center gap-2">
          <i data-lucide="compass" class="w-5 h-5 text-emerald-700 dark:text-emerald-300"></i>
          <span><?= htmlspecialchars(I18n::t('qibla_direction')) ?></span>
        </h2>
        <p class="text-xs opacity-75"><?= htmlspecialchars(I18n::t('qibla_degrees')) ?></p>
        <div id="qibla-degrees" class="text-4xl font-extrabold text-amber-600 dark:text-amber-300">--°</div>
        <p class="text-[11px] opacity-65"><?= $lang === 'ar' ? 'تتحدث الزاوية تلقائياً حسب موقعك الحالي' : 'Updates automatically for your location' ?></p>
      </div>
      <div class="w-36 h-36 rounded-full border-4 border-amber-500/35 flex items-center justify-center relative bg-emerald-900/5 shadow-inner shrink-0">
        <span class="absolute top-1.5 text-[10px] font-extrabold text-emerald-800 dark:text-amber-300">N</span>
        <span class="absolute bottom-1.5 text-[10px] font-bold opacity-50">S</span>
        <span class="absolute right-2 text-[10px] font-bold opacity-50">E</span>
        <span class="absolute left-2 text-[10px] font-bold opacity-50">W</span>
        <div id="qibla-needle" class="transition-transform duration-500">
          <i data-lucide="navigation" class="w-11 h-11 text-emerald-700 dark:text-amber-400"></i>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
window.AdhanManager = (function () {
  const sel = document.getElementById('adhan-sound-select');

  async function loadCustom() {
    try {
      const res = await fetch('./api/index.php?route=adhan/list');
      const json = await res.json();
      if (json.ok && Array.isArray(json.custom) && sel) {
        json.custom.forEach((item) => {
          const opt = document.createElement('option');
          opt.value = item.url;
          opt.textContent = item.name;
          sel.appendChild(opt);
        });
      }
      const saved = localStorage.getItem('noor_adhan_url');
      if (saved && sel) sel.value = saved;
    } catch (_) {}
  }

  function saveSelection(url) { localStorage.setItem('noor_adhan_url', url); }
  function playSelected() {
    if (!sel) return;
    NoorApp.playTrack(sel.value, 'Adhan | الأذان', 'NOOR Prayer Alert');
  }

  async function upload(file) {
    if (!file) return;
    const statusEl = document.getElementById('adhan-upload-status');
    if (statusEl) statusEl.textContent = '...';
    const fd = new FormData();
    fd.append('adhan_file', file);
    try {
      const res = await fetch('./api/index.php?route=adhan/upload', { method: 'POST', body: fd });
      const json = await res.json();
      if (json.ok) {
        const opt = document.createElement('option');
        opt.value = json.url;
        opt.textContent = json.name;
        sel.appendChild(opt);
        sel.value = json.url;
        saveSelection(json.url);
        if (statusEl) statusEl.textContent = '✓ ' + json.name;
      } else {
        if (statusEl) statusEl.textContent = json.error || 'Error';
      }
    } catch (_) {
      if (statusEl) statusEl.textContent = 'Upload failed';
    }
  }

  document.addEventListener('DOMContentLoaded', loadCustom);
  return { saveSelection, playSelected, upload };
})();
</script>
