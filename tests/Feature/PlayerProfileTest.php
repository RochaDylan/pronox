<?php

use App\Models\Competition;
use App\Models\Game;
use App\Models\GroupUser;
use App\Models\Prediction;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\actingAs;

describe('Page Profil', function () {
    it('affiche les points du joueur par compétition', function () {
        $user = User::factory()->create(['points' => 12]);
        $competition = Competition::factory()->create();
        $games = Game::factory()->finished()->count(2)->create(['competition_id' => $competition->id]);
        Prediction::factory()->create(['user_id' => $user->id, 'game_id' => $games[0]->id, 'points' => 10]);
        Prediction::factory()->create(['user_id' => $user->id, 'game_id' => $games[1]->id, 'points' => 2]);
        GroupUser::factory()->create(['user_id' => $user->id]);

        actingAs($user)->get(route('user.profile'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('User/Profile')
                ->where('groupsCount', 1)
                ->where('stats.points', 12)
                ->where('stats.exactScore', 1)
                ->has('competitions', 1)
                ->where('competitions.0.points', 12)
            );
    });

    it('n\'affiche pas une compétition où le joueur n\'a rien pronostiqué', function () {
        $user = User::factory()->create();
        Prediction::factory()->create(); // pronostic d'un autre joueur

        actingAs($user)->get(route('user.profile'))
            ->assertInertia(fn (Assert $page) => $page->has('competitions', 0));
    });
});

describe('Modification du nom', function () {
    it('affiche la page de modification', function () {
        actingAs(User::factory()->create())->get(route('user.profile.edit'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('User/EditProfile'));
    });

    it('change le nom et revient sur le profil', function () {
        $user = User::factory()->create(['name' => 'Ancien']);

        actingAs($user)->patch(route('user.profile.update'), ['name' => 'Nouveau'])
            ->assertRedirect(route('user.profile'));

        expect($user->refresh()->name)->toBe('Nouveau');
    });

    it('refuse un nom déjà pris par un autre joueur', function () {
        User::factory()->create(['name' => 'Pris']);
        $user = User::factory()->create(['name' => 'Moi']);

        actingAs($user)->patch(route('user.profile.update'), ['name' => 'Pris'])
            ->assertSessionHasErrors('name');

        expect($user->refresh()->name)->toBe('Moi');
    });

    it('accepte de garder son propre nom', function () {
        $user = User::factory()->create(['name' => 'Moi123']);

        actingAs($user)->patch(route('user.profile.update'), ['name' => 'Moi123'])
            ->assertSessionHasNoErrors();
    });

    it('refuse un nom trop court ou trop long', function (string $name) {
        $user = User::factory()->create();

        actingAs($user)->patch(route('user.profile.update'), ['name' => $name])
            ->assertSessionHasErrors('name');
    })->with([
        'vide' => '',
        '2 caractères' => 'ab',
        '21 caractères' => str_repeat('a', 21),
    ]);
});

describe('Page Matchs du joueur', function () {
    it('affiche seulement les matchs à venir par défaut', function () {
        $user = User::factory()->create();
        $upcoming = Game::factory()->create();
        Game::factory()->finished()->create();
        Game::factory()->postponed()->create();

        actingAs($user)->get(route('user.games'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('User/Games')
                ->where('status', 'upcoming')
                ->has('games.data', 1)
                ->where('games.data.0.id', $upcoming->id)
            );
    });

    it('affiche dans « Terminés » seulement les matchs que le joueur a pronostiqués', function () {
        $user = User::factory()->create();
        $predicted = Game::factory()->finished()->create();
        Game::factory()->finished()->create();
        Prediction::factory()->create(['user_id' => $user->id, 'game_id' => $predicted->id]);

        actingAs($user)->get(route('user.games', ['status' => 'finished']))
            ->assertInertia(fn (Assert $page) => $page
                ->has('games.data', 1)
                ->where('games.data.0.id', $predicted->id)
            );
    });

    it('filtre les matchs par compétition', function () {
        $user = User::factory()->create();
        $competition = Competition::factory()->create();
        $game = Game::factory()->create(['competition_id' => $competition->id]);
        Game::factory()->create();

        actingAs($user)->get(route('user.games', ['competition' => $competition->id]))
            ->assertInertia(fn (Assert $page) => $page
                ->has('games.data', 1)
                ->where('games.data.0.id', $game->id)
            );
    });

    it('ne montre pas les pronostics des autres joueurs', function () {
        $user = User::factory()->create();
        $game = Game::factory()->create();
        Prediction::factory()->create(['game_id' => $game->id]); // autre joueur

        actingAs($user)->get(route('user.games'))
            ->assertInertia(fn (Assert $page) => $page->has('games.data.0.predictions', 0));
    });
});
