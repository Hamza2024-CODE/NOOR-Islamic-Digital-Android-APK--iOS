<?php
use Noor\AdminSettings;
use Noor\Auth;
use Noor\Database;
use Noor\I18n;
use Noor\Repository;

$lang = I18n::lang();
$dir = I18n::dir();
$isAdmin = Auth::isAdmin();
$user = Auth::user();
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>" dir="<?= htmlspecialchars($dir) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#0B261E">
  <title>NOOR — Admin Portal</title>
  <link rel="icon" href="./assets/icons/noor-logo.png" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { darkMode: 'class' };
  </script>
  <link rel="stylesheet" href="./assets/css/noor.css">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen antialiased !pb-0">

<?php if (!$isAdmin): ?>
  <!-- Standalone Protected Admin Login Gate -->
  <div class="min-h-screen flex items-center justify-center p-4 noor-starry-hero">
    <div class="relative z-10 w-full max-w-md bg-white/95 dark:bg-[#13231E]/95 backdrop-blur-xl rounded-3xl p-7 sm:p-8 shadow-2xl border border-amber-500/35 text-[#1B2723] dark:text-[#F2F0E8] space-y-5">
      <div class="text-center space-y-2">
        <img src="./assets/icons/noor-logo.png" alt="NOOR" class="w-16 h-16 mx-auto object-contain drop-shadow-md">
        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full noor-badge-gold text-[11px] font-bold">
          <i data-lucide="lock" class="w-3.5 h-3.5"></i>
          <span>NOOR — Admin Portal • Protected</span>
        </div>
        <h1 class="text-2xl font-extrabold">
          <?= $lang === 'fr' ? 'Portail Administrateur' : ($lang === 'en' ? 'Admin Portal' : 'بوابة دخول الإدارة فقط') ?>
        </h1>
        <p class="text-xs opacity-75">
          <?= $lang === 'fr' ? 'Accès restreint aux administrateurs autorisés.' : ($lang === 'en' ? 'Restricted access for authorized administrators.' : 'دخول محمي ومخصص لمشرفي المنصة فقط.') ?>
        </p>
      </div>

      <?php if ($user && !$isAdmin): ?>
        <div class="p-3 rounded-xl bg-red-500/10 border border-red-500/30 text-xs text-red-700 dark:text-red-300 flex items-center gap-2">
          <i data-lucide="ban" class="w-4 h-4 shrink-0"></i>
          <span><?= $lang === 'ar' ? 'حسابك الحالي لا يملك صلاحيات الإدارة.' : 'Your account lacks admin privileges.' ?></span>
        </div>
      <?php endif; ?>

      <form onsubmit="handleAdminGateLogin(event)" class="space-y-4">
        <div>
          <label class="block text-xs font-bold mb-1.5"><?= htmlspecialchars(I18n::t('email')) ?></label>
          <input type="email" id="admin-email" required placeholder="admin@noor.local"
                 class="w-full px-3.5 py-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/15 text-sm">
        </div>
        <div>
          <label class="block text-xs font-bold mb-1.5"><?= htmlspecialchars(I18n::t('password')) ?></label>
          <input type="password" id="admin-password" required placeholder="••••••••"
                 class="w-full px-3.5 py-2.5 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/15 text-sm">
        </div>
        <div id="admin-login-error" class="text-xs text-red-600 dark:text-red-400 hidden"></div>
        <button type="submit" class="w-full py-3 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-sm flex items-center justify-center gap-2 transition">
          <i data-lucide="lock-open" class="w-4 h-4"></i>
          <span><?= htmlspecialchars(I18n::t('login')) ?></span>
        </button>
      </form>
    </div>
  </div>

  <script>
  document.addEventListener('DOMContentLoaded', () => {
    if (localStorage.getItem('noor_theme') === 'dark') document.documentElement.classList.add('dark');
    if (window.lucide) window.lucide.createIcons();
  });
  async function handleAdminGateLogin(e) {
    e.preventDefault();
    const email = document.getElementById('admin-email').value;
    const password = document.getElementById('admin-password').value;
    const errEl = document.getElementById('admin-login-error');
    const res = await fetch('./api/index.php?route=auth/login', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ email, password })
    });
    const json = await res.json();
    if (json.ok) location.reload();
    else {
      errEl.textContent = json.error === 'invalid_credentials' ? '<?= $lang === 'ar' ? 'بيانات الدخول غير صحيحة' : 'Invalid credentials' ?>' : (json.error || 'Error');
      errEl.classList.remove('hidden');
    }
  }
  </script>

