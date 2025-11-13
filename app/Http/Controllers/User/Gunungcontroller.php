<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Gunung;
use Illuminate\Support\Facades\Http;

class GunungController extends Controller
{
    /**
     * Tampilkan daftar semua gunung
     */
    public function index()
    {
        $gunungs = Gunung::all();
        return view('user.gunung.index', compact('gunungs'));
    }

    /**
     * Tampilkan detail gunung beserta cuaca real-time
     */
    public function show(Gunung $gunung)
    {
        $cuaca = '-';

        if ($gunung->latitude && $gunung->longitude) {
            $apiKey = env('OPENWEATHER_API_KEY');

            try {
                $res = Http::get("https://api.openweathermap.org/data/2.5/weather", [
                    'lat' => $gunung->latitude,
                    'lon' => $gunung->longitude,
                    'appid' => $apiKey,
                    'units' => 'metric',
                    'lang' => 'id', 
                ]);

                if ($res->ok()) {
                    $data = $res->json();
                    $cuaca = $data['weather'][0]['description'] ?? '-';
                    $suhu = $data['main']['temp'] ?? '-';
                } else {
                    $cuaca = '-';
                    $suhu = '-';
                }
            } catch (\Exception $e) {
                // Jika API gagal, tampilkan "-"
                $cuaca = '-';
                $suhu = '-';
            }
        } else {
            $suhu = '-';
        }

        return view('user.gunung.show', compact('gunung', 'cuaca', 'suhu'));
    }
}
