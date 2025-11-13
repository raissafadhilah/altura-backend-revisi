<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use App\Models\Gunung;

class WeatherController extends Controller
{
    // Halaman admin utama (bisa menampilkan ringkasan cuaca umum)
    public function show()
    {
        $lat = -6.7789;
        $lon = 106.9854;
        $apiKey = env('OPENWEATHER_API_KEY');
        $cacheKey = 'weather_gunung_gede';

        $weather = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($lat, $lon, $apiKey) {
            $response = Http::get("https://api.openweathermap.org/data/2.5/weather", [
                'lat' => $lat,
                'lon' => $lon,
                'appid' => $apiKey,
                'units' => 'metric',
                'lang' => 'id'
            ]);

            return $response->json();
        });

        return view('admin.index', compact('weather'));
    }

    // 🔥 Fungsi untuk ambil cuaca berdasarkan koordinat tiap gunung
    public function getWeather(Gunung $gunung)
    {
        if (!$gunung->latitude || !$gunung->longitude) {
            return response()->json(['error' => 'Koordinat tidak tersedia'], 400);
        }

        $lat = $gunung->latitude;
        $lon = $gunung->longitude;
        $apiKey = env('OPENWEATHER_API_KEY');
        $cacheKey = "weather_gunung_{$gunung->id}";

        $weather = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($lat, $lon, $apiKey) {
            $response = Http::get("https://api.openweathermap.org/data/2.5/weather", [
                'lat' => $lat,
                'lon' => $lon,
                'appid' => $apiKey,
                'units' => 'metric',
                'lang' => 'id'
            ]);

            if (!$response->successful()) {
                return ['error' => 'Gagal mengambil data cuaca'];
            }

            $json = $response->json();

            return [
                'temp' => $json['main']['temp'] ?? null,
                'humidity' => $json['main']['humidity'] ?? null,
                'wind' => $json['wind']['speed'] ?? null,
                'description' => $json['weather'][0]['description'] ?? null,
                'icon' => $json['weather'][0]['icon'] ?? null,
            ];
        });

        return response()->json($weather, 200);
    }
}
