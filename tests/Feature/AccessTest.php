<?php

use App\Models\Game;
use App\Models\User;

use function Pest\Laravel\{actingAs, assertDatabaseCount, assertDatabaseHas, assertDatabaseMissing, post};

describe('Accès selon le rôle', function () {
    it('interdit l\'espace admin à un joueur', function () {
        $user = User::factory()->create(['role' => 'user']);

        actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    });

    it('interdit l\'espace joueur à un admin', function () {
        $admin = User::factory()->create(['role' => 'admin']);

        actingAs($admin)->get(route('user.games'))->assertForbidden();
    });

    it('redirige un visiteur vers la connexion s\'il veut pronostiquer', function () {
        $game = Game::factory()->create();

        post(route('user.games.prediction', $game), ['home_score' => 2, 'away_score' => 1])
            ->assertRedirect('/login');

        assertDatabaseCount('predictions', 0);
    });
});

describe('Protection du compte admin', function () {
    it('empêche un admin de se supprimer lui-même', function () {
        $admin = User::factory()->create(['role' => 'admin']);

        actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertForbidden();

        assertDatabaseHas('users', ['id' => $admin->id]);
    });

    it('empêche un admin de retirer son propre rôle admin', function () {
        $admin = User::factory()->create(['role' => 'admin']);

        actingAs($admin)
            ->patch(route('admin.users.update', $admin), ['role' => 'user'])
            ->assertForbidden();

        expect($admin->refresh()->role)->toBe('admin');
    });

    it('permet à un admin de supprimer un autre joueur', function () {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        actingAs($admin)->delete(route('admin.users.destroy', $user));

        assertDatabaseMissing('users', ['id' => $user->id]);
    });
});
