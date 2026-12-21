<?php

use App\Models\Game;
use App\Models\Prediction;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

use function Pest\Laravel\{artisan, assertDatabaseCount, assertDatabaseHas};

function fakeFootballApi(string $status = 'TIMED', ?int $home = null, ?int $away = null): void
{
    Http::fake([
        '*/competitions/*/matches' => Http::response([
            'matches' => [
                [
                    'id' => 100,
                    'competition' => ['id' => 2021, 'name' => 'Premier League'],
                    'area' => ['name' => 'England'],
                    'homeTeam' => ['name' => 'Arsenal FC', 'crest' => 'arsenal.png'],
                    'awayTeam' => ['name' => 'Chelsea FC', 'crest' => 'chelsea.png'],
                    'score' => ['fullTime' => ['home' => $home, 'away' => $away]],
                    'utcDate' => '2026-12-20T15:00:00Z',
                    'status' => $status,
                ],
            ],
        ]),
    ]);
}

describe('Synchronisation des matchs', function () {
    it('crée le match et la compétition', function () {
        fakeFootballApi();

        artisan('games:sync');

        assertDatabaseHas('competitions', ['api_id' => 2021, 'name' => 'Premier League']);
        assertDatabaseHas('games', ['api_id' => 100, 'home_team' => 'Arsenal FC', 'away_team' => 'Chelsea FC']);
    });

    it('ne crée pas de doublon si on synchronise deux fois', function () {
        fakeFootballApi();

        artisan('games:sync');
        artisan('games:sync');

        assertDatabaseCount('games', 1);
    });

    it('compte seulement les matchs créés ou modifiés', function () {
        fakeFootballApi();

        artisan('games:sync');
        expect(Cache::get('countSync'))->toBe(1);

        artisan('games:sync');
        expect(Cache::get('countSync'))->toBe(0);
    });

    it('traduit le statut de l\'API', function (string $apiStatus, string $expected) {
        fakeFootballApi($apiStatus);

        artisan('games:sync');

        assertDatabaseHas('games', ['api_id' => 100, 'status' => $expected]);
    })->with([
        ['TIMED', 'scheduled'],
        ['IN_PLAY', 'live'],
        ['FINISHED', 'finished'],
        ['POSTPONED', 'postponed'],
        ['CANCELLED', 'cancelled'],
    ]);

    it('calcule les points quand un match se termine', function () {
        $game = Game::factory()->create(['api_id' => 100, 'status' => 'scheduled', 'home_score' => null, 'away_score' => null]);
        $user = User::factory()->create(['points' => 0]);
        $prediction = Prediction::factory()->create([
            'user_id' => $user->id,
            'game_id' => $game->id,
            'home_score' => 2,
            'away_score' => 1,
        ]);

        fakeFootballApi('FINISHED', 2, 1);

        artisan('games:sync');

        expect($prediction->refresh()->points)->toBe(10);
        expect($user->refresh()->points)->toBe(10);
    });

    it('garde le score à 90 minutes quand il y a prolongations', function () {
        Http::fake([
            '*/competitions/*/matches' => Http::response([
                'matches' => [
                    [
                        'id' => 100,
                        'competition' => ['id' => 2001, 'name' => 'UEFA Champions League'],
                        'area' => ['name' => 'Europe'],
                        'homeTeam' => ['name' => 'Arsenal FC', 'crest' => 'arsenal.png'],
                        'awayTeam' => ['name' => 'Chelsea FC', 'crest' => 'chelsea.png'],
                        'score' => [
                            'duration' => 'EXTRA_TIME',
                            'fullTime' => ['home' => 2, 'away' => 1],
                            'regularTime' => ['home' => 1, 'away' => 1],
                        ],
                        'utcDate' => '2026-12-20T15:00:00Z',
                        'status' => 'FINISHED',
                    ],
                ],
            ]),
        ]);

        artisan('games:sync');

        assertDatabaseHas('games', ['api_id' => 100, 'home_score' => 1, 'away_score' => 1]);
    });

    it('ne plante pas si l\'API répond en erreur', function () {
        Http::fake([
            '*/competitions/*/matches' => Http::response(null, 500),
        ]);

        artisan('games:sync')->assertSuccessful();

        assertDatabaseCount('games', 0);
        assertDatabaseCount('competitions', 0);
    });

    it('ne plante pas si l\'API est injoignable', function () {
        Http::fake(fn () => throw new ConnectionException('Délai dépassé'));

        artisan('games:sync')->assertSuccessful();

        assertDatabaseCount('games', 0);
    });
});
