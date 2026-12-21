<?php

use App\Models\Competition;
use App\Models\Game;
use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Prediction;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\{actingAs, assertDatabaseMissing};

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
});

describe('Gestion des utilisateurs', function () {
    it('passe un joueur admin', function () {
        $user = User::factory()->create(['role' => 'user']);

        actingAs($this->admin)->patch(route('admin.users.update', $user), ['role' => 'admin']);

        expect($user->refresh()->role)->toBe('admin');
    });

    it('retire le rôle admin à un autre admin', function () {
        $otherAdmin = User::factory()->create(['role' => 'admin']);

        actingAs($this->admin)->patch(route('admin.users.update', $otherAdmin), ['role' => 'user']);

        expect($otherAdmin->refresh()->role)->toBe('user');
    });

    it('refuse un rôle qui n\'existe pas', function () {
        $user = User::factory()->create(['role' => 'user']);

        actingAs($this->admin)->patch(route('admin.users.update', $user), ['role' => 'superadmin'])
            ->assertSessionHasErrors('role');

        expect($user->refresh()->role)->toBe('user');
    });

    it('interdit à un joueur de changer un rôle', function () {
        $user = User::factory()->create(['role' => 'user']);

        actingAs($user)->patch(route('admin.users.update', $user), ['role' => 'admin'])
            ->assertForbidden();

        expect($user->refresh()->role)->toBe('user');
    });

    it('filtre les utilisateurs par rôle', function () {
        User::factory()->count(2)->create(['role' => 'user']);

        actingAs($this->admin)->get(route('admin.users', ['status' => 'players']))
            ->assertInertia(fn (Assert $page) => $page->component('Admin/Users')->has('users', 2));

        actingAs($this->admin)->get(route('admin.users', ['status' => 'admins']))
            ->assertInertia(fn (Assert $page) => $page->has('users', 1));
    });

    it('recherche un utilisateur par nom ou e-mail', function () {
        User::factory()->create(['name' => 'Zidane', 'email' => 'zz@test.ch']);
        User::factory()->create(['name' => 'Messi', 'email' => 'leo@test.ch']);

        actingAs($this->admin)->get(route('admin.users', ['search' => 'zid']))
            ->assertInertia(fn (Assert $page) => $page->has('users', 1)->where('users.0.name', 'Zidane'));

        actingAs($this->admin)->get(route('admin.users', ['search' => 'leo@']))
            ->assertInertia(fn (Assert $page) => $page->has('users', 1)->where('users.0.name', 'Messi'));
    });

    it('affiche le détail d\'un joueur', function () {
        $user = User::factory()->create();
        Prediction::factory()->create(['user_id' => $user->id, 'points' => 10]);
        Prediction::factory()->create(['user_id' => $user->id, 'points' => 0]);

        actingAs($this->admin)->get(route('admin.users.show', $user))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/UserDetail')
                ->where('exactScore', 1)
                ->where('totalPredictions', 2)
                ->has('lastPredictions', 2)
            );
    });
});

