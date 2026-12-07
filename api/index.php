<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/Auth.php';
require_once __DIR__ . '/../app/I18n.php';
require_once __DIR__ . '/../app/Repository.php';
require_once __DIR__ . '/../app/AdminSettings.php';
require_once __DIR__ . '/../app/ContentImporter.php';

use Noor\Auth;
use Noor\Database;
use Noor\I18n;
use Noor\Repository;

Auth::initSession();
I18n::init();

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$route = $_GET['route'] ?? '';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

function jsonOut(array $data, int $code = 200): void
{
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function fetchCachedRemote(string $cacheKey, string $url, int $ttlSeconds = 3600): ?array
{
    $cacheDir = __DIR__ . '/../storage/cache';
    if (!is_dir($cacheDir)) {
        @mkdir($cacheDir, 0775, true);
    }
    $file = $cacheDir . '/' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $cacheKey) . '.json';
    if (file_exists($file) && (time() - filemtime($file)) < $ttlSeconds) {
        $raw = file_get_contents($file);
        if ($raw) {
            return json_decode($raw, true);
        }
    }

    $ctx = stream_context_create([
        'http' => [
            'timeout' => 6,
            'header' => "User-Agent: NOOR-Islamic-Platform/1.0\r\nAccept: application/json\r\n",
        ],
    ]);
    $raw = @file_get_contents($url, false, $ctx);
    if ($raw !== false) {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            @file_put_contents($file, $raw);
            return $decoded;
        }
    }
    if (file_exists($file)) {
        return json_decode(file_get_contents($file), true);
    }
    return null;
}

