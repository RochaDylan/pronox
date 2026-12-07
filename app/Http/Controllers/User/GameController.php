<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use App\Models\Game;
use App\Models\User;
use App\Models\Competition;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    public function index()
    {
        $user = User::findOrFail(Auth::id());

        $competition = request()->query('competition');

        $query = Game::with([
            'competition',
            'predictions' => fn($query) =>
            $query->where('user_id', $user->id),
        ])->where('status', 'scheduled')->where('kickoff_at', '>', now())->orderBy('kickoff_at');

        if ($competition) {
            $query->where('competition_id', $competition);
        }

        return Inertia::render('User/Games', [
            'games' => $query->paginate(10)->withQueryString(),
            'competitions' => Competition::orderBy('name')->get(['id', 'name']),
            'competition' => $competition,
            'stats' => [
                'points' => $user->points,
                'rank' => User::where('points', '>', $user->points)->count() + 1,
                'exactScore' => $user->predictions()->where('points', 10)->count(),
            ],

        ]);
    }
}