describe('Gestion des matchs', function () {
    it('affiche les matchs à venir par défaut', function () {
        Game::factory()->create();
        Game::factory()->finished()->create();

        actingAs($this->admin)->get(route('admin.games'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Admin/Games')->has('games.data', 1));
    });

    it('filtre les matchs terminés et reportés', function () {
        Game::factory()->finished()->count(2)->create();
        Game::factory()->postponed()->create();

        actingAs($this->admin)->get(route('admin.games', ['status' => 'finished']))
            ->assertInertia(fn (Assert $page) => $page->has('games.data', 2));

        actingAs($this->admin)->get(route('admin.games', ['status' => 'postponed']))
            ->assertInertia(fn (Assert $page) => $page->has('games.data', 1));
    });

    it('recherche un match par équipe ou par compétition', function () {
        $competition = Competition::factory()->create(['name' => 'Super League']);
        Game::factory()->create(['home_team' => 'Servette', 'away_team' => 'Sion']);
        Game::factory()->create(['home_team' => 'Lugano', 'away_team' => 'Bâle', 'competition_id' => $competition->id]);

        actingAs($this->admin)->get(route('admin.games', ['search' => 'Servette']))
            ->assertInertia(fn (Assert $page) => $page->has('games.data', 1));

        actingAs($this->admin)->get(route('admin.games', ['search' => 'Super']))
            ->assertInertia(fn (Assert $page) => $page->has('games.data', 1)->where('games.data.0.home_team', 'Lugano'));
    });

    it('affiche les statistiques des pronostics d\'un match', function () {
        $game = Game::factory()->finished()->create(['home_score' => 2, 'away_score' => 1]);
        Prediction::factory()->create(['game_id' => $game->id, 'home_score' => 2, 'away_score' => 1, 'points' => 10]);
        Prediction::factory()->create(['game_id' => $game->id, 'home_score' => 0, 'away_score' => 3, 'points' => 0]);
        Prediction::factory()->create(['game_id' => $game->id, 'home_score' => 1, 'away_score' => 1, 'points' => 0]);

        actingAs($this->admin)->get(route('admin.games.show', $game))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/DetailGame')
                ->where('stats.home', 1)
                ->where('stats.away', 1)
                ->where('stats.draw', 1)
                ->where('stats.exact', 1)
                ->where('stats.points', 10)
                ->where('stats.total', 3)
            );
    });

    it('corrige le score, termine le match et donne les points', function () {
        $game = Game::factory()->create();
        $user = User::factory()->create();
        Prediction::factory()->create(['user_id' => $user->id, 'game_id' => $game->id, 'home_score' => 3, 'away_score' => 0]);

        actingAs($this->admin)->patch(route('admin.games.score', $game), ['home_score' => 3, 'away_score' => 0]);

        expect($game->refresh())
            ->status->toBe('finished')
            ->home_score->toBe(3)
            ->away_score->toBe(0);
        expect($user->refresh()->points)->toBe(10);
    });

    it('refuse un score invalide', function () {
        $game = Game::factory()->create();

        actingAs($this->admin)->patch(route('admin.games.score', $game), ['home_score' => -1, 'away_score' => 'abc'])
            ->assertSessionHasErrors(['home_score', 'away_score']);

        expect($game->refresh()->status)->toBe('scheduled');
    });

    it('relance le calcul des points d\'un match', function () {
        $game = Game::factory()->finished()->create(['home_score' => 1, 'away_score' => 0]);
        $prediction = Prediction::factory()->create(['game_id' => $game->id, 'home_score' => 1, 'away_score' => 0]);

        actingAs($this->admin)->post(route('admin.games.recalculate', $game));

        expect($prediction->refresh()->points)->toBe(10);
    });

    it('annule un match reporté', function () {
        $game = Game::factory()->postponed()->create();

        actingAs($this->admin)->patch(route('admin.games.cancel', $game));

        expect($game->refresh()->status)->toBe('cancelled');
    });

    it('refuse d\'annuler un match qui n\'est pas reporté', function () {
        $game = Game::factory()->create();

        actingAs($this->admin)->patch(route('admin.games.cancel', $game))->assertForbidden();

        expect($game->refresh()->status)->toBe('scheduled');
    });

    it('lance la synchronisation depuis le bouton', function () {
        Http::fake(['*' => Http::response(['matches' => []])]);

        actingAs($this->admin)->post(route('admin.games.sync'))->assertRedirect();

        Http::assertSent(fn ($request) => str_contains($request->url(), '/matches'));
    });
});

describe('Gestion des groupes', function () {
    it('filtre les groupes publics et privés', function () {
        Group::factory()->create(['visibility' => 'public']);
        Group::factory()->count(2)->create(['visibility' => 'private']);

        actingAs($this->admin)->get(route('admin.groups', ['status' => 'private']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Admin/Groups')->has('groups', 2));
    });

    it('recherche un groupe par nom', function () {
        Group::factory()->create(['name' => 'Les copains']);
        Group::factory()->create(['name' => 'Bureau']);

        actingAs($this->admin)->get(route('admin.groups', ['search' => 'copains']))
            ->assertInertia(fn (Assert $page) => $page->has('groups', 1));
    });

    it('affiche les membres d\'un groupe triés par points', function () {
        $group = Group::factory()->create();
        GroupUser::factory()->create(['group_id' => $group->id, 'points' => 4]);
        $best = GroupUser::factory()->create(['group_id' => $group->id, 'points' => 12]);

        actingAs($this->admin)->get(route('admin.groups.show', $group))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/GroupDetail')
                ->where('totalPoints', 16)
                ->where('group.users.0.id', $best->user_id)
            );
    });

    it('supprime un groupe et ses membres', function () {
        $group = Group::factory()->create();
        GroupUser::factory()->create(['group_id' => $group->id]);

        actingAs($this->admin)->delete(route('admin.groups.destroy', $group));

        assertDatabaseMissing('groups', ['id' => $group->id]);
        assertDatabaseMissing('group_users', ['group_id' => $group->id]);
    });
});

describe('Tableau de bord et compétitions', function () {
    it('affiche les compteurs du tableau de bord', function () {
        Game::factory()->create();
        Game::factory()->postponed()->create();
        Cache::put('countSync', 7);

        actingAs($this->admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Dashboard')
                ->where('users', 1)
                ->where('upcomingGames', 1)
                ->where('postponed', 1)
                ->where('countGamesSync', 7)
            );
    });

    it('affiche les compétitions avec leur nombre de matchs', function () {
        $competition = Competition::factory()->create();
        Game::factory()->count(3)->create(['competition_id' => $competition->id]);

        actingAs($this->admin)->get(route('admin.competitions'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Competitions')
                ->has('competitions', 1)
                ->where('competitions.0.games_count', 3)
            );
    });
});
