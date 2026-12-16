<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FootballDataService;
use App\Models\Game;
use App\Models\Competition;
use App\Services\PointsService;
use Illuminate\Support\Facades\Cache;

use function PHPUnit\Framework\isEmpty;

class SyncGames extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'games:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronise les matchs depuis l\'API de football';

    /**
     * Execute the console command.
     */
    public function handle(FootballDataService $api, PointsService $points)
    {
        $countGames = 0;
        $codes = ['PL', 'CL', 'PD'];
        $status = [
            'SCHEDULED' => 'scheduled',
            'TIMED' => 'scheduled',
            'IN_PLAY' => 'live',
            'PAUSED' => 'live',
            'FINISHED' => 'finished',
            'POSTPONED' => 'postponed',
            'SUSPENDED' => 'postponed',
            'CANCELLED' => 'cancelled'
        ];

        foreach ($codes as $code) {
            $matches = $api->getMatches($code);

            if (empty($matches)) {
                $this->warn("Aucun match récupéré pour {$code}");
                continue;
            }

            $competition = Competition::updateOrCreate(
                ['api_id' => $matches[0]['competition']['id']],
                ['name' => $matches[0]['competition']['name'], 'country' => $matches[0]['area']['name']]
            );

            foreach ($matches as $match) {
                $game = Game::updateOrCreate(
                    ['api_id' => $match['id']],
                    [
                        'home_team' => $match['homeTeam']['name'],
                        'away_team' => $match['awayTeam']['name'],
                        'home_team_logo' => $match['homeTeam']['crest'],
                        'away_team_logo' => $match['awayTeam']['crest'],
                        'home_score' => $match['score']['regularTime']['home'] ?? $match['score']['fullTime']['home'],
                        'away_score' => $match['score']['regularTime']['away'] ?? $match['score']['fullTime']['away'],
                        'kickoff_at' => $match['utcDate'],
                        'status' => $status[$match['status']] ?? 'scheduled',
                        'competition_id' => $competition->id,
                    ],
                );

                if ($game->status === 'finished' && $game->wasChanged(['home_score', 'away_score', 'status'])) {
                    $points->recalculate($game);
                }

                if ($game->wasChanged(['home_score', 'away_score', 'status']) || $game->wasRecentlyCreated) {
                    $countGames++;
                }
            }


            $this->info("Matchs synchronisés pour la compétition : {$competition->name}");
        }
        Cache::put('countSync', $countGames);
    }
}
