<?php

use App\Models\Game;
use App\Models\Prediction;
use App\Services\PointsService;

describe('Barème des points', function () {
    it('donne 10 points pour un score exact', function () {
        $game = new Game(['home_score' => 2, 'away_score' => 1]);
        $prediction = new Prediction(['home_score' => 2, 'away_score' => 1]);

        expect((new PointsService)->calculatePoints($prediction, $game))->toBe(10);
    });

    it('donne 2 points pour les bons buts à domicile', function () {
        $game = new Game(['home_score' => 2, 'away_score' => 1]);
        $prediction = new Prediction(['home_score' => 2, 'away_score' => 0]);

        expect((new PointsService)->calculatePoints($prediction, $game))->toBe(2);
    });

    it('donne 2 points pour les bons buts à l\'extérieur', function () {
        $game = new Game(['home_score' => 2, 'away_score' => 1]);
        $prediction = new Prediction(['home_score' => 0, 'away_score' => 1]);

        expect((new PointsService)->calculatePoints($prediction, $game))->toBe(2);
    });

    it('donne 2 points pour la bonne différence de buts', function () {
        $game = new Game(['home_score' => 3, 'away_score' => 2]);
        $prediction = new Prediction(['home_score' => 2, 'away_score' => 1]);

        expect((new PointsService)->calculatePoints($prediction, $game))->toBe(2);
    });

    it('donne 2 points pour un match nul avec un autre score', function () {
        $game = new Game(['home_score' => 2, 'away_score' => 2]);
        $prediction = new Prediction(['home_score' => 1, 'away_score' => 1]);

        expect((new PointsService)->calculatePoints($prediction, $game))->toBe(2);
    });

    it('donne 0 point si rien n\'est juste', function () {
        $game = new Game(['home_score' => 2, 'away_score' => 0]);
        $prediction = new Prediction(['home_score' => 0, 'away_score' => 1]);

        expect((new PointsService)->calculatePoints($prediction, $game))->toBe(0);
    });
});
