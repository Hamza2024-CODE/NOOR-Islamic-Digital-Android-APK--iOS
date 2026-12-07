<?php
$tab = $_GET['tab'] ?? 'mosques';
if (!in_array($tab, ['mosques', 'kids', 'ramadan'], true)) {
    $tab = 'mosques';
}

$tabs = [
    'mosques' => [
        'ar' => 'أقرب المساجد',
        'fr' => 'Mosquées proches',
        'en' => 'Nearby Mosques',
        'icon' => 'map-pin',
    ],
    'kids' => [
        'ar' => 'ركن الطفل المسلم',
        'fr' => 'Espace Enfants',
        'en' => 'Kids Corner',
        'icon' => 'smile',
    ],
    'ramadan' => [
        'ar' => 'مخطط رمضان والعبادات',
        'fr' => 'Planificateur Ramadan',
        'en' => 'Ramadan Planner',
        'icon' => 'moon-star',
    ],
];

$wuduSteps = [
    ['ar' => 'النية والتسمية', 'fr' => 'Intention & Bismillah', 'en' => 'Intention & Bismillah', 'desc_ar' => 'أقول بسم الله في قلبي قبل البدء.', 'desc_fr' => 'Dire Bismillah avant de commencer.', 'desc_en' => 'Say Bismillah before starting.'],
    ['ar' => 'غسل الكفين 3 مرات', 'fr' => 'Laver les mains 3 fois', 'en' => 'Wash hands 3 times', 'desc_ar' => 'أغسل يديّ جيداً مع تخليل الأصابع.', 'desc_fr' => 'Bien laver les mains et entre les doigts.', 'desc_en' => 'Wash both hands thoroughly between fingers.'],
    ['ar' => 'المضمضة والاستنشاق 3 مرات', 'fr' => 'Bouche et nez 3 fois', 'en' => 'Rinse mouth & nose 3 times', 'desc_ar' => 'أتمضمض وأستنشق بلطف ثلاث مرات.', 'desc_fr' => 'Rincer la bouche et le nez doucement 3 fois.', 'desc_en' => 'Rinse mouth and nose gently 3 times.'],
    ['ar' => 'غسل الوجه 3 مرات', 'fr' => 'Laver le visage 3 fois', 'en' => 'Wash face 3 times', 'desc_ar' => 'من منبت الشعر إلى الذقن ومن الأذن للأذن.', 'desc_fr' => 'Du front au menton et d\'une oreille à l\'autre.', 'desc_en' => 'From forehead to chin and ear to ear.'],
    ['ar' => 'غسل اليدين للمرفقين 3 مرات', 'fr' => 'Avant-bras jusqu\'aux coudes', 'en' => 'Wash arms to elbows 3 times', 'desc_ar' => 'أبدأ باليد اليمنى ثم اليسرى.', 'desc_fr' => 'Commencer par le bras droit puis le gauche.', 'desc_en' => 'Start with the right arm, then the left.'],
    ['ar' => 'مسح الرأس والأذنين', 'fr' => 'Essuyer la tête et oreilles', 'en' => 'Wipe head & ears', 'desc_ar' => 'أمسح رأسي بالماء مرة واحدة ثم أذنيّ.', 'desc_fr' => 'Passer les mains humides sur la tête puis les oreilles.', 'desc_en' => 'Wipe head once with wet hands, then ears.'],
    ['ar' => 'غسل الرجلين للكعبين 3 مرات', 'fr' => 'Laver les pieds 3 fois', 'en' => 'Wash feet to ankles 3 times', 'desc_ar' => 'أبدأ بالرجل اليمنى ثم اليسرى.', 'desc_fr' => 'Commencer par le pied droit puis le gauche.', 'desc_en' => 'Start with the right foot, then the left.'],
];

$kidsAzkar = [
    ['title_ar' => 'عند الاستيقاظ', 'title_fr' => 'Au réveil', 'title_en' => 'Waking up', 'ar' => 'الْحَمْدُ لِلَّهِ الَّذِي أَحْيَانَا بَعْدَ مَا أَمَاتَنَا وَإِلَيْهِ النُّشُورُ'],
    ['title_ar' => 'قبل الطعام', 'title_fr' => 'Avant de manger', 'title_en' => 'Before eating', 'ar' => 'بِسْمِ اللَّهِ وَعَلَى بَرَكَةِ اللَّهِ'],
    ['title_ar' => 'بعد الطعام', 'title_fr' => 'Après manger', 'title_en' => 'After eating', 'ar' => 'الْحَمْدُ لِلَّهِ الَّذِي أَطْعَمَنَا وَسَقَانَا وَجَعَلَنَا مُسْلِمِينَ'],
    ['title_ar' => 'قبل النوم', 'title_fr' => 'Avant de dormir', 'title_en' => 'Before sleeping', 'ar' => 'بِاسْمِكَ اللَّهُمَّ أَمُوتُ وَأَحْيَا'],
];

