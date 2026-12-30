<?php
namespace App;

/**
 * The only class that talks to the outside world. Open-Meteo needs no API key.
 * An API that needs a key: read it with getenv('API_KEY') – never write it into the code.
 */
class OpenMeteoClient
{
    private const URL = 'https://api.open-meteo.com/v1/forecast';

    public function current(float $lat, float $lon): array
    {
        $url = self::URL . '?' . http_build_query([
            'latitude'  => $lat,
            'longitude' => $lon,
            'current'   => 'temperature_2m,weather_code,wind_speed_10m',
            'timezone'  => 'Europe/Sarajevo',
        ]);
        $context = stream_context_create(['http' => ['timeout' => 8, 'ignore_errors' => true]]);
        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            throw new \RuntimeException('The weather API cannot be reached.');
        }
        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('The weather API sent no JSON.');
        }
        return $data;
    }
}
