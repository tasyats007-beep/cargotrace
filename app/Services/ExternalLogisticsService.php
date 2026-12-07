<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ExternalLogisticsService
{
    /**
     * Fetch current weather conditions from Open-Meteo API for a coordinate pair.
     * Note: Weather data is informational only and not used as automated delay prediction.
     */
    public function getWeather(float $latitude, float $longitude): array
    {
        $baseUrl = rtrim((string) env('OPEN_METEO_BASE_URL', 'https://api.open-meteo.com/v1'), '/');

        try {
            $response = Http::timeout(4)->get("{$baseUrl}/forecast", [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'current_weather' => 'true',
            ]);

            if (!$response->successful()) {
                return [
                    'ok' => false,
                    'message' => 'Weather service returned HTTP ' . $response->status(),
                ];
            }

            $data = $response->json();
            if (empty($data['current_weather'])) {
                return [
                    'ok' => false,
                    'message' => 'No current weather data available for this location.',
                ];
            }

            $current = $data['current_weather'];
            return [
                'ok' => true,
                'temperature_c' => $current['temperature'] ?? null,
                'windspeed_kmh' => $current['windspeed'] ?? null,
                'weather_code' => $current['weathercode'] ?? null,
                'condition' => $this->describeWeatherCode((int) ($current['weathercode'] ?? 0)),
                'observed_at' => $current['time'] ?? null,
                'source' => 'Open-Meteo API',
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'message' => 'Weather service unavailable (network timeout or offline).',
            ];
        }
    }

    /**
     * Geocode a city/port name via OpenStreetMap Nominatim.
     */
    public function geocode(string $query): array
    {
        $baseUrl = rtrim((string) env('NOMINATIM_BASE_URL', 'https://nominatim.openstreetmap.org'), '/');

        try {
            $response = Http::timeout(4)
                ->withHeaders(['User-Agent' => 'CargoTrace-AcademicProject/1.0'])
                ->get("{$baseUrl}/search", [
                    'q' => $query,
                    'format' => 'json',
                    'limit' => 1,
                ]);

            if (!$response->successful()) {
                return ['ok' => false, 'message' => 'Geocoding returned HTTP ' . $response->status()];
            }

            $results = $response->json();
            if (empty($results) || empty($results[0]['lat']) || empty($results[0]['lon'])) {
                return ['ok' => false, 'message' => 'Location coordinates not found.'];
            }

            return [
                'ok' => true,
                'latitude' => (float) $results[0]['lat'],
                'longitude' => (float) $results[0]['lon'],
                'display_name' => $results[0]['display_name'] ?? $query,
            ];
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => 'Geocoding service unavailable.'];
        }
    }

    private function describeWeatherCode(int $code): string
    {
        if ($code === 0) {
            return 'Clear Sky';
        }
        if ($code <= 3) {
            return 'Partly Cloudy';
        }
        if ($code <= 48) {
            return 'Fog / Mist';
        }
        if ($code <= 67) {
            return 'Rain';
        }
        if ($code <= 77) {
            return 'Snow';
        }
        if ($code <= 82) {
            return 'Rain Showers';
        }
        return 'Thunderstorm / Severe';
    }
}