$kidsStories = [
    [
        'name_ar' => 'سيدنا نوح عليه السلام والسفينة',
        'name_fr' => 'Prophète Nouh (Noé) et l\'Arche',
        'name_en' => 'Prophet Nuh (Noah) and the Ark',
        'summary_ar' => 'دعا نبي الله نوح قومه إلى عبادة الله وحده بصبر طويل، وبنى السفينة بأمر الله فنجا هو والمؤمنون من الطوفان.',
        'summary_fr' => 'Le Prophète Nouh appela son peuple avec patience et construisit l\'arche sur ordre d\'Allah pour sauver les croyants.',
        'summary_en' => 'Prophet Nuh patiently called his people to Allah and built the Ark by His command to save the believers.',
        'lesson_ar' => 'الدرس: الصبر والثقة بوعد الله.',
        'lesson_fr' => 'Leçon : La patience et la confiance en Allah.',
        'lesson_en' => 'Lesson: Patience and trust in Allah.',
    ],
    [
        'name_ar' => 'سيدنا إبراهيم عليه السلام والصدق',
        'name_fr' => 'Prophète Ibrahim et la vérité',
        'name_en' => 'Prophet Ibrahim and Truthfulness',
        'summary_ar' => 'تفكر سيدنا إبراهيم في السماء والنجوم والقمر والشمس، فعلم أن الخالق وحده هو الله، وكان مثالاً في الشجاعة والكرم.',
        'summary_fr' => 'Ibrahim médita sur le ciel et sut que le Créateur unique est Allah. Il fut un modèle de courage et de générosité.',
        'summary_en' => 'Ibrahim reflected on the heavens and recognized Allah as the sole Creator, exemplifying courage and generosity.',
        'lesson_ar' => 'الدرس: التفكر في خلق الله وإكرام الضيف.',
        'lesson_fr' => 'Leçon : Méditer sur la création et honorer l\'invité.',
        'lesson_en' => 'Lesson: Reflecting on creation and honoring guests.',
    ],
    [
        'name_ar' => 'سيدنا يوسف عليه السلام والعفو',
        'name_fr' => 'Prophète Youssouf et le pardon',
        'name_en' => 'Prophet Yusuf and Forgiveness',
        'summary_ar' => 'صبر سيدنا يوسف على البلاء والأذى حتى جعله الله عزيز مصر، ولما جاء إخوته عفا عنهم بقلب كريم.',
        'summary_fr' => 'Youssouf patienta dans l\'épreuve jusqu\'à devenir ministre en Égypte, puis pardonna à ses frères avec noblesse.',
        'summary_en' => 'Yusuf remained patient through hardship until Allah raised him in Egypt, and he forgave his brothers.',
        'lesson_ar' => 'الدرس: العفو عند المقدرة وحسن الظن بالله.',
        'lesson_fr' => 'Leçon : Pardonner et garder espoir en Allah.',
        'lesson_en' => 'Lesson: Forgiving others and trusting Allah.',
    ],
];
?>

