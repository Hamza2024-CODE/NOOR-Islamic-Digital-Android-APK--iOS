<?php
use Noor\Auth;
use Noor\Database;
use Noor\I18n;
use Noor\Icons;

$lang = I18n::lang();
$dir = I18n::dir();
$page = $_GET['page'] ?? 'home';
$user = Auth::user();
$dbConnected = Database::isConnected();
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>" dir="<?= htmlspecialchars($dir) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="referrer" content="no-referrer">
  <meta name="theme-color" content="#123D32">
  <title><?= htmlspecialchars(I18n::t('app_full_name')) ?> — <?= htmlspecialchars(I18n::t('tagline')) ?></title>
  <link rel="manifest" href="./api/index.php?route=manifest" crossorigin="use-credentials">
  <link rel="icon" type="image/png" sizes="192x192" href="./assets/icons/icon-192.png">
  <link rel="icon" type="image/png" sizes="512x512" href="./assets/icons/icon-512.png">
  <link rel="apple-touch-icon" sizes="192x192" href="./assets/icons/icon-192.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Amiri+Quran&family=Amiri:wght@400;700&family=Cairo:wght@400;600;700;800&family=Noto+Naskh+Arabic:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            noorDeep: '#123D32',
            noorPrimary: '#167D60',
            noorGold: '#C7A45B',
            noorBg: '#F7F6F0',
            noorDark: '#101C18'
          }
        }
      }
    };
    window.NOOR_I18N = <?= json_encode(I18n::all(), JSON_UNESCAPED_UNICODE) ?>;
  </script>
  <link rel="stylesheet" href="./assets/css/noor.css">
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="./assets/js/prayer-calc.js"></script>
</head>
<body class="min-h-screen antialiased">

  <!-- Floating Glassmorphic Pill Header -->
  <header class="sticky top-0 z-40 px-3 sm:px-6 lg:px-8 pt-2.5" style="padding-top: max(0.75rem, env(safe-area-inset-top, 0px));">
    <div class="w-full noor-glass-pill px-3 sm:px-5 h-16 flex items-center justify-between gap-2">
      <!-- Brand + Transparent Logo -->
      <a href="?page=home" class="flex items-center gap-2.5 shrink-0">
        <img src="./assets/icons/noor-logo.png" alt="NOOR" class="w-10 h-10 object-contain drop-shadow-md">
        <div class="hidden sm:block">
          <div class="font-extrabold text-base leading-tight text-amber-200 whitespace-nowrap"><?= htmlspecialchars(I18n::t('app_name')) ?></div>
          <div class="text-[10px] text-emerald-100/80 hidden 2xl:block whitespace-nowrap"><?= htmlspecialchars(I18n::t('tagline')) ?></div>
        </div>
      </a>

      <!-- Desktop Islamic Pill Navigation -->
      <nav class="hidden lg:flex items-center gap-1 xl:gap-1.5 text-xs font-bold min-w-0 overflow-x-auto no-scrollbar">
        <?php
        $navItems = [
          'home' => ['nav_home', 'home'],
          'mushaf' => ['quran_title', 'mushaf'],
          'quran' => ['nav_quran', 'quran'],
          'prayer' => ['nav_prayer', 'prayer'],
          'azkar' => ['nav_azkar', 'azkar'],
          'seerah' => ['nav_seerah', 'seerah'],
          'library' => ['nav_library', 'library'],
          'audio' => ['nav_audio', 'audio'],
          'tools' => ['nav_tools', 'seerah'],
          'academy' => ['nav_academy', 'quran'],
          'community' => ['nav_community', 'prayer'],
        ];
        foreach ($navItems as $slug => [$labelKey, $iconName]):
          $isActive = $page === $slug;
        ?>
          <a href="?page=<?= $slug ?>"
             title="<?= htmlspecialchars(I18n::t($labelKey)) ?>"
             class="noor-pill-item whitespace-nowrap shrink-0 <?= $isActive ? 'active px-3.5 py-2' : 'px-2.5 py-2' ?> flex items-center gap-1.5">
            <?= Icons::svg($iconName, 'w-4 h-4 shrink-0') ?>
            <span class="<?= $isActive ? '' : 'hidden 2xl:inline' ?>"><?= htmlspecialchars(I18n::t($labelKey)) ?></span>
          </a>
        <?php endforeach; ?>
      </nav>

      <!-- Right Controls: Install App, TV Mode, Language & Theme inside the Pill -->
      <div class="flex items-center gap-1.5 shrink-0">
        <button type="button" id="install-app-btn" onclick="NoorApp.installPwa()"
                title="<?= $lang === 'ar' ? 'تثبيت التطبيق' : 'Install App' ?>"
                class="hidden items-center gap-1 px-2.5 py-1.5 rounded-full bg-amber-400 hover:bg-amber-300 text-emerald-950 text-[11px] font-extrabold transition shadow shrink-0 whitespace-nowrap">
          <i data-lucide="download" class="w-3.5 h-3.5"></i>
          <span class="hidden sm:inline"><?= $lang === 'ar' ? 'تثبيت' : ($lang === 'fr' ? 'Installer' : 'Install') ?></span>
        </button>

        <a href="?page=tv" title="<?= htmlspecialchars(I18n::t('nav_tv')) ?>" class="hidden sm:flex p-2 rounded-full bg-white/10 text-amber-200 hover:bg-white/20 transition">
          <i data-lucide="tv" class="w-4 h-4"></i>
        </a>

        <div class="flex items-center bg-white/10 rounded-full p-1 text-[11px] font-bold">
          <?php foreach (['ar' => 'ع', 'fr' => 'FR', 'en' => 'EN'] as $code => $label): ?>
            <a href="?page=<?= htmlspecialchars($page) ?>&lang=<?= $code ?>"
               class="px-2.5 py-1 rounded-full transition <?= $lang === $code ? 'bg-amber-400 text-emerald-950 shadow' : 'text-emerald-100/80 hover:text-white' ?>">
              <?= $label ?>
            </a>
          <?php endforeach; ?>
        </div>

        <a href="?page=settings" title="<?= htmlspecialchars(I18n::t('nav_settings')) ?>"
           class="p-2 rounded-full transition <?= $page === 'settings' ? 'bg-amber-400 text-emerald-950 shadow' : 'bg-white/10 text-amber-200 hover:bg-white/20' ?>">
          <i data-lucide="settings" class="w-4 h-4"></i>
        </a>

        <button onclick="NoorApp.toggleTheme()" aria-label="Toggle theme" class="p-2 rounded-full bg-white/10 text-amber-200 hover:bg-white/20 transition">
          <i data-lucide="moon" class="w-4 h-4 dark:hidden"></i>
          <i data-lucide="sun" class="w-4 h-4 hidden dark:block"></i>
        </button>
      </div>
    </div>
  </header>

  <main class="w-full min-h-[calc(100vh-14rem)] px-2.5 sm:px-6 lg:px-8 py-4 sm:py-6 overflow-x-hidden">
