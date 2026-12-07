<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Prediction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PredictionController extends Controller
{
    public function store(Request $request, Game $game)
    {

        abort_if($game->status !== 'scheduled' || $game->kickoff_at->isPast(), 403);

        $request->validate([
            'home_score' => ['required', 'integer', 'min:0'],
            'away_score' => ['required', 'integer', 'min:0'],
        ]);

        Prediction::updateOrCreate(
            ['user_id' => Auth::id(), 'game_id' => $game->id],
            ['home_score' => $request->home_score, 'away_score' => $request->away_score],
        );

        return back();
    }
}
