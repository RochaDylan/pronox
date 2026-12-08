<?php

use App\Models\User;

use function Pest\Laravel\{actingAs, get};

describe('Redirection du tableau de bord', function () {
    it('redirige un visiteur vers la connexion', function () {
        get('/dashboard')->assertRedirect('/login');
    });

    it('redirige un joueur vers ses matchs', function () {
        $user = User::factory()->create(['role' => 'user']);

        actingAs($user)->get('/dashboard')->assertRedirect(route('user.games'));
    });

    it('redirige un admin vers son tableau de bord', function () {
        $admin = User::factory()->create(['role' => 'admin']);

        actingAs($admin)->get('/dashboard')->assertRedirect(route('admin.dashboard'));
    });
});
