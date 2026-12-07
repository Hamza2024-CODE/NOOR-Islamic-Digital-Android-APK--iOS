<?php
declare(strict_types=1);

namespace Noor;

class AdminSettings
{
    private static function filePath(): string
    {
        $dir = __DIR__ . '/../storage';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        return $dir . '/admin_settings.json';
    }

    public static function defaults(): array
    {
        return [
            'apis' => [
                'alquran_cloud' => ['name' => 'AlQuran Cloud API', 'url' => 'https://api.alquran.cloud/v1', 'enabled' => true, 'role' => 'Quran & Tafsir'],
                'quran_foundation' => ['name' => 'Quran Foundation v4', 'url' => 'https://api.quran.com/api/v4', 'enabled' => true, 'role' => 'Translations & Recitations'],
                'aladhan' => ['name' => 'AlAdhan Prayer Times', 'url' => 'https://api.aladhan.com/v1', 'enabled' => true, 'role' => 'Prayer Times & Hijri'],
                'nominatim' => ['name' => 'OpenStreetMap Nominatim', 'url' => 'https://nominatim.openstreetmap.org', 'enabled' => true, 'role' => 'Worldwide Geocoding'],
                'sunnah' => ['name' => 'Sunnah.com API', 'url' => 'https://api.sunnah.com/v1', 'enabled' => true, 'role' => 'Hadith Collections'],
                'quranicaudio' => ['name' => 'QuranicAudio CDN', 'url' => 'https://download.quranicaudio.com/quran', 'enabled' => true, 'role' => 'Surah Audio Streams'],
            ],
            'homepage' => [
                'show_daily_verse' => true,
                'show_animated_azkar' => true,
                'show_prayer_tracker' => true,
                'show_featured_seerah' => true,
                'show_recent_books' => true,
            ],
            'system' => [
                'site_name' => 'NOOR | منصة نور الإسلامية',
                'default_lang' => 'ar',
                'default_calc_method' => '4',
                'cache_ttl_hours' => 24,
                'require_scholar_review' => true,
            ],
            'audit_logs' => [
                ['time' => date('Y-m-d H:i:s'), 'actor' => 'admin@noor.local', 'action' => 'system.initialized', 'details' => 'NOOR Admin Portal active'],
            ],
        ];
    }

    public static function get(): array
    {
        $path = self::filePath();
        $defaults = self::defaults();
        if (!file_exists($path)) {
            return $defaults;
        }
        $data = json_decode(file_get_contents($path) ?: '{}', true);
        if (!is_array($data)) {
            return $defaults;
        }
        return array_replace_recursive($defaults, $data);
    }

    public static function save(array $payload, string $actor = 'admin'): array
    {
        $current = self::get();
        if (isset($payload['apis']) && is_array($payload['apis'])) {
            foreach ($payload['apis'] as $k => $v) {
                if (isset($current['apis'][$k])) {
                    $current['apis'][$k]['enabled'] = (bool)($v['enabled'] ?? $current['apis'][$k]['enabled']);
                    if (!empty($v['url'])) {
                        $current['apis'][$k]['url'] = trim((string)$v['url']);
                    }
                }
            }
        }
        if (isset($payload['homepage']) && is_array($payload['homepage'])) {
            foreach ($current['homepage'] as $k => $val) {
                if (array_key_exists($k, $payload['homepage'])) {
                    $current['homepage'][$k] = (bool)$payload['homepage'][$k];
                }
            }
        }
        if (isset($payload['system']) && is_array($payload['system'])) {
            foreach ($payload['system'] as $k => $val) {
                if (array_key_exists($k, $current['system'])) {
                    $current['system'][$k] = $val;
                }
            }
        }

        array_unshift($current['audit_logs'], [
            'time' => date('Y-m-d H:i:s'),
            'actor' => $actor,
            'action' => 'settings.updated',
            'details' => 'Updated Admin / API configuration',
        ]);
        $current['audit_logs'] = array_slice($current['audit_logs'], 0, 50);

        file_put_contents(self::filePath(), json_encode($current, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        return $current;
    }
}
