<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Game extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'api_id',
        'competition_id',
        'home_team',
        'away_team',
        'home_team_logo',
        'away_team_logo',
        'status',
        'kickoff_at',
        'home_score',
        'away_score',
    ];

    public function competition()
    {
        return $this->belongsTo(Competition::class, 'competition_id',);
    }

    public function predictions()
    {
        return $this->hasMany(Prediction::class, 'game_id');
    }

    public function recalculatePoints(): void
    {
        DB::transaction(function () {
            foreach ($this->predictions as $prediction) {

                $oldPoints = $prediction->points ?? 0;
                $newPoints = $prediction->calculatePoints($this);
                $difference = $newPoints - $oldPoints;

                $prediction->points = $newPoints;
                $prediction->save();

                $prediction->user->increment('points', $difference);
                GroupUser::where('user_id', $prediction->user_id)
                    ->whereHas('group', fn($query) => $query->where('competition_id', $this->competition_id)->orWhereNull('competition_id'))
                    ->increment('points', $difference);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'kickoff_at' => 'datetime',
        ];
    }
}
