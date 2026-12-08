<?php

namespace App\Services;

use App\Models\Game;
use App\Models\GroupUser;
use App\Models\Prediction;
use Illuminate\Support\Facades\DB;

class PointsService
{
    public function calculatePoints(Prediction $prediction, Game $game): int
    {
        $points = [
            'exact' => 4,
            'home_goals' => 2,
            'away_goals' => 2,
            'goal_difference' => 2,
        ];

        $rules = [
            'home_goals' => $prediction->home_score === $game->home_score,
            'away_goals' => $prediction->away_score === $game->away_score,
            'goal_difference' => $prediction->home_score - $prediction->away_score === $game->home_score - $game->away_score,
        ];

        $rules['exact'] = $rules['home_goals'] && $rules['away_goals'];

        $totalPoints = 0;

        foreach ($rules as $rule => $isCorrect) {
            if ($isCorrect) {
                $totalPoints += $points[$rule];
            }
        }

        return $totalPoints;
    }

    public function recalculate(Game $game): void
    {
        DB::transaction(function () use ($game) {
            foreach ($game->predictions as $prediction) {

                $oldPoints = $prediction->points ?? 0;
                $newPoints = $this->calculatePoints($prediction, $game);
                $difference = $newPoints - $oldPoints;

                $prediction->points = $newPoints;
                $prediction->save();

                $prediction->user->increment('points', $difference);
                GroupUser::where('user_id', $prediction->user_id)
                    ->whereHas('group', fn($query) => $query->where('competition_id', $game->competition_id)->orWhereNull('competition_id'))
                    ->increment('points', $difference);
            }
        });
    }
}
