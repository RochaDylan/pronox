<?php

use App\Models\Competition;
use App\Models\Game;
use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Prediction;
use App\Models\User;
use App\Services\PointsService;

describe('Recalcul des points', function () {
    it('ajoute les points au pronostic et au joueur', function () {
        $game = Game::factory()->finished()->create(['home_score' => 2, 'away_score' => 1]);
        $user = User::factory()->create();
        $prediction = Prediction::factory()->create([
            'user_id' => $user->id,
            'game_id' => $game->id,
            'home_score' => 2,
            'away_score' => 1,
        ]);

        (new PointsService)->recalculate($game);

        expect($prediction->refresh()->points)->toBe(10);
        expect($user->refresh()->points)->toBe(10);
    });

    it('ne compte pas les points en double après une correction du score', function () {
        $game = Game::factory()->finished()->create(['home_score' => 2, 'away_score' => 1]);
        $user = User::factory()->create();
        $prediction = Prediction::factory()->create([
            'user_id' => $user->id,
            'game_id' => $game->id,
            'home_score' => 2,
            'away_score' => 1,
        ]);

        (new PointsService)->recalculate($game);

        $game->home_score = 3;
        $game->away_score = 2;
        $game->save();

        (new PointsService)->recalculate($game);

        expect($prediction->refresh()->points)->toBe(2);
        expect($user->refresh()->points)->toBe(2);
    });

    it('ajoute les points seulement dans les groupes de la compétition du match', function () {
        $competition = Competition::factory()->create();
        $otherCompetition = Competition::factory()->create();

        $game = Game::factory()->finished()->create([
            'competition_id' => $competition->id,
            'home_score' => 2,
            'away_score' => 1,
        ]);
        $user = User::factory()->create();
        Prediction::factory()->create([
            'user_id' => $user->id,
            'game_id' => $game->id,
            'home_score' => 2,
            'away_score' => 1,
        ]);

        $goodGroup = GroupUser::factory()->create([
            'user_id' => $user->id,
            'group_id' => Group::factory()->create(['competition_id' => $competition->id])->id,
        ]);
        $otherGroup = GroupUser::factory()->create([
            'user_id' => $user->id,
            'group_id' => Group::factory()->create(['competition_id' => $otherCompetition->id])->id,
        ]);

        (new PointsService)->recalculate($game);

        expect($goodGroup->refresh()->points)->toBe(10);
        expect($otherGroup->refresh()->points)->toBe(0);
    });
});
