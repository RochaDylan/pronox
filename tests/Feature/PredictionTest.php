<?php

use App\Models\Game;
use App\Models\Prediction;
use App\Models\User;

use function Pest\Laravel\{actingAs, assertDatabaseHas, assertDatabaseMissing};

describe('Saisie des pronostics', function () {
    it('permet à un joueur de pronostiquer un match à venir', function () {
        $user = User::factory()->create();
        $game = Game::factory()->create();

        actingAs($user)->post(route('user.games.prediction', $game), [
            'home_score' => 2,
            'away_score' => 1,
        ]);

        assertDatabaseHas('predictions', [
            'user_id' => $user->id,
            'game_id' => $game->id,
            'home_score' => 2,
            'away_score' => 1,
        ]);
    });

    it('modifie le pronostic existant au lieu d\'en créer un deuxième', function () {
        $user = User::factory()->create();
        $game = Game::factory()->create();

        actingAs($user)->post(route('user.games.prediction', $game), ['home_score' => 2, 'away_score' => 1]);
        actingAs($user)->post(route('user.games.prediction', $game), ['home_score' => 0, 'away_score' => 0]);

        expect(Prediction::count())->toBe(1);
        assertDatabaseHas('predictions', ['user_id' => $user->id, 'home_score' => 0, 'away_score' => 0]);
    });

    it('enregistre le pronostic au nom du joueur connecté, même si on envoie un autre user_id', function () {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $game = Game::factory()->create();

        actingAs($user)->post(route('user.games.prediction', $game), [
            'user_id' => $otherUser->id,
            'home_score' => 2,
            'away_score' => 1,
        ]);

        assertDatabaseHas('predictions', ['user_id' => $user->id]);
        assertDatabaseMissing('predictions', ['user_id' => $otherUser->id]);
    });
});

describe('Verrouillage des pronostics', function () {
    it('refuse un pronostic après le coup d\'envoi', function () {
        $user = User::factory()->create();
        $game = Game::factory()->create(['kickoff_at' => now()->subMinute()]);

        actingAs($user)
            ->post(route('user.games.prediction', $game), ['home_score' => 2, 'away_score' => 1])
            ->assertForbidden();

        expect(Prediction::count())->toBe(0);
    });

    it('refuse un pronostic sur un match qui n\'est pas à venir', function () {
        $user = User::factory()->create();
        $game = Game::factory()->postponed()->create(['kickoff_at' => now()->addDay()]);

        actingAs($user)
            ->post(route('user.games.prediction', $game), ['home_score' => 2, 'away_score' => 1])
            ->assertForbidden();

        expect(Prediction::count())->toBe(0);
    });
});

describe('Validation des pronostics', function () {
    it('refuse un score négatif', function () {
        $user = User::factory()->create();
        $game = Game::factory()->create();

        actingAs($user)
            ->post(route('user.games.prediction', $game), ['home_score' => -1, 'away_score' => 1])
            ->assertSessionHasErrors('home_score');

        expect(Prediction::count())->toBe(0);
    });

    it('refuse un score qui n\'est pas un nombre', function () {
        $user = User::factory()->create();
        $game = Game::factory()->create();

        actingAs($user)
            ->post(route('user.games.prediction', $game), ['home_score' => 2, 'away_score' => 'abc'])
            ->assertSessionHasErrors('away_score');

        expect(Prediction::count())->toBe(0);
    });

    it('refuse un pronostic sans score', function () {
        $user = User::factory()->create();
        $game = Game::factory()->create();

        actingAs($user)
            ->post(route('user.games.prediction', $game), [])
            ->assertSessionHasErrors(['home_score', 'away_score']);
    });
});
