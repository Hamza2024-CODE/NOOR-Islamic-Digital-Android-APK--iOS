<?php
declare(strict_types=1);

namespace Noor;

class Auth
{
    public static function initSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            $localSessDir = __DIR__ . '/../storage/sessions';
            if (!is_dir($localSessDir)) {
                @mkdir($localSessDir, 0775, true);
            }
            if (is_dir($localSessDir) && is_writable($localSessDir)) {
                session_save_path($localSessDir);
            }
            session_set_cookie_params([
                'lifetime' => 86400 * 7,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    public static function csrfToken(): string
    {
        self::initSession();
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf(?string $token): bool
    {
        self::initSession();
        return is_string($token) && hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function user(): ?array
    {
        self::initSession();
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isAdmin(): bool
    {
        $user = self::user();
        if (!$user) {
            return false;
        }
        return in_array($user['role_slug'] ?? '', ['super_admin', 'content_admin', 'religious_reviewer', 'audio_admin'], true);
    }

    public static function login(string $email, string $password): array
    {
        self::initSession();
        $pdo = Database::connection();

        if ($pdo) {
            $stmt = $pdo->prepare('
                SELECT u.*, r.slug AS role_slug, r.name_ar AS role_name_ar, r.name_fr AS role_name_fr, r.name_en AS role_name_en
                FROM users u
                JOIN roles r ON r.id = u.role_id
                WHERE u.email = ? LIMIT 1
            ');
            $stmt->execute([trim(strtolower($email))]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                unset($user['password_hash']);
                $_SESSION['user'] = $user;
                return ['ok' => true, 'user' => $user];
            }
            return ['ok' => false, 'error' => 'invalid_credentials'];
        }

        // Demo fallback when MySQL is offline
        $demoUsers = [
            'admin@noor.local' => [
                'id' => 1,
                'name' => 'مشرف منصة نور',
                'email' => 'admin@noor.local',
                'role_slug' => 'super_admin',
                'preferred_lang' => 'ar',
                'theme' => 'light',
                'daily_quran_goal_pages' => 4,
            ],
            'user@noor.local' => [
                'id' => 2,
                'name' => 'عبد الله',
                'email' => 'user@noor.local',
                'role_slug' => 'user',
                'preferred_lang' => 'ar',
                'theme' => 'light',
                'daily_quran_goal_pages' => 2,
            ],
        ];
        $key = trim(strtolower($email));
        if (isset($demoUsers[$key]) && $password === 'Noor2026!') {
            $_SESSION['user'] = $demoUsers[$key];
            return ['ok' => true, 'user' => $demoUsers[$key]];
        }
        return ['ok' => false, 'error' => 'invalid_credentials'];
    }

    public static function register(string $name, string $email, string $password): array
    {
        self::initSession();
        $pdo = Database::connection();
        if (!$pdo) {
            return ['ok' => false, 'error' => 'db_offline'];
        }

        $email = trim(strtolower($email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            return ['ok' => false, 'error' => 'validation_failed'];
        }

        $exists = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $exists->execute([$email]);
        if ($exists->fetch()) {
            return ['ok' => false, 'error' => 'email_taken'];
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare('INSERT INTO users (role_id, name, email, password_hash) VALUES (6, ?, ?, ?)');
        $stmt->execute([trim($name), $email, $hash]);
        $userId = (int)$pdo->lastInsertId();

        $pdo->prepare('INSERT INTO user_preferences (user_id) VALUES (?)')->execute([$userId]);

        return self::login($email, $password);
    }

    public static function logout(): void
    {
        self::initSession();
        unset($_SESSION['user']);
    }
}