// Public GET endpoints
if ($method === 'GET') {
    switch ($route) {
        case 'manifest':
            header('Content-Type: application/manifest+json; charset=utf-8');
            header('Cache-Control: public, max-age=3600');
            readfile(__DIR__ . '/../manifest.webmanifest');
            exit;

        case 'health':
            jsonOut([
                'ok' => true,
                'db_connected' => Database::isConnected(),
                'lang' => I18n::lang(),
                'user' => Auth::user(),
            ]);

        case 'app/version':
            header('Access-Control-Allow-Origin: *');
            header('Cache-Control: no-store, no-cache, must-revalidate');
            $releaseFile = __DIR__ . '/../config/app_release.json';
            $release = file_exists($releaseFile)
                ? (json_decode(file_get_contents($releaseFile) ?: '{}', true) ?: [])
                : [];
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'noor-h.gt.tc';
            $baseDir = rtrim(str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '/api/index.php'))), '/');
            $baseUrl = $scheme . '://' . $host . $baseDir;

            $apkLocal = file_exists(__DIR__ . '/../downloads/noor-android.apk');
            $ipaLocal = file_exists(__DIR__ . '/../downloads/noor-ios.ipa');
            $releasesPage = 'https://github.com/Hamza2024-CODE/NOOR-Islamic-Digital-Android-APK--iOS/releases';

            $apkUrl = $apkLocal
                ? ($baseUrl . '/downloads/noor-android.apk')
                : ($release['android_apk_url'] ?? $releasesPage);
            if (str_starts_with($apkUrl, './')) {
                $apkUrl = $apkLocal ? ($baseUrl . substr($apkUrl, 1)) : $releasesPage;
            }
            $iosUrl = $ipaLocal
                ? ($baseUrl . '/downloads/noor-ios.ipa')
                : ($release['ios_url'] ?? $releasesPage);

            jsonOut([
                'ok' => true,
                'version' => (string)($release['version'] ?? '1.0.0'),
                'versionCode' => (int)($release['versionCode'] ?? 1),
                'android_apk_url' => $apkUrl,
                'ios_url' => $iosUrl,
                'notes_ar' => (string)($release['notes_ar'] ?? ''),
                'notes_fr' => (string)($release['notes_fr'] ?? ''),
                'notes_en' => (string)($release['notes_en'] ?? ''),
            ]);

        case 'sources':
            jsonOut(['ok' => true, 'data' => Repository::getContentSources()]);

        case 'azkar':
            $cat = $_GET['category'] ?? null;
            jsonOut([
                'ok' => true,
                'categories' => Repository::getAzkarCategories(),
                'items' => Repository::getAzkarItems($cat ?: null),
            ]);

        case 'seerah':
            jsonOut(['ok' => true, 'data' => Repository::getSeerahSections()]);

        case 'library':
            $cat = $_GET['category'] ?? null;
            $q = $_GET['q'] ?? null;
            jsonOut(['ok' => true, 'data' => Repository::getLibraryBooks($cat ?: null, $q ?: null)]);

        case 'audio':
            $cat = $_GET['category'] ?? null;
            jsonOut([
                'ok' => true,
                'reciters' => Repository::getReciters(),
                'tracks' => Repository::getAudioTracks($cat ?: null),
            ]);

        case 'quran/surahs':
            $localSurahs = json_decode(@file_get_contents(__DIR__ . '/../database/surahs114.json') ?: '[]', true);
            if (is_array($localSurahs) && count($localSurahs) === 114) {
                jsonOut(['ok' => true, 'source' => 'Tanzil / AlQuran Cloud (114 Surahs)', 'data' => $localSurahs]);
            }
            $remote = fetchCachedRemote('quran_surahs', 'https://api.alquran.cloud/v1/surah', 86400 * 30);
            if ($remote && isset($remote['data'])) {
                jsonOut(['ok' => true, 'source' => 'AlQuran Cloud / Tanzil', 'data' => $remote['data']]);
            }
            jsonOut(['ok' => true, 'source' => 'offline-fallback', 'data' => $localSurahs ?: []]);

        case 'adhan/list':
            $adhanDir = __DIR__ . '/../storage/adhan';
            $custom = [];
            if (is_dir($adhanDir)) {
                foreach (glob($adhanDir . '/*.{mp3,wav,ogg,m4a}', GLOB_BRACE) as $f) {
                    $name = basename($f);
                    $custom[] = ['name' => $name, 'url' => './storage/adhan/' . rawurlencode($name)];
                }
            }
            jsonOut(['ok' => true, 'custom' => $custom]);

        case 'tts':
            $text = trim($_GET['text'] ?? '');
            $tl = in_array($_GET['tl'] ?? 'ar', ['ar', 'fr', 'en'], true) ? $_GET['tl'] : 'ar';
            if ($text === '') {
                http_response_code(400);
                exit;
            }
            $ttsUrl = 'https://translate.google.com/translate_tts?ie=UTF-8&client=tw-ob&tl=' . $tl . '&q=' . urlencode(mb_substr($text, 0, 180));
            $ctx = stream_context_create(['http' => ['timeout' => 6, 'header' => "User-Agent: Mozilla/5.0\r\n"]]);
            $audio = @file_get_contents($ttsUrl, false, $ctx);
            if ($audio !== false && strlen($audio) > 200) {
                header('Content-Type: audio/mpeg');
                header('Cache-Control: public, max-age=86400');
                echo $audio;
                exit;
            }
            http_response_code(502);
            exit;

        case 'quran/surah':
            $id = max(1, min(114, (int)($_GET['id'] ?? 1)));
            $lang = $_GET['lang'] ?? I18n::lang();
            $transEdition = $lang === 'fr' ? 'fr.hamidullah' : 'en.sahih';
            $url = "https://api.alquran.cloud/v1/surah/{$id}/editions/quran-uthmani,ar.muyassar,{$transEdition}";
            $remote = fetchCachedRemote("surah_full_{$id}_{$transEdition}", $url, 86400 * 30);
            if ($remote && isset($remote['data'][0])) {
                jsonOut([
                    'ok' => true,
                    'source' => 'AlQuran Cloud / Tanzil Uthmani + Tafsir Al-Muyassar',
                    'uthmani' => $remote['data'][0],
                    'tafsir' => $remote['data'][1] ?? null,
                    'translation' => $remote['data'][2] ?? null,
                ]);
            }
            jsonOut([
                'ok' => false,
                'source' => 'remote_unavailable',
                'surah_id' => $id,
            ]);

        case 'prayer/times':
            $lat = (float)($_GET['lat'] ?? 21.4225);
            $lng = (float)($_GET['lng'] ?? 39.8262);
            $calcMethod = (int)($_GET['method'] ?? 4); // 4 = Umm Al-Qura, 3 = MWL, 12 = UOIF
            $date = date('d-m-Y');
            $url = "https://api.aladhan.com/v1/timings/{$date}?latitude={$lat}&longitude={$lng}&method={$calcMethod}";
            $remote = fetchCachedRemote("prayer_{$date}_" . round($lat, 2) . "_" . round($lng, 2) . "_{$calcMethod}", $url, 3600 * 6);
            if ($remote && isset($remote['data'])) {
                jsonOut(['ok' => true, 'source' => 'AlAdhan API', 'data' => $remote['data']]);
            }
            jsonOut(['ok' => false, 'error' => 'remote_unavailable']);

        case 'geo/search':
            $q = trim($_GET['q'] ?? '');
            if (mb_strlen($q) < 2) {
                jsonOut(['ok' => true, 'data' => []]);
            }
            $url = 'https://nominatim.openstreetmap.org/search?format=json&limit=8&accept-language=' . urlencode(I18n::lang()) . '&q=' . urlencode($q);
            $remote = fetchCachedRemote('geo_s_' . md5($q . I18n::lang()), $url, 86400 * 7);
            jsonOut(['ok' => true, 'data' => is_array($remote) ? $remote : []]);

        case 'geo/reverse':
            $lat = (float)($_GET['lat'] ?? 21.4225);
            $lng = (float)($_GET['lng'] ?? 39.8262);
            $url = "https://nominatim.openstreetmap.org/reverse?format=json&accept-language=" . urlencode(I18n::lang()) . "&lat={$lat}&lon={$lng}";
            $remote = fetchCachedRemote('geo_r_' . round($lat, 2) . '_' . round($lng, 2) . '_' . I18n::lang(), $url, 86400 * 7);
            jsonOut(['ok' => true, 'data' => $remote ?: null]);

        default:
            jsonOut(['ok' => false, 'error' => 'not_found'], 404);
    }
}

