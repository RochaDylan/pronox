<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prediction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'game_id',
        'home_score',
        'away_score',
        'points',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function game()
    {
        return $this->belongsTo(Game::class, 'game_id');
    }

    public function calculatePoints(Game $game)
    {
        $points = [
            'exact' => 4,
            'home_goals' => 2,
            'away_goals' => 2,
            'goal_difference' => 2,
        ];

        $rules = [
            'home_goals' => $this->home_score === $game->home_score,
            'away_goals' => $this->away_score === $game->away_score,
            'goal_difference' => $this->home_score - $this->away_score === $game->home_score - $game->away_score,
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

    protected function casts(): array
    {
        return [
            'home_score' => 'integer',
            'away_score' => 'integer',
            'points' => 'integer',
        ];
    }
}
