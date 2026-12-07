<?php
declare(strict_types=1);

namespace Noor;

class ContentImporter
{
    public const PRESETS = [
        'open-azkar' => [
            'name' => 'ModatherAli/open-azkar',
            'category' => 'azkar',
            'license' => 'CC0-1.0',
            'url' => 'https://github.com/ModatherAli/open-azkar',
            'raw_sample' => 'https://raw.githubusercontent.com/ModatherAli/open-azkar/main/azkar.json',
        ],
        'azkar-db' => [
            'name' => 'osamayy/azkar-db',
            'category' => 'azkar',
            'license' => 'PUBLIC-DOMAIN',
            'url' => 'https://github.com/osamayy/azkar-db',
            'raw_sample' => 'https://raw.githubusercontent.com/osamayy/azkar-db/master/azkar.json',
        ],
        'islamic-library-data' => [
            'name' => 'mohammed-2-5/islamic-library-data',
            'category' => 'azkar',
            'license' => 'MIT',
            'url' => 'https://github.com/mohammed-2-5/islamic-library-data',
            'raw_sample' => '',
        ],
        'quran-json' => [
            'name' => 'risan/quran-json',
            'category' => 'quran',
            'license' => 'CC-BY-4.0',
            'url' => 'https://github.com/risan/quran-json',
            'raw_sample' => '',
        ],
        'tafsir-api' => [
            'name' => 'spa5k/tafsir_api',
            'category' => 'tafsir',
            'license' => 'MIT',
            'url' => 'https://github.com/spa5k/tafsir_api',
            'raw_sample' => '',
        ],
        'open-hadith-data' => [
            'name' => 'samt-qa/open-hadith-data',
            'category' => 'hadith',
            'license' => 'MIT',
            'url' => 'https://github.com/samt-qa/open-hadith-data',
            'raw_sample' => '',
        ],
        'openiti' => [
            'name' => 'OpenITI Corpus',
            'category' => 'books',
            'license' => 'CC-BY-NC-SA-4.0',
            'url' => 'https://openiti.org/',
            'raw_sample' => '',
        ],
        'kizana' => [
            'name' => 'elkizana/kizana (Archive.org)',
            'category' => 'books',
            'license' => 'PUBLIC-DOMAIN',
            'url' => 'https://github.com/elkizana/kizana',
            'raw_sample' => '',
        ],
    ];

    public static function allowedLicenses(): array
    {
        return ['CC0-1.0', 'MIT', 'CC-BY-4.0', 'CC-BY-NC-SA-4.0', 'PUBLIC-DOMAIN', 'TANZIL-TERMS', 'QURAN-FOUNDATION'];
    }

    public static function validateLicense(string $license): array
    {
        $clean = strtoupper(trim($license));
        if (!in_array($clean, self::allowedLicenses(), true)) {
            return [
                'valid' => false,
                'status' => 'under_review',
                'reason' => 'Unknown or unverified license; auto-publication blocked.',
            ];
        }
        return [
            'valid' => true,
            'status' => 'published',
            'commercial_allowed' => $clean !== 'CC-BY-NC-SA-4.0',
        ];
    }

    public static function importJsonPayload(string $type, string $rawJson, string $sourceName, string $license): array
    {
        $licenseCheck = self::validateLicense($license);
        $decoded = json_decode($rawJson, true);
        if (!is_array($decoded)) {
            return ['ok' => false, 'error' => 'invalid_json'];
        }

        // Flatten if wrapped in { data: [...] } or { rows: [...] }
        $rows = $decoded['data'] ?? $decoded['rows'] ?? $decoded;
        if (!is_array($rows) || empty($rows)) {
            return ['ok' => false, 'error' => 'empty_dataset'];
        }

        $storageDir = __DIR__ . '/../storage';
        if (!is_dir($storageDir)) {
            @mkdir($storageDir, 0775, true);
        }
        $targetFile = $storageDir . '/imported_' . preg_replace('/[^a-z]/', '', $type) . '.json';
        $existing = file_exists($targetFile) ? (json_decode(file_get_contents($targetFile) ?: '[]', true) ?: []) : [];

        $hashes = [];
        foreach ($existing as $ex) {
            $hashes[md5(($ex['text_ar'] ?? $ex['title_ar'] ?? ''))] = true;
        }

        $imported = 0;
        $duplicates = 0;
        $nextId = 1000 + count($existing) + 1;

        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            if ($type === 'azkar') {
                $text = trim((string)($row['zekr'] ?? $row['text_ar'] ?? $row['content'] ?? ''));
                if ($text === '') {
                    continue;
                }
                $h = md5($text);
                if (isset($hashes[$h])) {
                    $duplicates++;
                    continue;
                }
                $hashes[$h] = true;
                $existing[] = [
                    'id' => $nextId++,
                    'category_slug' => (string)($row['category_slug'] ?? 'morning'),
                    'text_ar' => $text,
                    'translation_fr' => (string)($row['translation_fr'] ?? ''),
                    'translation_en' => (string)($row['translation_en'] ?? ''),
                    'reference_ar' => (string)($row['reference'] ?? $row['reference_ar'] ?? $sourceName),
                    'reference_fr' => (string)($row['reference_fr'] ?? $sourceName),
                    'reference_en' => (string)($row['reference_en'] ?? $sourceName),
                    'hadith_grade' => (string)($row['grade'] ?? 'Verified'),
                    'repeat_count' => max(1, (int)($row['count'] ?? $row['repeat_count'] ?? 1)),
                    'license_code' => strtoupper($license),
                    'status' => $licenseCheck['status'],
                ];
                $imported++;
            } elseif ($type === 'books') {
                $title = trim((string)($row['title_ar'] ?? $row['title'] ?? ''));
                if ($title === '') {
                    continue;
                }
                $h = md5($title);
                if (isset($hashes[$h])) {
                    $duplicates++;
                    continue;
                }
                $hashes[$h] = true;
                $existing[] = [
                    'id' => $nextId++,
                    'category_slug' => (string)($row['category_slug'] ?? 'history'),
                    'cat_ar' => (string)($row['cat_ar'] ?? 'المكتبة المفتوحة'),
                    'cat_fr' => (string)($row['cat_fr'] ?? 'Bibliothèque'),
                    'cat_en' => (string)($row['cat_en'] ?? 'Library'),
                    'title_ar' => $title,
                    'title_fr' => (string)($row['title_fr'] ?? $title),
                    'title_en' => (string)($row['title_en'] ?? $title),
                    'author_ar' => (string)($row['author_ar'] ?? $row['author'] ?? 'غير محدد'),
                    'author_fr' => (string)($row['author_fr'] ?? $row['author'] ?? ''),
                    'author_en' => (string)($row['author_en'] ?? $row['author'] ?? ''),
                    'description_ar' => (string)($row['description_ar'] ?? $row['description'] ?? ''),
                    'description_fr' => (string)($row['description_fr'] ?? ''),
                    'description_en' => (string)($row['description_en'] ?? ''),
                    'pages_ar' => is_array($row['pages_ar'] ?? null) ? $row['pages_ar'] : [(string)($row['sample_text_ar'] ?? $title)],
                    'source_url' => (string)($row['source_url'] ?? ''),
                    'source_name' => $sourceName,
                    'license_code' => strtoupper($license),
                    'status' => $licenseCheck['status'],
                ];
                $imported++;
            }
        }

        file_put_contents($targetFile, json_encode($existing, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        return [
            'ok' => true,
            'imported' => $imported,
            'duplicates' => $duplicates,
            'status' => $licenseCheck['status'],
            'license_valid' => $licenseCheck['valid'],
        ];
    }
}