<?php else:
  $dbConnected = Database::isConnected();
  $sources = Repository::getContentSources();
  $reciters = Repository::getReciters();
  $azkarItems = Repository::getAzkarItems();
  $seerah = Repository::getSeerahSections();
  $books = Repository::getLibraryBooks();
  $settings = AdminSettings::get();
  $cacheCount = count(glob(__DIR__ . '/../storage/cache/*.json') ?: []);
  $adhanFiles = glob(__DIR__ . '/../storage/adhan/*.{mp3,wav,ogg,m4a}', GLOB_BRACE) ?: [];

  $adminMenu = [
    'stats'     => ['لوحة الإحصائيات', 'bar-chart-3'],
    'apis'      => ['مراكز الـ API', 'plug-zap'],
    'importer'  => ['استيراد المحتوى المفتوح', 'download-cloud'],
    'quran'     => ['إدارة القرآن ومصادره', 'book-open'],
    'tafsir'    => ['إدارة التفاسير', 'book-marked'],
    'azkar'     => ['إدارة الأذكار والأدعية', 'sparkles'],
    'seerah'    => ['إدارة السيرة والأحاديث', 'landmark'],
    'library'   => ['إدارة الكتب والمكتبة', 'library'],
    'reciters'  => ['إدارة القراء والتسجيلات', 'headphones'],
    'geo'       => ['إدارة الدول والمدن', 'globe'],
    'langs'     => ['إدارة اللغات والترجمات', 'languages'],
    'users'     => ['إدارة المستخدمين والصلاحيات', 'users'],
    'homepage'  => ['إدارة الصفحة الرئيسية', 'layout-dashboard'],
    'sources'   => ['مصادر المحتوى والتراخيص', 'shield-check'],
    'audit'     => ['سجلات التدقيق والنظام', 'settings'],
  ];
