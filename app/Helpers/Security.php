<?php

declare(strict_types=1);

namespace App\Helpers;

class Security
{
    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function csrfField(): string
    {
        return '<input type="hidden" name="_token" value="' . self::csrfToken() . '">';
    }

    public static function verifyCsrf(?string $token): bool
    {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token ?? '');
    }

    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public static function sanitize(string $input): string
    {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    public static function sanitizeArray(array $input): array
    {
        $sanitized = [];
        foreach ($input as $key => $value) {
            $sanitized[$key] = is_string($value) ? self::sanitize($value) : $value;
        }
        return $sanitized;
    }

    public static function generateToken(int $length = 32): string
    {
        return bin2hex(random_bytes($length));
    }

    public static function rateLimit(string $key, int $maxAttempts = 5, int $decayMinutes = 15): bool
    {
        $file = ROOT_PATH . '/storage/rate_limit_' . md5($key) . '.json';
        $attempts = [];

        if (file_exists($file)) {
            $attempts = json_decode(file_get_contents($file), true) ?? [];
        }

        $now = time();
        $attempts = array_filter($attempts, fn($time) => $now - $time < $decayMinutes * 60);

        if (count($attempts) >= $maxAttempts) {
            return false;
        }

        $attempts[] = $now;
        file_put_contents($file, json_encode($attempts));

        return true;
    }
}
