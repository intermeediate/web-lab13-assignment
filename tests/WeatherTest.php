<?php
namespace Tests;

use App\Weather;
use PHPUnit\Framework\TestCase;

class WeatherTest extends TestCase
{
    public function test_describe_knows_clear_sky_and_rain(): void
    {
        $this->assertSame('Clear sky', Weather::describe(0));
        $this->assertSame('Rain', Weather::describe(63));
    }

    public function test_describe_returns_unknown_for_a_code_it_does_not_know(): void
    {
        $this->assertSame('Unknown', Weather::describe(42));
    }

    public function test_summarize_keeps_only_what_the_page_needs(): void
    {
        $raw = ['current' => ['time' => '2026-12-17T10:00', 'temperature_2m' => 3.6,
                              'weather_code' => 71, 'wind_speed_10m' => 11.2]];

        $this->assertSame([
            'city' => 'Sarajevo', 'temperature' => 4.0, 'wind' => 11.0,
            'description' => 'Snow', 'time' => '2026-12-17T10:00',
        ], Weather::summarize('Sarajevo', $raw));
    }

    public function test_summarize_rejects_an_answer_without_current_weather(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Weather::summarize('Sarajevo', ['error' => true]);
    }
    public function test_describe_handles_snow(): void
    {
        $this->assertSame('Snow', Weather::describe(71));
    }

    public function test_summarize_handles_zero_wind(): void
    {
        $raw = [
            'current' => [
                'time' => '2026-12-17T10:00',
                'temperature_2m' => 5.0,
                'weather_code' => 0,
                'wind_speed_10m' => 0
            ]
        ];

        $this->assertSame([
            'city' => 'Sarajevo',
            'temperature' => 5.0,
            'wind' => 0.0,
            'description' => 'Clear sky',
            'time' => '2026-12-17T10:00',
        ], Weather::summarize('Sarajevo', $raw));
    }
}