// POST endpoints (JSON body)
$input = json_decode(file_get_contents('php://input') ?: '{}', true) ?: $_POST;

if ($method === 'POST') {
    switch ($route) {
        case 'auth/login':
            $res = Auth::login($input['email'] ?? '', $input['password'] ?? '');
            jsonOut($res, $res['ok'] ? 200 : 401);

        case 'auth/register':
            $res = Auth::register($input['name'] ?? '', $input['email'] ?? '', $input['password'] ?? '');
            jsonOut($res, $res['ok'] ? 201 : 400);

        case 'auth/logout':
            Auth::logout();
            jsonOut(['ok' => true]);

        case 'admin/init-db':
            if (!Auth::isAdmin()) {
                jsonOut(['ok' => false, 'error' => 'forbidden'], 403);
            }
            $res = Database::initializeFromSql();
            jsonOut($res, $res['ok'] ? 200 : 500);

        case 'admin/save-settings':
            if (!Auth::isAdmin()) {
                jsonOut(['ok' => false, 'error' => 'forbidden'], 403);
            }
            $user = Auth::user();
            $updated = \Noor\AdminSettings::save($input, $user['email'] ?? 'admin');
            jsonOut(['ok' => true, 'data' => $updated]);

        case 'admin/clear-cache':
            if (!Auth::isAdmin()) {
                jsonOut(['ok' => false, 'error' => 'forbidden'], 403);
            }
            $files = glob(__DIR__ . '/../storage/cache/*.json') ?: [];
            foreach ($files as $f) {
                @unlink($f);
            }
            jsonOut(['ok' => true, 'cleared' => count($files)]);

        case 'admin/import':
            if (!Auth::isAdmin()) {
                jsonOut(['ok' => false, 'error' => 'forbidden'], 403);
            }
            $type = $_POST['type'] ?? ($input['type'] ?? 'azkar');
            $sourceName = trim((string)($_POST['source_name'] ?? ($input['source_name'] ?? 'Open GitHub Repo')));
            $license = trim((string)($_POST['license'] ?? ($input['license'] ?? 'UNKNOWN')));
            $raw = '';
            if (!empty($_FILES['dataset_file']['tmp_name'])) {
                $raw = file_get_contents($_FILES['dataset_file']['tmp_name']) ?: '';
            } else {
                $raw = (string)($input['raw_json'] ?? '');
            }
            $res = \Noor\ContentImporter::importJsonPayload($type, $raw, $sourceName, $license);
            jsonOut($res, $res['ok'] ? 200 : 400);

        case 'adhan/upload':
            if (empty($_FILES['adhan_file']) || $_FILES['adhan_file']['error'] !== UPLOAD_ERR_OK) {
                jsonOut(['ok' => false, 'error' => 'no_file'], 400);
            }
            $file = $_FILES['adhan_file'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['mp3', 'wav', 'ogg', 'm4a'], true)) {
                jsonOut(['ok' => false, 'error' => 'invalid_file_type'], 400);
            }
            if ($file['size'] > 15 * 1024 * 1024) {
                jsonOut(['ok' => false, 'error' => 'file_too_large'], 400);
            }
            $adhanDir = __DIR__ . '/../storage/adhan';
            if (!is_dir($adhanDir)) {
                @mkdir($adhanDir, 0775, true);
            }
            $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($file['name'], PATHINFO_FILENAME)) . '.' . $ext;
            $dest = $adhanDir . '/' . $safeName;
            if (!move_uploaded_file($file['tmp_name'], $dest)) {
                jsonOut(['ok' => false, 'error' => 'save_failed'], 500);
            }
            jsonOut(['ok' => true, 'name' => $safeName, 'url' => './storage/adhan/' . rawurlencode($safeName)]);

        case 'user/bookmark':
            $user = Auth::user();
            if (!$user) {
                jsonOut(['ok' => false, 'error' => 'unauthorized'], 401);
            }
            $pdo = Database::connection();
            if ($pdo) {
                $stmt = $pdo->prepare('
                    INSERT INTO quran_bookmarks (user_id, surah_id, ayah_number, note)
                    VALUES (?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE note = VALUES(note)
                ');
                $stmt->execute([$user['id'], (int)($input['surah_id'] ?? 1), (int)($input['ayah_number'] ?? 1), $input['note'] ?? null]);
            }
            jsonOut(['ok' => true]);

        default:
            jsonOut(['ok' => false, 'error' => 'not_found'], 404);
    }
}
