<?php
declare(strict_types=1);

require_once __DIR__ . '/app/Database.php';
require_once __DIR__ . '/app/Auth.php';
require_once __DIR__ . '/app/I18n.php';
require_once __DIR__ . '/app/Repository.php';
require_once __DIR__ . '/app/Icons.php';
require_once __DIR__ . '/app/AdminSettings.php';
require_once __DIR__ . '/app/ContentImporter.php';

use Noor\Auth;
use Noor\I18n;

Auth::initSession();
I18n::init();

$allowedPages = ['home', 'quran', 'mushaf', 'prayer', 'azkar', 'seerah', 'library', 'audio', 'tools', 'academy', 'community', 'settings', 'tv', 'admin'];
$page = $_GET['page'] ?? 'home';
if (!in_array($page, $allowedPages, true)) {
    $page = 'home';
}

if ($page === 'admin') {
    require __DIR__ . '/views/admin.php';
    exit;
}

if ($page === 'tv') {
    require __DIR__ . '/views/tv.php';
    exit;
}

require __DIR__ . '/views/layout/header.php';
require __DIR__ . '/views/' . $page . '.php';
require __DIR__ . '/views/layout/footer.php';
