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

function renderSingleView(string $page, string $lang, array $extraGet = []): string
{
    $_GET = array_merge(['page' => $page, 'lang' => $lang], $extraGet);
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

function renderPageHtml(string $page, string $lang): string
{
    if ($page === 'azkar') {
        return renderSingleView('azkar', $lang, ['category' => '']);
    }
    if ($page === 'community') {
        $_GET = ['page' => 'community', 'lang' => $lang];
        \Noor\I18n::init();

        ob_start();
        require __DIR__ . '/../views/layout/header.php';
        $header = (string)ob_get_clean();

        $renderTab = function (string $tab) use ($lang): string {
            $_GET = ['page' => 'community', 'lang' => $lang, 'tab' => $tab];
            ob_start();
            require __DIR__ . '/../views/community.php';
            return (string)ob_get_clean();
        };
        $mosques = $renderTab('mosques');
        $kids = $renderTab('kids');
        $ramadan = $renderTab('ramadan');

        ob_start();
        require __DIR__ . '/../views/layout/footer.php';
        $footer = (string)ob_get_clean();

        $s1 = strpos($mosques, '<!-- TAB 1:');
        $e1 = strrpos($mosques, '</section>');
        $s2 = strpos($kids, '<!-- TAB 2:');
        $e2 = strrpos($kids, '</section>');
        $s3 = strpos($ramadan, '<!-- TAB 3:');
        $e3 = strrpos($ramadan, '</section>');

        if ($s1 !== false && $s2 !== false && $s3 !== false) {
            $banner = substr($mosques, 0, $s1);
            $t1 = '<div id="comm-panel-mosques" class="comm-panel">' . substr($mosques, $s1, $e1 - $s1) . '</div>';
            $t2 = '<div id="comm-panel-kids" class="comm-panel hidden">' . substr($kids, $s2, $e2 - $s2) . '</div>';
            $t3 = '<div id="comm-panel-ramadan" class="comm-panel hidden">' . substr($ramadan, $s3, $e3 - $s3) . '</div>';
            $script = <<<HTML
  <script>
  document.addEventListener('DOMContentLoaded', () => {
    const tab = new URLSearchParams(location.search).get('tab') || 'mosques';
    document.querySelectorAll('.comm-panel').forEach(p => p.classList.add('hidden'));
    const active = document.getElementById('comm-panel-' + tab) || document.getElementById('comm-panel-mosques');
    if (active) active.classList.remove('hidden');
  });
  </script></section>
HTML;
            return $header . $banner . $t1 . $t2 . $t3 . $script . $footer;
        }
        return $header . $mosques . $footer;
    }
    return renderSingleView($page, $lang);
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
