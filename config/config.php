<?php
declare(strict_types=1);

$httpHost = strtolower((string)($_SERVER['HTTP_HOST'] ?? 'localhost'));
$isProduction = getenv('APP_ENV') === 'production'
    || str_contains($httpHost, 'noor-h.gt.tc')
    || str_contains($httpHost, '.gt.tc')
    || str_contains($httpHost, 'infinityfree');

$localDb = [
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'port' => getenv('DB_PORT') ?: '3306',
    'name' => getenv('DB_NAME') ?: 'noor_platform',
    'user' => getenv('DB_USER') ?: 'root',
    'pass' => getenv('DB_PASS') ?: '',
    'charset' => 'utf8mb4',
];

$liveOverrides = ($isProduction && file_exists(__DIR__ . '/live.php'))
    ? (require __DIR__ . '/live.php')
    : [];

$prodDb = array_merge([
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'port' => getenv('DB_PORT') ?: '3306',
    'name' => getenv('DB_NAME') ?: 'noor_platform',
    'user' => getenv('DB_USER') ?: 'root',
    'pass' => getenv('DB_PASS') ?: '',
    'charset' => 'utf8mb4',
], is_array($liveOverrides) ? $liveOverrides : []);

return [
    'app' => [
        'name' => 'NOOR',
        'version' => '1.0.0',
        'env' => getenv('APP_ENV') ?: ($isProduction ? 'production' : 'local'),
        'debug' => $isProduction ? false : ((getenv('APP_DEBUG') ?: 'true') === 'true'),
        'default_lang' => 'ar',
        'supported_langs' => ['ar', 'fr', 'en'],
    ],
    'db' => $isProduction ? $prodDb : $localDb,
    'external_apis' => [
        'alquran_cloud' => 'https://api.alquran.cloud/v1',
        'quran_foundation' => 'https://api.quran.com/api/v4',
        'aladhan' => 'https://api.aladhan.com/v1',
    ],
];