?>

  <!-- Mobile Sidebar Backdrop -->
  <div id="adm-backdrop" onclick="AdminPortal.toggleSidebar(false)" class="hidden fixed inset-0 z-40 bg-black/60 backdrop-blur-sm lg:hidden"></div>

  <!-- Dedicated Dark-Emerald Starry Admin Sidebar (Desktop Fixed + Mobile Slide-Over) -->
  <aside id="adm-sidebar"
         class="fixed inset-y-0 start-0 z-50 w-72 noor-starry-hero border-e border-amber-500/25 flex flex-col transform transition-transform duration-300
                <?= $dir === 'rtl' ? 'translate-x-full lg:translate-x-0' : '-translate-x-full lg:translate-x-0' ?>">
    <!-- Sidebar Brand -->
    <div class="relative z-10 p-5 border-b border-white/10 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <img src="./assets/icons/noor-logo.png" alt="NOOR" class="w-10 h-10 object-contain">
        <div>
          <div class="font-extrabold text-base text-amber-200">NOOR Admin</div>
          <div class="text-[11px] text-emerald-200/80"><?= htmlspecialchars($user['name'] ?? 'Admin') ?></div>
        </div>
      </div>
      <button onclick="AdminPortal.toggleSidebar(false)" class="lg:hidden p-1.5 rounded-lg bg-white/10 text-white">
        <i data-lucide="x" class="w-4 h-4"></i>
      </button>
    </div>

    <!-- Sidebar Menu -->
    <nav class="relative z-10 flex-1 overflow-y-auto p-3 space-y-1">
      <?php foreach ($adminMenu as $key => [$label, $icon]): ?>
        <button type="button" data-adm-tab="<?= htmlspecialchars($key) ?>" data-adm-label="<?= htmlspecialchars($label) ?>" id="adm-nav-<?= htmlspecialchars($key) ?>"
                class="adm-nav-btn w-full text-start px-3.5 py-2.5 rounded-xl text-xs font-bold flex items-center gap-3 transition <?= $key === 'stats' ? 'bg-amber-400 text-emerald-950 shadow' : 'text-emerald-100/85 hover:bg-white/10 hover:text-white' ?>">
          <i data-lucide="<?= $icon ?>" class="w-4 h-4 shrink-0"></i>
          <span class="truncate"><?= htmlspecialchars($label) ?></span>
        </button>
      <?php endforeach; ?>
    </nav>

    <!-- Sidebar Footer -->
    <div class="relative z-10 p-3 border-t border-white/10 space-y-2">
      <a href="?page=home" target="_blank" class="w-full px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/15 text-xs font-bold text-emerald-100 flex items-center justify-between">
        <span><?= $lang === 'ar' ? 'معاينة موقع الزوار' : 'Preview Public Site' ?></span>
        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
      </a>
      <button onclick="fetch('./api/index.php?route=auth/logout',{method:'POST'}).then(()=>location.reload())"
              class="w-full px-3.5 py-2 rounded-xl bg-red-500/20 hover:bg-red-500/30 border border-red-400/30 text-red-100 text-xs font-bold flex items-center justify-center gap-2">
        <i data-lucide="log-out" class="w-4 h-4"></i>
        <span><?= htmlspecialchars(I18n::t('logout')) ?></span>
      </button>
    </div>
  </aside>

  <!-- Main Admin Workspace -->
  <div class="lg:ps-72 min-h-screen flex flex-col">
    <!-- Dedicated Admin Topbar -->
    <header class="sticky top-0 z-30 backdrop-blur-md bg-[#F4F5F0]/90 dark:bg-[#0C1613]/90 border-b border-emerald-900/10 dark:border-amber-500/15 px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
      <div class="flex items-center gap-3">
        <button onclick="AdminPortal.toggleSidebar(true)" aria-label="Menu" class="lg:hidden p-2 rounded-xl bg-emerald-800 text-white">
          <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
        <div>
          <h1 id="adm-current-title" class="font-extrabold text-base sm:text-lg">لوحة الإحصائيات</h1>
        </div>
      </div>

      <div class="flex items-center gap-2">
        <button onclick="AdminPortal.clearCache()" class="px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/10 text-xs font-bold hidden sm:flex items-center gap-1.5">
          <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
          <span><?= $lang === 'ar' ? 'مسح الكاش' : 'Clear Cache' ?> (<?= $cacheCount ?>)</span>
        </button>
        <button onclick="AdminPortal.initDb()" class="px-3 py-2 rounded-xl bg-emerald-800 text-white text-xs font-bold flex items-center gap-1.5">
          <i data-lucide="database-zap" class="w-3.5 h-3.5"></i>
          <span class="hidden sm:inline"><?= htmlspecialchars(I18n::t('init_db_btn')) ?></span>
        </button>
        <button onclick="AdminPortal.toggleTheme()" class="p-2 rounded-xl bg-emerald-900/5 dark:bg-white/10">
          <i data-lucide="moon" class="w-4 h-4 dark:hidden"></i>
          <i data-lucide="sun" class="w-4 h-4 hidden dark:block text-amber-300"></i>
        </button>
      </div>
    </header>

    <main class="flex-1 p-4 sm:p-6 space-y-5 max-w-6xl w-full mx-auto">
      <div id="db-init-result" class="text-xs font-bold text-emerald-700 dark:text-amber-300"></div>

      <!-- 1. لوحة الإحصائيات -->
      <div id="adm-panel-stats" class="adm-panel space-y-5">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
          <?php
          $metrics = [
            ['سور القرآن الكريم', '114', 'book-open', 'text-emerald-700'],
            ['الأذكار والأدعية', count($azkarItems), 'sparkles', 'text-amber-600'],
            ['فصول السيرة والغزوات', count($seerah), 'landmark', 'text-emerald-700'],
            ['كتب المكتبة', count($books), 'library', 'text-amber-600'],
            ['القراء المعتمدون', count($reciters), 'headphones', 'text-emerald-700'],
            ['المصادر المفتوحة', count($sources), 'shield-check', 'text-amber-600'],
            ['ملفات الأذان المرفوعة', count($adhanFiles), 'volume-2', 'text-emerald-700'],
            ['ملفات الكاش المؤقت', $cacheCount, 'database', 'text-amber-600'],
          ];
          foreach ($metrics as [$mLabel, $mVal, $mIcon, $mCls]):
          ?>
            <div class="noor-card p-4">
              <div class="flex items-center justify-between text-xs opacity-70 mb-2">
                <span><?= $mLabel ?></span>
                <i data-lucide="<?= $mIcon ?>" class="w-4 h-4 <?= $mCls ?>"></i>
              </div>
              <div class="text-2xl font-extrabold"><?= $mVal ?></div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="noor-card p-5 space-y-3">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <h3 class="font-extrabold text-sm">حالة النظام ومراكز الـ API</h3>
            <button type="button" onclick="AdminPortal.checkApis()" class="px-3 py-1.5 rounded-xl bg-emerald-800 text-white text-xs font-bold flex items-center gap-1.5">
              <i data-lucide="activity" class="w-3.5 h-3.5"></i>
              <span>فحص اتصال المراكز الآن</span>
            </button>
          </div>
          <div id="adm-api-health-grid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-2.5 text-xs">
            <?php foreach ($settings['apis'] as $apiKey => $api): ?>
              <div class="p-3 rounded-xl bg-emerald-900/5 dark:bg-white/5 flex items-center justify-between gap-2">
                <div>
                  <div class="font-bold"><?= htmlspecialchars($api['name']) ?></div>
                  <div class="opacity-65 text-[11px]"><?= htmlspecialchars($api['role']) ?></div>
                </div>
                <span data-api-status="<?= htmlspecialchars($apiKey) ?>" class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= !empty($api['enabled']) ? 'bg-emerald-700/15 text-emerald-800 dark:text-emerald-300' : 'bg-red-500/15 text-red-700' ?>">
                  <?= !empty($api['enabled']) ? 'مفعّل' : 'معطّل' ?>
                </span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- 2. التحكم في مراكز الـ API -->
      <div id="adm-panel-apis" class="adm-panel hidden noor-card p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div>
            <h2 class="text-lg font-extrabold">التحكم في مراكز الـ API</h2>
            <p class="text-xs opacity-75">تفعيل أو تعطيل واجهات الربط الخارجية وتعديل روابطها</p>
          </div>
          <button onclick="AdminPortal.saveAll()" class="px-4 py-2 rounded-xl bg-emerald-800 text-white text-xs font-bold">حفظ التغييرات</button>
        </div>
        <div class="space-y-3">
          <?php foreach ($settings['apis'] as $apiKey => $api): ?>
            <div class="p-4 rounded-2xl bg-emerald-900/5 dark:bg-white/5 flex flex-wrap items-center justify-between gap-3">
              <div class="flex-1 min-w-[220px] space-y-1">
                <div class="font-bold text-sm"><?= htmlspecialchars($api['name']) ?> <span class="text-[11px] opacity-65">(<?= htmlspecialchars($api['role']) ?>)</span></div>
                <input type="url" data-api-url="<?= htmlspecialchars($apiKey) ?>" value="<?= htmlspecialchars($api['url']) ?>"
                       class="w-full px-3 py-1.5 rounded-lg bg-white dark:bg-[#0C1613] border border-emerald-900/15 text-xs font-mono">
              </div>
              <label class="inline-flex items-center gap-2 text-xs font-bold cursor-pointer">
                <input type="checkbox" data-api-enabled="<?= htmlspecialchars($apiKey) ?>" <?= !empty($api['enabled']) ? 'checked' : '' ?> class="w-4 h-4 accent-emerald-700">
                <span>مفعّل</span>
              </label>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- 2b. استيراد المحتوى المفتوح والتحقق من التراخيص -->
      <div id="adm-panel-importer" class="adm-panel hidden noor-card p-6 space-y-5">
        <div>
          <h2 class="text-lg font-extrabold">نظام استيراد المحتوى الإسلامي المفتوح والتحقق من التراخيص</h2>
          <p class="text-xs opacity-75">استيراد ملفات JSON من مستودعات GitHub المعتمدة مع فحص الترخيص ومنع التكرار تلقائياً</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-2.5 text-xs">
          <?php foreach (\Noor\ContentImporter::PRESETS as $pKey => $p): ?>
            <button type="button" onclick="AdminPortal.applyPreset('<?= htmlspecialchars($p['name']) ?>', '<?= htmlspecialchars($p['category']) ?>', '<?= htmlspecialchars($p['license']) ?>')"
                    class="p-3 rounded-xl bg-emerald-900/5 dark:bg-white/5 hover:bg-emerald-800 hover:text-white text-start transition">
              <div class="font-bold truncate"><?= htmlspecialchars($p['name']) ?></div>
              <div class="opacity-70 text-[10px] mt-0.5"><?= htmlspecialchars($p['category']) ?> • <?= htmlspecialchars($p['license']) ?></div>
            </button>
          <?php endforeach; ?>
        </div>

        <form onsubmit="AdminPortal.runImport(event)" class="space-y-3 text-xs">
          <div class="grid sm:grid-cols-3 gap-3">
            <div>
              <label class="block font-bold mb-1">نوع المحتوى</label>
              <select id="imp-type" class="w-full px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/10 border border-emerald-900/15 font-bold">
                <option value="azkar">الأذكار والأدعية (Azkar JSON)</option>
                <option value="books">الكتب والمكتبة (Books JSON)</option>
              </select>
            </div>
            <div>
              <label class="block font-bold mb-1">اسم المصدر / المستودع</label>
              <input type="text" id="imp-source" value="ModatherAli/open-azkar" class="w-full px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/15">
            </div>
            <div>
              <label class="block font-bold mb-1">الترخيص (License Validation)</label>
              <select id="imp-license" class="w-full px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/10 border border-emerald-900/15 font-bold">
                <option value="CC0-1.0">CC0-1.0 (مفتوح بالكامل)</option>
                <option value="MIT">MIT</option>
                <option value="CC-BY-4.0">CC-BY-4.0</option>
                <option value="CC-BY-NC-SA-4.0">CC-BY-NC-SA-4.0 (غير تجاري)</option>
                <option value="PUBLIC-DOMAIN">PUBLIC-DOMAIN</option>
                <option value="UNKNOWN">UNKNOWN (سيُمنع النشر التلقائي)</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block font-bold mb-1">رفع ملف JSON من جهازك</label>
            <input type="file" id="imp-file" accept=".json" class="w-full px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/15">
          </div>

          <div>
            <label class="block font-bold mb-1">أو لصق بيانات JSON مباشرة</label>
            <textarea id="imp-raw" rows="4" placeholder='[{"zekr":"سُبْحَانَ اللَّهِ","count":33,"reference":"صحيح مسلم"}]'
                      class="w-full px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/15 font-mono"></textarea>
          </div>

          <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-bold">
              استيراد والتحقق من الترخيص
            </button>
            <span id="imp-result" class="font-bold text-emerald-700 dark:text-amber-300"></span>
          </div>
        </form>
      </div>

      <!-- 3. إدارة القرآن ومصادره -->
      <div id="adm-panel-quran" class="adm-panel hidden noor-card p-6 space-y-4">
        <h2 class="text-lg font-extrabold">إدارة القرآن الكريم ومصادره (114 سورة • 604 صفحات)</h2>
        <p class="text-xs opacity-75">النص العثماني محمي ضد التعديل اليدوي لضمان سلامة النص القرآني، ومصدره الرسمي من Tanzil وAlQuran Cloud وQuran Foundation.</p>
        <div class="grid sm:grid-cols-2 gap-3 text-xs">
          <div class="p-4 rounded-2xl bg-emerald-900/5 dark:bg-white/5"><strong>المصدر الأساسي:</strong> Quran Foundation API v4 & Tanzil Uthmani</div>
          <div class="p-4 rounded-2xl bg-emerald-900/5 dark:bg-white/5"><strong>ملف الفهرس المحلي:</strong> database/surahs114.json (114 سورة)</div>
        </div>
      </div>

      <!-- 4. إدارة التفاسير -->
      <div id="adm-panel-tafsir" class="adm-panel hidden noor-card p-6 space-y-4">
        <h2 class="text-lg font-extrabold">إدارة التفاسير المعتمدة</h2>
        <div class="space-y-2 text-sm">
          <div class="p-3.5 rounded-xl bg-emerald-900/5 dark:bg-white/5 flex justify-between"><span>التفسير الميسر (ar.muyassar)</span><span class="noor-badge-gold text-xs px-2.5 py-0.5 rounded-full font-bold">مفعّل في المصحف</span></div>
          <div class="p-3.5 rounded-xl bg-emerald-900/5 dark:bg-white/5 flex justify-between"><span>تفسير ابن كثير</span><span class="noor-badge-gold text-xs px-2.5 py-0.5 rounded-full font-bold">مفعّل في المكتبة</span></div>
          <div class="p-3.5 rounded-xl bg-emerald-900/5 dark:bg-white/5 flex justify-between"><span>تفسير السعدي (تيسير الكريم الرحمن)</span><span class="noor-badge-gold text-xs px-2.5 py-0.5 rounded-full font-bold">مفعّل في المكتبة</span></div>
        </div>
      </div>

      <!-- 5. إدارة الأذكار والأدعية -->
      <div id="adm-panel-azkar" class="adm-panel hidden noor-card p-6 space-y-4">
        <h2 class="text-lg font-extrabold">إدارة الأذكار والأدعية (<?= count($azkarItems) ?> ذكر ودعاء)</h2>
        <div class="space-y-2 max-h-96 overflow-y-auto text-xs">
          <?php foreach ($azkarItems as $az): ?>
            <div class="p-3 rounded-xl bg-emerald-900/5 dark:bg-white/5 flex items-center justify-between gap-3">
              <span class="truncate font-semibold"><?= htmlspecialchars($az['text_ar']) ?></span>
              <span class="noor-badge-gold px-2 py-0.5 rounded-full shrink-0"><?= htmlspecialchars($az['hadith_grade'] ?? 'Sahih') ?> • Published</span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- 6. إدارة السيرة والأحاديث -->
      <div id="adm-panel-seerah" class="adm-panel hidden noor-card p-6 space-y-4">
        <h2 class="text-lg font-extrabold">إدارة السيرة النبوية والغزوات والأحاديث</h2>
        <div class="space-y-2 text-xs">
          <?php foreach ($seerah as $sec): ?>
            <div class="p-3 rounded-xl bg-emerald-900/5 dark:bg-white/5 flex items-center justify-between gap-3">
              <span class="font-bold"><?= htmlspecialchars($sec['title_ar']) ?></span>
              <span class="opacity-70"><?= htmlspecialchars($sec['period_years'] ?? '') ?> • Published</span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- 7. إدارة الكتب والمكتبة -->
      <div id="adm-panel-library" class="adm-panel hidden noor-card p-6 space-y-4">
        <h2 class="text-lg font-extrabold">إدارة الكتب والمكتبة الإسلامية (<?= count($books) ?> كتاباً)</h2>
        <div class="space-y-2 max-h-96 overflow-y-auto text-xs">
          <?php foreach ($books as $bk): ?>
            <div class="p-3 rounded-xl bg-emerald-900/5 dark:bg-white/5 flex items-center justify-between gap-3">
              <div>
                <div class="font-bold"><?= htmlspecialchars($bk['title_ar']) ?></div>
                <div class="opacity-70"><?= htmlspecialchars($bk['author_ar']) ?> • <?= htmlspecialchars($bk['source_name'] ?? '') ?></div>
              </div>
              <span class="noor-badge-gold px-2 py-0.5 rounded-full shrink-0"><?= htmlspecialchars($bk['license_code'] ?? 'OPEN') ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- 8. إدارة القراء والتسجيلات -->
      <div id="adm-panel-reciters" class="adm-panel hidden noor-card p-6 space-y-4">
        <h2 class="text-lg font-extrabold">إدارة القراء والتسجيلات والأذان</h2>
        <div class="space-y-2 text-xs">
          <?php foreach ($reciters as $rc): ?>
            <div class="p-3 rounded-xl bg-emerald-900/5 dark:bg-white/5 flex items-center justify-between gap-3">
              <span class="font-bold"><?= htmlspecialchars($rc['name_ar']) ?></span>
              <span class="font-mono opacity-70 truncate max-w-xs"><?= htmlspecialchars($rc['audio_base_url']) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- 9. إدارة الدول والمدن -->
      <div id="adm-panel-geo" class="adm-panel hidden noor-card p-6 space-y-4">
        <h2 class="text-lg font-extrabold">إدارة الدول والمدن ومواقيت الصلاة</h2>
        <p class="text-xs opacity-75">البحث العالمي مفعّل عبر OpenStreetMap Nominatim، والحساب الفلكي المحلي مدمج دون إنترنت مع مزامنة AlAdhan API وتحديد تلقائي للموقع عبر IP/GPS.</p>
      </div>

      <!-- 10. إدارة اللغات والترجمات -->
      <div id="adm-panel-langs" class="adm-panel hidden noor-card p-6 space-y-4">
        <h2 class="text-lg font-extrabold">إدارة اللغات والترجمات (AR / FR / EN)</h2>
        <div class="grid sm:grid-cols-3 gap-3 text-xs">
          <div class="p-4 rounded-xl bg-emerald-900/5 dark:bg-white/5"><strong>العربية (ar):</strong> RTL • مفعّلة 100%</div>
          <div class="p-4 rounded-xl bg-emerald-900/5 dark:bg-white/5"><strong>Français (fr):</strong> LTR • مفعّلة 100%</div>
          <div class="p-4 rounded-xl bg-emerald-900/5 dark:bg-white/5"><strong>English (en):</strong> LTR • مفعّلة 100%</div>
        </div>
      </div>

      <!-- 11. إدارة المستخدمين والصلاحيات -->
      <div id="adm-panel-users" class="adm-panel hidden noor-card p-6 space-y-4">
        <h2 class="text-lg font-extrabold">إدارة المستخدمين والصلاحيات (RBAC)</h2>
        <div class="grid sm:grid-cols-2 gap-2.5 text-xs">
          <div class="p-3 rounded-xl bg-emerald-900/5 dark:bg-white/5"><strong>Super Administrator:</strong> تحكم كامل بالنظام</div>
          <div class="p-3 rounded-xl bg-emerald-900/5 dark:bg-white/5"><strong>Content Administrator:</strong> إدارة السيرة والكتب والأذكار</div>
          <div class="p-3 rounded-xl bg-emerald-900/5 dark:bg-white/5"><strong>Religious Reviewer:</strong> مراجعة واعتماد النصوص الشرعية</div>
          <div class="p-3 rounded-xl bg-emerald-900/5 dark:bg-white/5"><strong>Audio Administrator:</strong> إدارة القراء والتسجيلات والأذان</div>
        </div>
      </div>

      <!-- 12. إدارة الصفحة الرئيسية -->
      <div id="adm-panel-homepage" class="adm-panel hidden noor-card p-6 space-y-4">
        <div class="flex items-center justify-between">
          <h2 class="text-lg font-extrabold">إدارة أقسام الصفحة الرئيسية</h2>
          <button onclick="AdminPortal.saveAll()" class="px-4 py-2 rounded-xl bg-emerald-800 text-white text-xs font-bold">حفظ</button>
        </div>
        <div class="space-y-2.5 text-xs">
          <?php
          $hpLabels = [
            'show_daily_verse' => 'عرض آية اليوم',
            'show_animated_azkar' => 'عرض الأذكار والأدعية المتحركة',
            'show_prayer_tracker' => 'عرض متابعة الصلوات الخمس',
            'show_featured_seerah' => 'عرض محطة السيرة النبوية',
            'show_recent_books' => 'عرض أحدث كتب المكتبة',
          ];
          foreach ($hpLabels as $hpKey => $hpLabel):
          ?>
            <label class="p-3.5 rounded-xl bg-emerald-900/5 dark:bg-white/5 flex items-center justify-between cursor-pointer">
              <span class="font-bold"><?= $hpLabel ?></span>
              <input type="checkbox" data-hp-key="<?= $hpKey ?>" <?= !empty($settings['homepage'][$hpKey]) ? 'checked' : '' ?> class="w-4 h-4 accent-emerald-700">
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- 13. مصادر المحتوى والتراخيص -->
      <div id="adm-panel-sources" class="adm-panel hidden noor-card p-6 overflow-x-auto">
        <h2 class="text-lg font-extrabold mb-4"><?= htmlspecialchars(I18n::t('open_sources_guide')) ?></h2>
        <table class="w-full text-xs text-start border-collapse">
          <thead>
            <tr class="border-b border-emerald-900/15 dark:border-white/10 uppercase opacity-70">
              <th class="py-2 px-3 text-start">Source</th>
              <th class="py-2 px-3 text-start">Category</th>
              <th class="py-2 px-3 text-start">License</th>
              <th class="py-2 px-3 text-start">Link</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-emerald-900/10 dark:divide-white/5">
            <?php foreach ($sources as $src): ?>
              <tr>
                <td class="py-2.5 px-3 font-bold"><?= htmlspecialchars($src['name']) ?></td>
                <td class="py-2.5 px-3 uppercase"><?= htmlspecialchars($src['category']) ?></td>
                <td class="py-2.5 px-3"><span class="noor-badge-gold text-[10px] px-2 py-0.5 rounded-full font-bold"><?= htmlspecialchars($src['license_code'] ?? 'OPEN') ?></span></td>
                <td class="py-2.5 px-3"><a href="<?= htmlspecialchars($src['url']) ?>" target="_blank" rel="noopener noreferrer" class="text-emerald-700 dark:text-emerald-300 font-bold hover:underline">URL</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- 14. سجلات التدقيق وإعدادات النظام -->
      <div id="adm-panel-audit" class="adm-panel hidden noor-card p-6 space-y-5">
        <div class="flex items-center justify-between">
          <h2 class="text-lg font-extrabold">سجلات التدقيق وإعدادات النظام</h2>
          <button onclick="AdminPortal.saveAll()" class="px-4 py-2 rounded-xl bg-emerald-800 text-white text-xs font-bold">حفظ الإعدادات</button>
        </div>
        <div class="grid sm:grid-cols-2 gap-3 text-xs">
          <div>
            <label class="block font-bold mb-1">اسم المنصة</label>
            <input type="text" id="sys-site-name" value="<?= htmlspecialchars($settings['system']['site_name']) ?>" class="w-full px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/15">
          </div>
          <div>
            <label class="block font-bold mb-1">مدة الكاش (ساعات)</label>
            <input type="number" id="sys-cache-ttl" value="<?= (int)$settings['system']['cache_ttl_hours'] ?>" class="w-full px-3 py-2 rounded-xl bg-emerald-900/5 dark:bg-white/5 border border-emerald-900/15">
          </div>
        </div>
        <div class="space-y-2">
          <h3 class="font-bold text-xs opacity-75">آخر سجلات التدقيق</h3>
          <div class="space-y-1.5 max-h-56 overflow-y-auto text-xs font-mono">
            <?php foreach ($settings['audit_logs'] as $log): ?>
              <div class="p-2.5 rounded-lg bg-emerald-900/5 dark:bg-white/5 flex flex-wrap justify-between gap-2">
                <span><?= htmlspecialchars($log['action']) ?> — <?= htmlspecialchars($log['details']) ?></span>
                <span class="opacity-65"><?= htmlspecialchars($log['time']) ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script>
  window.AdminPortal = (function () {
    const isRtl = <?= json_encode($dir === 'rtl') ?>;

    function toggleSidebar(open) {
      const sb = document.getElementById('adm-sidebar');
      const bd = document.getElementById('adm-backdrop');
      if (!sb || !bd) return;
      const closedCls = isRtl ? 'translate-x-full' : '-translate-x-full';
      if (open) {
        sb.classList.remove(closedCls);
        bd.classList.remove('hidden');
      } else {
        sb.classList.add(closedCls);
        bd.classList.add('hidden');
      }
    }

    function tab(name, label) {
      document.querySelectorAll('.adm-panel').forEach((p) => p.classList.add('hidden'));
      const activePanel = document.getElementById('adm-panel-' + name);
      if (activePanel) activePanel.classList.remove('hidden');

      document.querySelectorAll('.adm-nav-btn').forEach((b) => {
        b.className = 'adm-nav-btn w-full text-start px-3.5 py-2.5 rounded-xl text-xs font-bold flex items-center gap-3 transition text-emerald-100/85 hover:bg-white/10 hover:text-white';
      });
      const activeBtn = document.getElementById('adm-nav-' + name);
      if (activeBtn) {
        activeBtn.className = 'adm-nav-btn w-full text-start px-3.5 py-2.5 rounded-xl text-xs font-bold flex items-center gap-3 transition bg-amber-400 text-emerald-950 shadow';
      }
      const titleEl = document.getElementById('adm-current-title');
      if (titleEl && label) titleEl.textContent = label;
      toggleSidebar(false);
    }

    function toggleTheme() {
      const isDark = document.documentElement.classList.toggle('dark');
      localStorage.setItem('noor_theme', isDark ? 'dark' : 'light');
    }

    async function saveAll() {
      const apis = {};
      document.querySelectorAll('[data-api-enabled]').forEach((cb) => {
        const k = cb.dataset.apiEnabled;
        const urlInput = document.querySelector(`[data-api-url="${k}"]`);
        apis[k] = { enabled: cb.checked, url: urlInput ? urlInput.value : '' };
      });
      const homepage = {};
      document.querySelectorAll('[data-hp-key]').forEach((cb) => { homepage[cb.dataset.hpKey] = cb.checked; });
      const system = {
        site_name: document.getElementById('sys-site-name')?.value || 'NOOR',
        cache_ttl_hours: Number(document.getElementById('sys-cache-ttl')?.value || 24)
      };
      const res = await fetch('./api/index.php?route=admin/save-settings', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ apis, homepage, system })
      });
      const json = await res.json();
      const out = document.getElementById('db-init-result');
      if (out) out.textContent = json.ok ? '✓ تم حفظ إعدادات الإدارة ومراكز الـ API بنجاح' : 'Error saving';
    }

    async function clearCache() {
      const res = await fetch('./api/index.php?route=admin/clear-cache', { method: 'POST' });
      const json = await res.json();
      const out = document.getElementById('db-init-result');
      if (out) out.textContent = json.ok ? `✓ تم مسح ${json.cleared} ملف كاش` : 'Error';
    }

    async function initDb() {
      const res = await fetch('./api/index.php?route=admin/init-db', { method: 'POST' });
      const json = await res.json();
      const out = document.getElementById('db-init-result');
      if (out) out.textContent = json.message || (json.ok ? 'OK' : 'Error');
    }

    async function checkApis() {
      const badges = document.querySelectorAll('[data-api-status]');
      badges.forEach((b) => { b.textContent = '...'; });
      try {
        const res = await fetch('./api/index.php?route=health');
        const j = await res.json();
        badges.forEach((b) => {
          b.textContent = j.ok ? 'متصل ✓' : 'غير متصل';
        });
      } catch (_) {
        badges.forEach((b) => { b.textContent = 'خطأ اتصال'; });
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      if (localStorage.getItem('noor_theme') === 'dark') document.documentElement.classList.add('dark');
      if (window.lucide) window.lucide.createIcons();
      document.querySelectorAll('[data-adm-tab]').forEach((btn) => {
        btn.addEventListener('click', () => {
          tab(btn.dataset.admTab, btn.dataset.admLabel);
        });
      });
    });

    function applyPreset(name, cat, lic) {
      document.getElementById('imp-source').value = name;
      document.getElementById('imp-license').value = lic;
      const typeSel = document.getElementById('imp-type');
      if (typeSel && (cat === 'azkar' || cat === 'books')) typeSel.value = cat;
    }

    async function runImport(e) {
      e.preventDefault();
      const out = document.getElementById('imp-result');
      if (out) out.textContent = '...';
      const fd = new FormData();
      fd.append('type', document.getElementById('imp-type').value);
      fd.append('source_name', document.getElementById('imp-source').value);
      fd.append('license', document.getElementById('imp-license').value);
      const fileInp = document.getElementById('imp-file');
      if (fileInp && fileInp.files[0]) {
        fd.append('dataset_file', fileInp.files[0]);
      } else {
        fd.append('raw_json', document.getElementById('imp-raw').value);
      }
      const res = await fetch('./api/index.php?route=admin/import', { method: 'POST', body: fd });
      const j = await res.json();
      if (out) {
        out.textContent = j.ok
          ? `✓ تم استيراد ${j.imported} عنصر (مكرر: ${j.duplicates}) — الحالة: ${j.status}`
          : `✗ خطأ: ${j.error || 'Import failed'}`;
      }
    }

    return { toggleSidebar, tab, toggleTheme, saveAll, clearCache, initDb, checkApis, applyPreset, runImport };
  })();
  </script>
<?php endif; ?>
</body>
</html>
