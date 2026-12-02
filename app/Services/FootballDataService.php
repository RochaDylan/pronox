<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class FootballDataService
{
    private function client()
    {
        return Http::baseUrl(config('services.football-data.host'))
            ->withHeaders(['X-Auth-Token' => config('services.football-data.key')]);
    }

    public function getMatches(string $competition)
    {
        return $this->client()
            ->get("/competitions/{$competition}/matches")
            ->json('matches');
    }
}
