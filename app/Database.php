<?php
declare(strict_types=1);

namespace Noor;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $pdo = null;
    private static ?string $lastError = null;
    private static bool $attempted = false;

    public static function connection(): ?PDO
    {
        if (self::$attempted) {
            return self::$pdo;
        }
        self::$attempted = true;

        $config = require __DIR__ . '/../config/config.php';
        $db = $config['db'];

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $db['host'],
            $db['port'],
            $db['name'],
            $db['charset']
        );

        try {
            self::$pdo = new PDO($dsn, $db['user'], $db['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 3,
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci',
            ]);
            self::$pdo->exec('SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci');
            self::repairUtf8IfNeeded(self::$pdo);
        } catch (PDOException $e) {
            self::$lastError = $e->getMessage();
            self::$pdo = null;
        }

        return self::$pdo;
    }

    private static function repairUtf8IfNeeded(PDO $pdo): void
    {
        $flagDir = __DIR__ . '/../storage/cache';
        $flagFile = $flagDir . '/utf8_ok_v2.flag';
        if (file_exists($flagFile)) {
            return;
        }

        try {
            $azkarCheck = $pdo->query("SELECT text_ar FROM azkar_items WHERE id = 1 LIMIT 1")->fetchColumn();
            $seerahCheck = $pdo->query("SELECT title_ar FROM seerah_sections WHERE id = 1 LIMIT 1")->fetchColumn();

            $isCorrupted = (is_string($azkarCheck) && str_contains($azkarCheck, '???'))
                || (is_string($seerahCheck) && str_contains($seerahCheck, '???'));

            if ($isCorrupted) {
                $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
                $tables = [
                    'roles', 'users', 'user_preferences', 'notification_subscriptions',
                    'content_licenses', 'content_sources', 'quran_surahs', 'quran_reciters',
                    'quran_bookmarks', 'quran_reading_progress', 'azkar_categories', 'azkar_items',
                    'azkar_progress', 'seerah_sections', 'library_categories', 'library_books',
                    'audio_tracks', 'user_favorites', 'audit_logs',
                ];
                foreach ($tables as $t) {
                    try {
                        $pdo->exec("ALTER TABLE `{$t}` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                    } catch (\Throwable $e) {
                    }
                }
                foreach (['audio_tracks', 'library_books', 'library_categories', 'seerah_sections', 'azkar_items', 'azkar_categories', 'quran_reciters', 'quran_surahs', 'content_sources', 'content_licenses'] as $seedTbl) {
                    try {
                        $pdo->exec("DELETE FROM `{$seedTbl}`");
                    } catch (\Throwable $e) {
                    }
                }
                $seedSql = file_get_contents(__DIR__ . '/../database/seed.sql') ?: '';
                $seedSql = preg_replace('/^\s*(CREATE\s+DATABASE|USE)\b[^;]*;\s*$/mi', '', $seedSql) ?? $seedSql;
                self::execSqlStatements($pdo, $seedSql);
                $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
            }

            if (!is_dir($flagDir)) {
                @mkdir($flagDir, 0775, true);
            }
            @file_put_contents($flagFile, date('c'));
        } catch (\Throwable $e) {
            // Keep connection alive even if check query fails on an unseeded DB
        }
    }

    private static function execSqlStatements(PDO $pdo, string $sql): void
    {
        $sql = preg_replace('/^\s*--.*$/m', '', $sql) ?? $sql;
        $statements = preg_split('/;\s*(?:\r?\n|$)/', $sql) ?: [];
        foreach ($statements as $stmt) {
            $stmt = trim($stmt);
            if ($stmt !== '') {
                $pdo->exec($stmt);
            }
        }
    }

    public static function isConnected(): bool
    {
        return self::connection() !== null;
    }

    public static function lastError(): ?string
    {
        return self::$lastError;
    }

    public static function initializeFromSql(): array
    {
        $config = require __DIR__ . '/../config/config.php';
        $db = $config['db'];

        try {
            $schemaSql = file_get_contents(__DIR__ . '/../database/schema.sql') ?: '';
            $seedSql = file_get_contents(__DIR__ . '/../database/seed.sql') ?: '';

            $connectedDirect = false;
            try {
                $dsnDirect = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', $db['host'], $db['port'], $db['name'], $db['charset']);
                $pdo = new PDO($dsnDirect, $db['user'], $db['pass'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci',
                ]);
                $connectedDirect = true;
            } catch (PDOException $e) {
                $dsnServer = sprintf('mysql:host=%s;port=%s;charset=%s', $db['host'], $db['port'], $db['charset']);
                $pdo = new PDO($dsnServer, $db['user'], $db['pass'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci',
                ]);
            }

            $pdo->exec('SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci');

            if ($connectedDirect) {
                $stripPattern = '/^\s*(CREATE\s+DATABASE|USE)\b[^;]*;\s*$/mi';
                $schemaSql = preg_replace($stripPattern, '', $schemaSql) ?? $schemaSql;
                $seedSql = preg_replace($stripPattern, '', $seedSql) ?? $seedSql;
            }

            self::execSqlStatements($pdo, $schemaSql);
            self::execSqlStatements($pdo, $seedSql);

            @unlink(__DIR__ . '/../storage/cache/utf8_ok_v2.flag');
            self::$attempted = false;
            self::$pdo = null;
            self::connection();

            return ['ok' => true, 'message' => 'Database initialized and seeded successfully with UTF-8 Arabic support.'];
        } catch (PDOException $e) {
            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }
}
