<?php

use App\Models\Competition;
use App\Models\Group;
use App\Models\GroupUser;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\actingAs;

describe('Rang dans un groupe (Group::rank)', function () {
    it('donne la 1re place au joueur qui a le plus de points', function () {
        $group = Group::factory()->create();
        GroupUser::factory()->create(['group_id' => $group->id, 'points' => 20]);
        GroupUser::factory()->create(['group_id' => $group->id, 'points' => 10]);

        expect($group->rank(20))->toBe(1);
        expect($group->rank(10))->toBe(2);
    });

    it('donne la même place à deux joueurs à égalité', function () {
        $group = Group::factory()->create();
        GroupUser::factory()->create(['group_id' => $group->id, 'points' => 30]);
        GroupUser::factory()->create(['group_id' => $group->id, 'points' => 10]);
        GroupUser::factory()->create(['group_id' => $group->id, 'points' => 10]);

        expect($group->rank(10))->toBe(2);
    });

    it('ne compte que les joueurs du même groupe', function () {
        $group = Group::factory()->create();
        $otherGroup = Group::factory()->create();
        GroupUser::factory()->create(['group_id' => $group->id, 'points' => 5]);
        GroupUser::factory()->create(['group_id' => $otherGroup->id, 'points' => 100]);

        expect($group->rank(5))->toBe(1);
    });
});

describe('Page Classement', function () {
    it('affiche le classement mondial trié par points, sans les admins', function () {
        $first = User::factory()->create(['points' => 50]);
        $second = User::factory()->create(['points' => 20]);
        User::factory()->create(['role' => 'admin', 'points' => 999]);

        actingAs($second)->get(route('user.ranking'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('User/Ranking')
                ->where('rankTab', 'world')
                ->has('users', 2)
                ->where('users.0.id', $first->id)
                ->where('users.1.id', $second->id)
            );
    });

    it('ne compte pas un admin dans le rang du joueur', function () {
        // Un joueur avec des points qui a été passé admin garde ses points.
        User::factory()->create(['role' => 'admin', 'points' => 80]);
        $user = User::factory()->create(['points' => 20]);

        actingAs($user)->get(route('user.ranking'))
            ->assertInertia(fn (Assert $page) => $page->where('stats.rank', 1));
    });

    it('affiche l\'onglet Mes groupes avec la place du joueur dans chaque groupe', function () {
        $competition = Competition::factory()->create(['name' => 'Ligue des champions']);
        $group = Group::factory()->create(['competition_id' => $competition->id]);
        $user = User::factory()->create();
        GroupUser::factory()->create(['group_id' => $group->id, 'points' => 30]);
        GroupUser::factory()->create(['group_id' => $group->id, 'user_id' => $user->id, 'points' => 10]);

        actingAs($user)->get(route('user.ranking', ['tab' => 'groups']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('rankTab', 'groups')
                ->has('groupsOfUser', 1)
                ->where('groupsOfUser.0.position', 2)
                ->where('groupsOfUser.0.users_count', 2)
                ->where('groupsOfUser.0.pivot.points', 10)
                ->where('groupsOfUser.0.competition.name', 'Ligue des champions')
            );
    });

    it('n\'affiche pas les groupes dont le joueur n\'est pas membre', function () {
        $user = User::factory()->create();
        GroupUser::factory()->create();

        actingAs($user)->get(route('user.ranking', ['tab' => 'groups']))
            ->assertInertia(fn (Assert $page) => $page->has('groupsOfUser', 0));
    });
});
