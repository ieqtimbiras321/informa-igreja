<?php

declare(strict_types=1);

namespace App\Services;

class WeatherService
{
    private string $apiKey;
    private string $city;
    private string $units = 'metric';
    private string $lang = 'pt_br';

    public function __construct(?string $apiKey = null, ?string $city = null)
    {
        $db = \App\Core\Database::getInstance();

        $configApi = $db->fetch(
            'SELECT valor FROM configuracoes WHERE chave = ?',
            ['api_clima_chave']
        );
        $configCity = $db->fetch(
            'SELECT valor FROM configuracoes WHERE chave = ?',
            ['cidade_clima']
        );

        $this->apiKey = $apiKey ?? ($configApi['valor'] ?? '');
        $this->city = $city ?? ($configCity['valor'] ?? 'São Paulo');
    }

    /**
     * Retorna dados do clima atual
     */
    public function getCurrentWeather(): ?array
    {
        if (empty($this->apiKey)) {
            return $this->getDefaultWeather();
        }

        $url = sprintf(
            'https://api.openweathermap.org/data/2.5/weather?q=%s&units=%s&lang=%s&appid=%s',
            urlencode($this->city),
            $this->units,
            $this->lang,
            $this->apiKey
        );

        $response = $this->fetchUrl($url);

        if (!$response || !isset($response['main'])) {
            return $this->getDefaultWeather();
        }

        return [
            'temperatura' => round($response['main']['temp']),
            'sensacao' => round($response['main']['feels_like']),
            'minima' => round($response['main']['temp_min']),
            'maxima' => round($response['main']['temp_max']),
            'umidade' => $response['main']['humidity'],
            'descricao' => $response['weather'][0]['description'] ?? '',
            'icone' => $this->getWeatherIcon($response['weather'][0]['id'] ?? 800),
            'icone_fatd' => $response['weather'][0]['icon'] ?? '01d',
            'cidade' => $response['name'] ?? $this->city,
            'pais' => $response['sys']['country'] ?? '',
            'vento' => $response['wind']['speed'] ?? 0,
            'nuvens' => $response['clouds']['all'] ?? 0,
            'chuva' => isset($response['rain']) ? ($response['rain']['1h'] ?? 0) : 0,
        ];
    }

    /**
     * Retorna previsão para os próximos dias
     */
    public function getForecast(int $days = 5): array
    {
        if (empty($this->apiKey)) {
            return [];
        }

        $url = sprintf(
            'https://api.openweathermap.org/data/2.5/forecast?q=%s&units=%s&lang=%s&cnt=%s&appid=%s',
            urlencode($this->city),
            $this->units,
            $this->lang,
            $days * 8, // 8 previsões por dia (a cada 3h)
            $this->apiKey
        );

        $response = $this->fetchUrl($url);

        if (!$response || !isset($response['list'])) {
            return [];
        }

        $forecast = [];
        foreach ($response['list'] as $item) {
            $forecast[] = [
                'data' => date('d/m', $item['dt']),
                'hora' => date('H:i', $item['dt']),
                'temperatura' => round($item['main']['temp']),
                'descricao' => $item['weather'][0]['description'] ?? '',
                'icone' => $this->getWeatherIcon($item['weather'][0]['id'] ?? 800),
                'probabilidade_chuva' => round(($item['pop'] ?? 0) * 100),
            ];
        }

        return $forecast;
    }

    /**
     * Retorna ícone FontAwesome baseado no código do clima
     */
    private function getWeatherIcon(int $weatherId): string
    {
        if ($weatherId >= 200 && $weatherId < 300) {
            return 'fa-bolt'; // Trovoada
        } elseif ($weatherId >= 300 && $weatherId < 400) {
            return 'fa-cloud-rain'; // Chuva leve
        } elseif ($weatherId >= 500 && $weatherId < 600) {
            return 'fa-cloud-showers-heavy'; // Chuva
        } elseif ($weatherId >= 600 && $weatherId < 700) {
            return 'fa-snowflake'; // Neve
        } elseif ($weatherId >= 700 && $weatherId < 800) {
            return 'fa-smog'; // Névoa
        } elseif ($weatherId === 800) {
            return 'fa-sun'; // Céu limpo
        } elseif ($weatherId === 801) {
            return 'fa-cloud-sun'; // Poucas nuvens
        } elseif ($weatherId >= 801 && $weatherId <= 804) {
            return 'fa-cloud'; // Nublado
        }

        return 'fa-cloud'; // Padrão
    }

    /**
     * Retorna dados padrão quando API não está disponível
     */
    private function getDefaultWeather(): array
    {
        $hour = (int) date('G');
        $isDay = $hour >= 6 && $hour < 18;

        return [
            'temperatura' => 25,
            'sensacao' => 25,
            'minima' => 20,
            'maxima' => 30,
            'umidade' => 60,
            'descricao' => 'Parcialmente nublado',
            'icone' => $isDay ? 'fa-cloud-sun' : 'fa-cloud-moon',
            'icone_fatd' => $isDay ? '02d' : '02n',
            'cidade' => $this->city,
            'pais' => 'BR',
            'vento' => 5,
            'nuvens' => 40,
            'chuva' => 0,
        ];
    }

    /**
     * Faz requisição HTTP e retorna JSON decodificado
     */
    private function fetchUrl(string $url): ?array
    {
        $context = stream_context_create([
            'http' => [
                'timeout' => 5,
                'ignore_errors' => true,
            ],
        ]);

        $response = @file_get_contents($url, false, $context);

        if ($response === false) {
            return null;
        }

        $data = json_decode($response, true);

        return is_array($data) ? $data : null;
    }

    /**
     * Retorna a cidade configurada
     */
    public function getCity(): string
    {
        return $this->city;
    }

    /**
     * Retorna se a API está configurada
     */
    public function isConfigured(): bool
    {
        return !empty($this->apiKey);
    }
}
