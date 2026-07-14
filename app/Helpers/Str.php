<?php

declare(strict_types=1);

namespace App\Helpers;

class Str
{
    public static function slug(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9-]/', '-', $text);
        $text = preg_replace('/-+/', '-', $text);
        return trim($text, '-');
    }

    public static function limit(string $text, int $limit = 100, string $suffix = '...'): string
    {
        if (mb_strlen($text) <= $limit) {
            return $text;
        }
        return mb_substr($text, 0, $limit) . $suffix;
    }

    public static function random(int $length = 16): string
    {
        return bin2hex(random_bytes((int) ceil($length / 2)));
    }

    public static function title(string $text): string
    {
        return ucfirst(mb_strtolower($text));
    }

    public static function camel(string $text): string
    {
        return lcfirst(self::studly($text));
    }

    public static function studly(string $text): string
    {
        return str_replace(' ', '', ucwords(preg_replace('/[^a-zA-Z0-9]/', ' ', $text)));
    }

    public static function kebab(string $text): string
    {
        return strtolower(preg_replace('/[^a-zA-Z0-9]/', '-', $text));
    }

    public static function plural(string $text): string
    {
        $irregulars = [
            'cultural' => 'culturais',
            'animal' => 'animais',
        ];

        if (isset($irregulars[$text])) {
            return $irregulars[$text];
        }

        if (str_ends_with($text, 'al')) {
            return substr($text, 0, -2) . 'ais';
        }

        if (str_ends_with($text, 'il')) {
            return substr($text, 0, -2) . 'is';
        }

        if (str_ends_with($text, 'el')) {
            return substr($text, 0, -2) . 'eis';
        }

        if (str_ends_with($text, 'ol')) {
            return substr($text, 0, -2) . 'óis';
        }

        if (str_ends_with($text, 'ul')) {
            return substr($text, 0, -2) . 'uis';
        }

        if (str_ends_with($text, 'r') || str_ends_with($text, 'z')) {
            return $text . 'es';
        }

        if (str_ends_with($text, 'm')) {
            return substr($text, 0, -1) . 'ns';
        }

        return $text . 's';
    }

    public static function singular(string $text): string
    {
        if (str_ends_with($text, 'is')) {
            return substr($text, 0, -2) . 'il';
        }

        if (str_ends_with($text, 'es') && strlen($text) > 3) {
            return substr($text, 0, -2);
        }

        if (str_ends_with($text, 's') && !str_ends_with($text, 'ss')) {
            return substr($text, 0, -1);
        }

        return $text;
    }

    public static function uuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
