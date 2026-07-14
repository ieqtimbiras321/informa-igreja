<?php

declare(strict_types=1);

namespace App\Helpers;

class I18n
{
    private static array $translations = [];
    private static string $currentLang = 'pt_BR';

    /**
     * Carrega traduções de um arquivo
     */
    public static function load(string $lang = 'pt_BR'): void
    {
        $filePath = ROOT_PATH . "/app/Lang/{$lang}.php";

        if (file_exists($filePath)) {
            self::$translations = require $filePath;
            self::$currentLang = $lang;
        }
    }

    /**
     * Retorna tradução de uma chave
     */
    public static function trans(string $key, array $replace = []): string
    {
        $keys = explode('.', $key);
        $value = self::$translations;

        foreach ($keys as $k) {
            if (!isset($value[$k])) {
                return $key;
            }
            $value = $value[$k];
        }

        if (!is_string($value)) {
            return $key;
        }

        // Substituir variáveis {0}, {1}, etc.
        foreach ($replace as $i => $replacement) {
            $value = str_replace("{{$i}}", $replacement, $value);
        }

        return $value;
    }

    /**
     * Abreviação para trans()
     */
    public static function t(string $key, array $replace = []): string
    {
        return self::trans($key, $replace);
    }

    /**
     * Retorna idioma atual
     */
    public static function getLang(): string
    {
        return self::$currentLang;
    }

    /**
     * Retorna lista de idiomas disponíveis
     */
    public static function getAvailableLanguages(): array
    {
        return [
            'pt_BR' => 'Português (Brasil)',
            'en_US' => 'English (US)',
            'es_ES' => 'Español',
        ];
    }
}
