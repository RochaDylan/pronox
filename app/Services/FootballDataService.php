<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FootballDataService
{


    public function getMatches(string $competition)
    {
        try {
            $response = Http::baseUrl(config('services.football-data.host'))
                ->withHeaders(['X-Auth-Token' => config('services.football-data.key')])->timeout(10)->get("/competitions/{$competition}/matches");
        } catch (ConnectionException $e) {
            Log::warning("API injoignable pour la récupération des matchs {$competition}");
            return [];
        }

        if ($response->failed()) {
            Log::warning("Matches erreurs {$competition} : code {$response->status()}");
            return [];
        }

        return $response->json('matches') ?? [];
    }
}
