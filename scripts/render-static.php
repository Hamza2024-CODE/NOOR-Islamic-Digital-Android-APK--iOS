<?php
declare(strict_types=1);

/**
 * Renders NOOR PHP views into static HTML pages inside mobile-www/ for Capacitor (APK & iOS).
 * Executed automatically by scripts/build-mobile.mjs when PHP CLI is available.
 */
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/Auth.php';
require_once __DIR__ . '/../app/I18n.php';
require_once __DIR__ . '/../app/Repository.php';
require_once __DIR__ . '/../app/Icons.php';

$outDir = realpath(__DIR__ . '/..') . DIRECTORY_SEPARATOR . 'mobile-www';
$pages = ['home', 'quran', 'mushaf', 'prayer', 'azkar', 'seerah', 'library', 'audio', 'tools', 'academy', 'community', 'settings', 'tv'];
$langs = ['ar', 'fr', 'en'];

function renderPageHtml(string $page, string $lang): string
{
    $_GET['page'] = $page;
    $_GET['lang'] = $lang;
    \Noor\I18n::init();

    ob_start();
    if ($page === 'tv') {
        require __DIR__ . '/../views/tv.php';
    } else {
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $page . '.php';
        require __DIR__ . '/../views/layout/footer.php';
    }
    return (string)ob_get_clean();
}

foreach ($langs as $lang) {
    $dir = $lang === 'ar' ? $outDir : ($outDir . DIRECTORY_SEPARATOR . $lang);
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    foreach ($pages as $page) {
        $html = renderPageHtml($page, $lang);
        $file = ($page === 'home' ? 'index' : $page) . '.html';
        file_put_contents($dir . DIRECTORY_SEPARATOR . $file, $html);
    }
}
echo "Rendered " . (count($pages) * count($langs)) . " static HTML pages via PHP.\n";
