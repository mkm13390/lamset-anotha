<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class CurrencyController extends Controller
{
    public function __invoke()
    {
        // Fallback rates: display-only conversion from 1 OMR.
        $fallback = [
            'OMR' => 1.000000,
            'AED' => 9.552100,
            'SAR' => 9.753000,
            'QAR' => 9.466900,
            'KWD' => 0.796000,
            'BHD' => 0.977900,
            'USD' => 2.600800,
        ];

        try {
            $response = Http::acceptJson()
                ->timeout(5)
                ->retry(1, 150)
                ->get('https://open.er-api.com/v6/latest/OMR');

            if ($response->successful()) {
                $json = $response->json();
                $rates = $json['rates'] ?? [];

                foreach (array_keys($fallback) as $code) {
                    if (isset($rates[$code]) && is_numeric($rates[$code])) {
                        $fallback[$code] = (float) $rates[$code];
                    }
                }

                return response()->json([
                    'base' => 'OMR',
                    'rates' => $fallback,
                    'source' => 'live',
                    'updated_at' => $json['time_last_update_utc'] ?? now()->toIso8601String(),
                ])->header('Cache-Control', 'public, max-age=21600');
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->json([
            'base' => 'OMR',
            'rates' => $fallback,
            'source' => 'fallback',
            'updated_at' => now()->toIso8601String(),
        ])->header('Cache-Control', 'public, max-age=3600');
    }
}