<section class="space-y-6">
  <!-- Header Banner -->
  <div class="noor-starry-hero text-white rounded-3xl p-6 sm:p-8 shadow-xl relative overflow-hidden">
    <div class="noor-arch-overlay"></div>
    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
      <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-400/20 border border-amber-300/30 text-amber-200 text-xs font-bold mb-2">
          <i data-lucide="compass" class="w-4 h-4"></i>
          <span><?= $lang === 'fr' ? 'Communauté & Famille' : ($lang === 'en' ? 'Mosques, Kids & Ramadan' : 'المجتمع والأسرة والمواسم') ?></span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold">
          <?= $lang === 'fr' ? 'Espace Mosquées, Enfants & Ramadan' : ($lang === 'en' ? 'Mosques, Kids Corner & Ramadan' : 'المساجد والأسرة ومخطط رمضان') ?>
        </h1>
        <p class="text-sm text-emerald-100/85 mt-1">
          <?= $lang === 'fr'
            ? 'Trouvez les mosquées proches, apprenez aux enfants les bases de l\'Islam et suivez vos adorations.'
            : ($lang === 'en'
              ? 'Locate nearby mosques on OpenStreetMap, teach children Wudu & Azkar, and plan Ramadan worship.'
              : 'ابحث عن أقرب المساجد على الخريطة التفاعلية، وعلّم أطفالك الوضوء والأذكار، ونظّم عبادات رمضان.') ?>
        </p>
      </div>
      <a href="?page=tv" target="_blank" class="self-start lg:self-auto px-4 py-2.5 rounded-2xl bg-amber-400 text-emerald-950 font-extrabold text-xs flex items-center gap-2 shadow-lg hover:bg-amber-300 transition">
        <i data-lucide="tv" class="w-4 h-4"></i>
        <span><?= $lang === 'fr' ? 'Mode Écran Mosquée / TV' : ($lang === 'en' ? 'TV / Mosque Display Mode' : 'وضع شاشة التلفاز والمسجد') ?></span>
      </a>
    </div>

    <!-- Tabs -->
    <div class="relative z-10 mt-6 flex flex-nowrap overflow-x-auto sm:flex-wrap no-scrollbar pb-1 gap-2">
      <?php foreach ($tabs as $tKey => $tMeta): ?>
        <a href="?page=community&tab=<?= $tKey ?>"
           class="whitespace-nowrap shrink-0 px-4 py-2.5 rounded-2xl text-xs font-extrabold flex items-center gap-2 transition <?= $tab === $tKey ? 'bg-white text-emerald-950 shadow-md' : 'bg-white/10 text-white hover:bg-white/20' ?>">
          <i data-lucide="<?= $tMeta['icon'] ?>" class="w-4 h-4"></i>
          <span><?= htmlspecialchars($tMeta[$lang] ?? $tMeta['ar']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if ($tab === 'mosques'): ?>
    <!-- TAB 1: NEARBY MOSQUES MAP -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
      <div class="lg:col-span-8 noor-card rounded-3xl p-4 sm:p-5 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div>
            <h2 class="text-lg font-extrabold flex items-center gap-2">
              <i data-lucide="map" class="w-5 h-5 text-emerald-700 dark:text-emerald-400"></i>
              <span><?= $lang === 'fr' ? 'Carte des mosquées (OpenStreetMap)' : ($lang === 'en' ? 'Interactive Mosque Map (OpenStreetMap)' : 'خريطة المساجد القريبة (OpenStreetMap)') ?></span>
            </h2>
            <p id="mosque-status" class="text-xs opacity-70 mt-0.5">
              <?= $lang === 'fr' ? 'Chargement de votre position...' : ($lang === 'en' ? 'Detecting your location...' : 'جارٍ تحديد موقعك والبحث عن المساجد القريبة...') ?>
            </p>
          </div>
          <div class="flex items-center gap-2">
            <select id="mosque-radius" onchange="NoorMosques.refreshRadius()" class="px-3 py-2 rounded-xl text-xs font-bold border border-emerald-900/15 dark:border-white/15 bg-transparent">
              <option value="2000">2 km</option>
              <option value="5000" selected>5 km</option>
              <option value="10000">10 km</option>
              <option value="25000">25 km</option>
            </select>
            <button type="button" onclick="NoorMosques.locateAndSearch()" class="px-3.5 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold flex items-center gap-1.5 transition">
              <i data-lucide="crosshair" class="w-4 h-4"></i>
              <span><?= $lang === 'fr' ? 'Actualiser' : ($lang === 'en' ? 'Locate Me' : 'تحديد موقعي') ?></span>
            </button>
          </div>
        </div>
        <div id="mosques-map" class="w-full h-[300px] sm:h-[400px] lg:h-[460px] rounded-2xl overflow-hidden border border-emerald-900/15 dark:border-white/15 z-10"></div>
      </div>

      <div class="lg:col-span-4 noor-card rounded-3xl p-4 sm:p-5 flex flex-col">
        <h3 class="text-base font-extrabold flex items-center gap-2 mb-3">
          <i data-lucide="list" class="w-4 h-4 text-amber-600"></i>
          <span><?= $lang === 'fr' ? 'Mosquées trouvées' : ($lang === 'en' ? 'Mosques Found' : 'قائمة المساجد القريبة') ?></span>
        </h3>
        <div id="mosques-list" class="space-y-2.5 overflow-y-auto max-h-[320px] lg:max-h-[460px] pr-1 text-xs">
          <div class="p-4 rounded-2xl bg-emerald-900/5 dark:bg-white/5 opacity-75">
            <?= $lang === 'fr' ? 'Recherche en cours...' : ($lang === 'en' ? 'Searching nearby mosques...' : 'جارٍ البحث عن المساجد عبر خرائط OpenStreetMap...') ?>
          </div>
        </div>
      </div>
    </div>

    <script>
      window.NoorMosques = {
        map: null,
        markersLayer: null,
        userMarker: null,
        lastLat: 21.4225,
        lastLng: 39.8262,
        init() {
          if (typeof L === 'undefined') return;
          const saved = (() => {
            try { return JSON.parse(localStorage.getItem('noor_location') || 'null'); } catch { return null; }
          })();
          this.lastLat = Number(saved?.lat) || 21.4225;
          this.lastLng = Number(saved?.lng) || 39.8262;
          this.map = L.map('mosques-map').setView([this.lastLat, this.lastLng], 13);
          const streetLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            attribution: 'Tiles &copy; Esri &mdash; OpenStreetMap Data'
          }).addTo(this.map);
          const satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            attribution: 'Tiles &copy; Esri Imagery'
          });
          L.control.layers({
            <?= json_encode($lang === 'ar' ? 'خريطة الشوارع' : 'Street Map') ?>: streetLayer,
            <?= json_encode($lang === 'ar' ? 'القمر الصناعي' : 'Satellite') ?>: satelliteLayer
          }).addTo(this.map);
          this.markersLayer = L.layerGroup().addTo(this.map);
          this.searchOverpass(this.lastLat, this.lastLng);
          if (!saved && navigator.geolocation) {
            this.locateAndSearch();
          }
        },
        refreshRadius() {
          this.searchOverpass(this.lastLat, this.lastLng);
        },
        locateAndSearch() {
          const status = document.getElementById('mosque-status');
          if (!navigator.geolocation) {
            const saved = (() => { try { return JSON.parse(localStorage.getItem('noor_location') || 'null'); } catch { return null; } })();
            if (saved) this.searchOverpass(saved.lat, saved.lng);
            return;
          }
          if (status) status.textContent = <?= json_encode($lang === 'ar' ? 'جارٍ تحديد موقعك الدقيق...' : 'Locating you...') ?>;
          navigator.geolocation.getCurrentPosition(
            (pos) => {
              const lat = pos.coords.latitude;
              const lng = pos.coords.longitude;
              localStorage.setItem('noor_location', JSON.stringify({ lat, lng, city: '' }));
              this.searchOverpass(lat, lng);
            },
            () => {
              const saved = (() => { try { return JSON.parse(localStorage.getItem('noor_location') || 'null'); } catch { return null; } })();
              this.searchOverpass(saved?.lat || 21.4225, saved?.lng || 39.8262);
            },
            { timeout: 6000 }
          );
        },
        distanceKm(lat1, lon1, lat2, lon2) {
          const R = 6371;
          const dLat = (lat2 - lat1) * Math.PI / 180;
          const dLon = (lon2 - lon1) * Math.PI / 180;
          const a = Math.sin(dLat/2)**2 + Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLon/2)**2;
          return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        },
        async searchOverpass(lat, lng) {
          this.lastLat = lat;
          this.lastLng = lng;
          const radius = Number(document.getElementById('mosque-radius')?.value || 5000);
          const radiusKm = radius / 1000;
          const status = document.getElementById('mosque-status');
          const list = document.getElementById('mosques-list');
          if (this.map) {
            this.map.setView([lat, lng], radius <= 2000 ? 14 : (radius <= 5000 ? 13 : (radius <= 10000 ? 12 : 11)));
            if (this.userMarker) this.map.removeLayer(this.userMarker);
            this.userMarker = L.circleMarker([lat, lng], {
              radius: 9, color: '#059669', fillColor: '#10b981', fillOpacity: 0.9
            }).addTo(this.map).bindPopup(<?= json_encode($lang === 'ar' ? 'موقعك الحالي' : 'Your Location') ?>);
            this.markersLayer.clearLayers();
          }
          if (status) status.textContent = <?= json_encode($lang === 'ar' ? 'جارٍ البحث عن أقرب المساجد...' : 'Searching nearby mosques...') ?>;

          const itemsMap = new Map();
          const addItem = (name, mLat, mLng, addr = '') => {
            if (!mLat || !mLng || isNaN(mLat) || isNaN(mLng)) return;
            const dist = this.distanceKm(lat, lng, mLat, mLng);
            if (dist > radiusKm) return;
            const key = `${mLat.toFixed(4)},${mLng.toFixed(4)}`;
            if (!itemsMap.has(key)) {
              itemsMap.set(key, { name: name || <?= json_encode($lang === 'ar' ? 'مسجد' : 'Mosque') ?>, lat: mLat, lng: mLng, dist, addr });
            }
          };

          // 1. Fast OpenStreetMap Photon API (reliable CORS, avoids Overpass 502)
          const photonUrls = [
            `https://photon.komoot.io/api/?q=mosque&lat=${lat}&lon=${lng}&limit=25`,
            `https://photon.komoot.io/api/?q=${encodeURIComponent('مسجد')}&lat=${lat}&lon=${lng}&limit=25`
          ];
          await Promise.allSettled(photonUrls.map(async (u) => {
            try {
              const ctrl = new AbortController();
              const t = setTimeout(() => ctrl.abort(), 5000);
              const res = await fetch(u, { signal: ctrl.signal });
              clearTimeout(t);
              if (!res.ok) return;
              const geo = await res.json();
              (geo.features || []).forEach(f => {
                const coords = f.geometry?.coordinates;
                const p = f.properties || {};
                const isMosque = p.osm_value === 'place_of_worship' || /mosque|masjid|مسجد|جامع/i.test((p.name || '') + ' ' + (p.osm_value || ''));
                if (coords && isMosque) {
                  addItem(p.name, Number(coords[1]), Number(coords[0]), p.street || p.city || '');
                }
              });
            } catch (_) {}
          }));

          // 2. If few results from Photon, query fast Overpass mirrors with compact nwr filter
          if (itemsMap.size < 3) {
            const query = `[out:json][timeout:8];nwr["amenity"="place_of_worship"]["religion"="muslim"](around:${radius},${lat},${lng});out center 25;`;
            const mirrors = [
              'https://overpass.private.coffee/api/interpreter?data=',
              'https://overpass.kumi.systems/api/interpreter?data='
            ];
            for (const base of mirrors) {
              try {
                const ctrl = new AbortController();
                const timer = setTimeout(() => ctrl.abort(), 7000);
                const res = await fetch(base + encodeURIComponent(query), { signal: ctrl.signal });
                clearTimeout(timer);
                if (res.ok) {
                  const json = await res.json();
                  (json.elements || []).forEach(el => {
                    const mLat = Number(el.lat ?? el.center?.lat);
                    const mLng = Number(el.lon ?? el.center?.lon);
                    const name = el.tags?.['name:ar'] || el.tags?.name || <?= json_encode($lang === 'ar' ? 'مسجد' : 'Mosque') ?>;
                    addItem(name, mLat, mLng, el.tags?.['addr:street'] || '');
                  });
                  if (itemsMap.size > 0) break;
                }
              } catch (_) {}
            }
          }

          const items = Array.from(itemsMap.values()).sort((a, b) => a.dist - b.dist);
          const googleSearchUrl = `https://www.google.com/maps/search/mosque/@${lat},${lng},14z`;

          if (status) {
            status.textContent = items.length
              ? (<?= json_encode($lang === 'ar' ? 'تم العثور على ' : 'Found ') ?> + items.length + <?= json_encode($lang === 'ar' ? ' مسجداً قريباً' : ' nearby mosques') ?>)
              : <?= json_encode($lang === 'ar' ? 'لم تُسجّل مساجد في الخريطة المفتوحة ضمن هذا النطاق؛ جرّب توسيع المسافة أو الفتح في خرائط Google.' : 'No mosques found on OSM in this radius; expand radius or view on Google Maps.') ?>;
          }
          if (!list) return;
          list.innerHTML = '';
          if (!items.length) {
            list.innerHTML = `
              <div class="p-4 rounded-2xl bg-amber-500/10 text-amber-800 dark:text-amber-200 space-y-3">
                <p>${status.textContent}</p>
                <a href="${googleSearchUrl}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-800 text-white font-bold">
                  ${<?= json_encode($lang === 'ar' ? 'البحث في خرائط Google مباشرة' : 'Search on Google Maps') ?>}
                </a>
              </div>`;
            return;
          }

          items.forEach(m => {
            const dirUrl = `https://www.google.com/maps/dir/?api=1&destination=${m.lat},${m.lng}`;
            const marker = L.marker([m.lat, m.lng]).addTo(this.markersLayer)
              .bindPopup(`<strong>${m.name}</strong><br>${m.dist.toFixed(2)} km<br><a href="${dirUrl}" target="_blank" style="color:#047857;font-weight:bold;">${<?= json_encode($lang === 'ar' ? 'الاتجاهات' : 'Directions') ?>}</a>`);

            const card = document.createElement('div');
            card.className = 'p-3 rounded-2xl border border-emerald-900/10 dark:border-white/10 hover:border-emerald-600/40 transition bg-emerald-900/[0.02] dark:bg-white/[0.02]';
            card.innerHTML = `
              <div class="flex items-start justify-between gap-2">
                <div>
                  <div class="font-extrabold text-sm">${m.name}</div>
                  ${m.addr ? `<div class="opacity-65 mt-0.5">${m.addr}</div>` : ''}
                  <div class="text-emerald-700 dark:text-emerald-300 font-bold mt-1">${m.dist.toFixed(2)} km</div>
                </div>
                <div class="flex flex-col gap-1.5 shrink-0">
                  <button type="button" class="px-2.5 py-1.5 rounded-lg bg-emerald-700/10 text-emerald-800 dark:text-emerald-300 font-bold">عرض</button>
                  <a href="${dirUrl}" target="_blank" rel="noopener" class="px-2.5 py-1.5 rounded-lg bg-amber-500/15 text-amber-800 dark:text-amber-300 font-bold text-center">${<?= json_encode($lang === 'ar' ? 'الاتجاه' : 'Route') ?>}</a>
                </div>
              </div>`;
            card.querySelector('button').onclick = () => {
              this.map.setView([m.lat, m.lng], 16);
              marker.openPopup();
            };
            list.appendChild(card);
          });
        }
      };
      document.addEventListener('DOMContentLoaded', () => NoorMosques.init());
    </script>

  <?php elseif ($tab === 'kids'): ?>
    <!-- TAB 2: KIDS CORNER -->
    <div class="space-y-6">
      <!-- Wudu Steps -->
      <div class="noor-card rounded-3xl p-5 sm:p-6">
        <h2 class="text-xl font-extrabold flex items-center gap-2 mb-4">
          <i data-lucide="droplets" class="w-5 h-5 text-sky-600"></i>
          <span><?= $lang === 'fr' ? 'Apprendre les ablutions (Wudu) étape par étape' : ($lang === 'en' ? 'Learn Wudu Step-by-Step' : 'تعليم الوضوء خطوة بخطوة') ?></span>
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
          <?php foreach ($wuduSteps as $idx => $step): ?>
            <div class="p-4 rounded-2xl border border-emerald-900/10 dark:border-white/10 bg-emerald-900/[0.02] dark:bg-white/[0.02] space-y-2">
              <div class="flex items-center justify-between">
                <span class="w-7 h-7 rounded-full bg-emerald-800 text-white text-xs font-extrabold flex items-center justify-center"><?= $idx + 1 ?></span>
                <button type="button"
                        data-speak="<?= htmlspecialchars($step['ar'] . '. ' . $step['desc_ar'], ENT_QUOTES) ?>"
                        onclick="NoorApp.speakText(this.dataset.speak, 'ar')"
                        class="p-1.5 rounded-lg bg-emerald-700/10 text-emerald-800 dark:text-emerald-300 hover:bg-emerald-700 hover:text-white transition"
                        title="استماع">
                  <i data-lucide="volume-2" class="w-4 h-4"></i>
                </button>
              </div>
              <h3 class="font-extrabold text-sm"><?= htmlspecialchars($step[$lang] ?? $step['ar']) ?></h3>
              <p class="text-xs opacity-75 leading-relaxed"><?= htmlspecialchars($step['desc_' . $lang] ?? $step['desc_ar']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Kids Azkar -->
      <div class="noor-card rounded-3xl p-5 sm:p-6">
        <h2 class="text-xl font-extrabold flex items-center gap-2 mb-4">
          <i data-lucide="sparkles" class="w-5 h-5 text-amber-500"></i>
          <span><?= $lang === 'fr' ? 'Invocations quotidiennes des enfants' : ($lang === 'en' ? 'Daily Azkar for Children' : 'أذكار الصغار اليومية') ?></span>
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <?php foreach ($kidsAzkar as $kz): ?>
            <div class="p-4 rounded-2xl border border-amber-500/20 bg-amber-500/[0.04] space-y-2">
              <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold px-2.5 py-1 rounded-full bg-amber-500/15 text-amber-800 dark:text-amber-300">
                  <?= htmlspecialchars($kz['title_' . $lang] ?? $kz['title_ar']) ?>
                </span>
                <button type="button"
                        data-speak="<?= htmlspecialchars($kz['ar'], ENT_QUOTES) ?>"
                        onclick="NoorApp.speakText(this.dataset.speak, 'ar')"
                        class="px-3 py-1.5 rounded-xl bg-emerald-800 text-white text-xs font-bold flex items-center gap-1.5">
                  <i data-lucide="volume-2" class="w-3.5 h-3.5"></i>
                  <span><?= $lang === 'fr' ? 'Écouter' : ($lang === 'en' ? 'Listen' : 'استماع') ?></span>
                </button>
              </div>
              <p class="font-arabic text-xl leading-loose font-bold" dir="rtl"><?= htmlspecialchars($kz['ar']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Simplified Prophet Stories -->
      <div class="noor-card rounded-3xl p-5 sm:p-6">
        <h2 class="text-xl font-extrabold flex items-center gap-2 mb-4">
          <i data-lucide="book-heart" class="w-5 h-5 text-emerald-700 dark:text-emerald-400"></i>
          <span><?= $lang === 'fr' ? 'Histoires simplifiées des Prophètes' : ($lang === 'en' ? 'Simplified Stories of the Prophets' : 'قصص الأنبياء المبسطة') ?></span>
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <?php foreach ($kidsStories as $st): ?>
            <article class="p-4 rounded-2xl border border-emerald-900/10 dark:border-white/10 space-y-2.5 flex flex-col justify-between">
              <div class="space-y-2">
                <h3 class="font-extrabold text-base text-emerald-900 dark:text-emerald-200"><?= htmlspecialchars($st['name_' . $lang] ?? $st['name_ar']) ?></h3>
                <p class="text-xs opacity-80 leading-relaxed"><?= htmlspecialchars($st['summary_' . $lang] ?? $st['summary_ar']) ?></p>
              </div>
              <div class="pt-2 border-t border-emerald-900/10 dark:border-white/10 flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold text-amber-700 dark:text-amber-300"><?= htmlspecialchars($st['lesson_' . $lang] ?? $st['lesson_ar']) ?></span>
                <button type="button"
                        data-speak="<?= htmlspecialchars($st['name_ar'] . '. ' . $st['summary_ar'], ENT_QUOTES) ?>"
                        onclick="NoorApp.speakText(this.dataset.speak, 'ar')"
                        class="p-2 rounded-xl bg-emerald-700/10 text-emerald-800 dark:text-emerald-300 hover:bg-emerald-700 hover:text-white transition">
                  <i data-lucide="volume-2" class="w-4 h-4"></i>
                </button>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

  <?php else: ?>
    <!-- TAB 3: RAMADAN & SEASONAL WORSHIP PLANNER -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
      <div class="lg:col-span-5 noor-card rounded-3xl p-5 sm:p-6 space-y-4">
        <h2 class="text-lg font-extrabold flex items-center gap-2">
          <i data-lucide="clock" class="w-5 h-5 text-amber-500"></i>
          <span><?= $lang === 'fr' ? 'Compteur Imsak & Iftar' : ($lang === 'en' ? 'Imsak & Iftar Countdown' : 'عداد الإمساك والإفطار اليومي') ?></span>
        </h2>
        <div class="p-5 rounded-2xl bg-gradient-to-br from-emerald-950 to-emerald-800 text-white text-center space-y-2">
          <div id="ramadan-phase-label" class="text-xs uppercase tracking-wider text-amber-300 font-bold">
            <?= $lang === 'ar' ? 'الوقت المتبقي للمغرب (الإفطار) / الفجر' : 'Next Fasting Milestone' ?>
          </div>
          <div id="ramadan-countdown" class="text-4xl font-extrabold font-mono text-amber-300">--:--:--</div>
          <div id="ramadan-times-meta" class="text-xs text-emerald-100/80"></div>
        </div>
        <div class="p-4 rounded-2xl border border-amber-500/25 bg-amber-500/[0.06] space-y-2 text-xs">
          <div class="font-extrabold text-amber-800 dark:text-amber-300 flex items-center gap-1.5">
            <i data-lucide="star" class="w-4 h-4"></i>
            <span><?= $lang === 'ar' ? 'دعاء ليلة القدر المأثور' : 'Laylat al-Qadr Dua' ?></span>
          </div>
          <p class="font-arabic text-lg font-bold leading-relaxed" dir="rtl">اللَّهُمَّ إِنَّكَ عَفُوٌّ تُحِبُّ الْعَفْوَ فَاعْفُ عَنِّي</p>
          <button type="button"
                  data-speak="اللهم إنك عفو تحب العفو فاعف عني"
                  onclick="NoorApp.speakText(this.dataset.speak, 'ar')"
                  class="px-3 py-1.5 rounded-xl bg-emerald-800 text-white font-bold inline-flex items-center gap-1.5">
            <i data-lucide="volume-2" class="w-3.5 h-3.5"></i>
            <span><?= $lang === 'ar' ? 'استماع' : 'Listen' ?></span>
          </button>
        </div>
      </div>

      <div class="lg:col-span-7 noor-card rounded-3xl p-5 sm:p-6 space-y-4">
        <div class="flex items-center justify-between">
          <h2 class="text-lg font-extrabold flex items-center gap-2">
            <i data-lucide="check-square" class="w-5 h-5 text-emerald-700 dark:text-emerald-400"></i>
            <span><?= $lang === 'fr' ? 'Suivi quotidien (Tarawih, Tahajjud, Aumône)' : ($lang === 'en' ? 'Daily Worship Checklist' : 'جدول التراويح والتهجد والعبادات') ?></span>
          </h2>
          <span id="ramadan-progress-badge" class="px-3 py-1 rounded-full bg-emerald-700/10 text-emerald-800 dark:text-emerald-300 text-xs font-extrabold">0%</span>
        </div>
        <div id="ramadan-checklist" class="grid grid-cols-1 sm:grid-cols-2 gap-3"></div>
        <button type="button" onclick="NoorRamadan.reset()" class="text-xs font-bold text-rose-600 hover:underline">
          <?= $lang === 'fr' ? 'Réinitialiser le suivi du jour' : ($lang === 'en' ? 'Reset Today\'s Checklist' : 'تصفير قائمة اليوم') ?>
        </button>
      </div>
    </div>

    <script>
      window.NoorRamadan = {
        items: [
          { id: 'suhoor', label: <?= json_encode($lang === 'fr' ? 'Suhoor & Intention' : ($lang === 'en' ? 'Suhoor & Intention' : 'السحور ونية الصيام')) ?> },
          { id: 'fajr_azkar', label: <?= json_encode($lang === 'fr' ? 'Fajr & Azkar du matin' : ($lang === 'en' ? 'Fajr & Morning Azkar' : 'صلاة الفجر وأذكار الصباح')) ?> },
          { id: 'quran_wird', label: <?= json_encode($lang === 'fr' ? 'Lecture quotidienne du Coran' : ($lang === 'en' ? 'Daily Quran Wird' : 'الورد القرآني اليومي')) ?> },
          { id: 'duha', label: <?= json_encode($lang === 'fr' ? 'Prière de Duha' : ($lang === 'en' ? 'Duha Prayer' : 'صلاة الضحى')) ?> },
          { id: 'charity', label: <?= json_encode($lang === 'fr' ? 'Sadaqah (Aumône)' : ($lang === 'en' ? 'Daily Charity (Sadaqah)' : 'صدقة اليوم وإطعام')) ?> },
          { id: 'iftar_dua', label: <?= json_encode($lang === 'fr' ? 'Invocation avant Iftar' : ($lang === 'en' ? 'Dua before Iftar' : 'الدعاء قبل الإفطار')) ?> },
          { id: 'taraweeh', label: <?= json_encode($lang === 'fr' ? 'Prière de Tarawih' : ($lang === 'en' ? 'Taraweeh Prayer' : 'صلاة التراويح')) ?> },
          { id: 'tahajjud', label: <?= json_encode($lang === 'fr' ? 'Tahajjud / Qiyam & Witr' : ($lang === 'en' ? 'Tahajjud & Laylat al-Qadr' : 'التهجد والقيام والوتر')) ?> }
        ],
        storageKey: 'noor_ramadan_checklist_' + new Date().toISOString().slice(0, 10),
        loadState() {
          try { return JSON.parse(localStorage.getItem(this.storageKey) || '{}'); } catch { return {}; }
        },
        renderChecklist() {
          const box = document.getElementById('ramadan-checklist');
          const badge = document.getElementById('ramadan-progress-badge');
          if (!box) return;
          const state = this.loadState();
          let done = 0;
          box.innerHTML = '';
          this.items.forEach(item => {
            const checked = !!state[item.id];
            if (checked) done++;
            const el = document.createElement('label');
            el.className = `flex items-center gap-3 p-3.5 rounded-2xl border cursor-pointer transition ${checked ? 'border-emerald-600 bg-emerald-600/10' : 'border-emerald-900/10 dark:border-white/10'}`;
            el.innerHTML = `
              <input type="checkbox" ${checked ? 'checked' : ''} class="w-4 h-4 accent-emerald-700 rounded">
              <span class="text-sm font-bold ${checked ? 'line-through opacity-75' : ''}">${item.label}</span>`;
            el.querySelector('input').addEventListener('change', (e) => {
              const next = this.loadState();
              next[item.id] = e.target.checked;
              localStorage.setItem(this.storageKey, JSON.stringify(next));
              this.renderChecklist();
            });
            box.appendChild(el);
          });
          if (badge) badge.textContent = Math.round((done / this.items.length) * 100) + '%';
        },
        reset() {
          localStorage.removeItem(this.storageKey);
          this.renderChecklist();
        },
        async initCountdown() {
          const cd = document.getElementById('ramadan-countdown');
          const label = document.getElementById('ramadan-phase-label');
          const meta = document.getElementById('ramadan-times-meta');
          if (!cd) return;
          const saved = (() => { try { return JSON.parse(localStorage.getItem('noor_location') || 'null'); } catch { return null; } })();
          const lat = saved?.lat || 21.4225;
          const lng = saved?.lng || 39.8262;
          try {
            const res = await fetch(`https://api.aladhan.com/v1/timings?latitude=${lat}&longitude=${lng}&method=4`);
            const data = await res.json();
            const t = data?.data?.timings;
            if (!t) return;
            const fajr = (t.Fajr || '05:00').split(' ')[0];
            const maghrib = (t.Maghrib || '18:00').split(' ')[0];
            if (meta) meta.textContent = `الفجر / الإمساك: ${fajr}  •  المغرب / الإفطار: ${maghrib}`;
            const tick = () => {
              const now = new Date();
              const [fh, fm] = fajr.split(':').map(Number);
              const [mh, mm] = maghrib.split(':').map(Number);
              const fDate = new Date(now); fDate.setHours(fh, fm, 0, 0);
              const mDate = new Date(now); mDate.setHours(mh, mm, 0, 0);
              let target = mDate;
              let title = <?= json_encode($lang === 'ar' ? 'المتبقي على الإفطار (المغرب)' : 'Time until Iftar (Maghrib)') ?>;
              if (now < fDate) {
                target = fDate;
                title = <?= json_encode($lang === 'ar' ? 'المتبقي على الإمساك (الفجر)' : 'Time until Imsak (Fajr)') ?>;
              } else if (now > mDate) {
                target = new Date(fDate.getTime() + 86400000);
                title = <?= json_encode($lang === 'ar' ? 'المتبقي على إمساك الغد (الفجر)' : 'Time until Tomorrow Imsak') ?>;
              }
              if (label) label.textContent = title;
              const diff = Math.max(0, Math.floor((target - now) / 1000));
              const h = String(Math.floor(diff / 3600)).padStart(2, '0');
              const m = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
              const s = String(diff % 60).padStart(2, '0');
              cd.textContent = `${h}:${m}:${s}`;
            };
            tick();
            setInterval(tick, 1000);
          } catch {}
        }
      };
      document.addEventListener('DOMContentLoaded', () => {
        NoorRamadan.renderChecklist();
        NoorRamadan.initCountdown();
      });
    </script>
  <?php endif; ?>
</section>
