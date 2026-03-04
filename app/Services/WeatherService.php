<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    public function getWeatherData()
    {
        return Cache::remember('dashboard_weather', 3600, function () {
            try {
                // Default to Delhi, India
                $lat = 28.61;
                $lon = 77.20;
                $location = 'Delhi, IND';

                $response = Http::get("https://api.open-meteo.com/v1/forecast", [
                    'latitude' => $lat,
                    'longitude' => $lon,
                    'current_weather' => true,
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    return [
                        'temp' => round($data['current_weather']['temperature']) . '°',
                        'location' => $location,
                        'icon' => $this->getWeatherIcon($data['current_weather']['weathercode']),
                    ];
                }
            } catch (\Exception $e) {
                Log::error('Weather API failed: ' . $e->getMessage());
            }

            // Fallback
            return [
                'temp' => '28°',
                'location' => 'Delhi, IND',
                'icon' => 'cloud-sun',
            ];
        });
    }

    private function getWeatherIcon($code)
    {
        // Simple mapping of Open-Meteo codes to Lucide icons
        if ($code == 0) return 'sun';
        if ($code <= 3) return 'cloud-sun';
        if ($code <= 48) return 'cloud';
        if ($code <= 67) return 'cloud-rain';
        if ($code <= 77) return 'cloud-snow';
        if ($code <= 82) return 'cloud-lightning';
        return 'cloud-sun';
    }
}
