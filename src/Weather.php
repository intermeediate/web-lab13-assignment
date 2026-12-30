<?php
namespace App;

/**
 * Pure functions: no network, no database – easy to test.
 */
class Weather
{
    /** The cities the page offers, with their coordinates (no geocoding needed). */
    public const CITIES = [
        'sarajevo'   => ['name' => 'Sarajevo',   'lat' => 43.8563, 'lon' => 18.4131],
        'mostar'     => ['name' => 'Mostar',     'lat' => 43.3438, 'lon' => 17.8078],
        'tuzla'      => ['name' => 'Tuzla',      'lat' => 44.5384, 'lon' => 18.6671],
        'banja-luka' => ['name' => 'Banja Luka', 'lat' => 44.7722, 'lon' => 17.1910],
        'zenica'     => ['name' => 'Zenica',     'lat' => 44.2034, 'lon' => 17.9077],
    ];

    /** WMO weather code (used by Open-Meteo) -> short text. */
    public static function describe(int $code): string
    {
        return match (true) {
            $code === 0               => 'Clear sky',
            $code >= 1 && $code <= 3  => 'Partly cloudy',
            $code === 45 || $code === 48 => 'Fog',
            $code >= 51 && $code <= 57 => 'Drizzle',
            $code >= 61 && $code <= 67 => 'Rain',
            $code >= 71 && $code <= 77 => 'Snow',
            $code >= 80 && $code <= 82 => 'Rain showers',
            $code === 85 || $code === 86 => 'Snow showers',
            $code >= 95               => 'Thunderstorm',
            default                   => 'Unknown',
        };
    }

    /** The raw Open-Meteo answer -> only what the page needs. */
    public static function summarize(string $city, array $raw): array
    {
        $current = $raw['current'] ?? null;
        if (!is_array($current) || !isset($current['temperature_2m'], $current['weather_code'])) {
            throw new \InvalidArgumentException('The API answer has no current weather.');
        }
        return [
            'city'        => $city,
            'temperature' => round((float) $current['temperature_2m']),
            'wind'        => round((float) ($current['wind_speed_10m'] ?? 0)),
            'description' => self::describe((int) $current['weather_code']),
            'time'        => $current['time'] ?? null,
        ];
    }
}
