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
        $status = request()->query('status', 'upcoming');

        $filters = [
            'upcoming' => fn($query) => $query->where('status', 'scheduled')->where('kickoff_at', '>', now())->orderBy('kickoff_at'),
            'finished' => fn($query) => $query->where('status', 'finished')->whereHas('predictions',  fn($q) => $q->where('user_id', $user->id))->orderByDesc('kickoff_at'),
        ];



        $query = Game::with([
            'competition',
            'predictions' => fn($query) =>
            $query->where('user_id', $user->id),
        ]);


        $applyFilter = $filters[$status] ?? $filters['upcoming'];
        $applyFilter($query);

        if ($competition) {
            $query->where('competition_id', $competition);
        }

        return Inertia::render('User/Games', [
            'games' => $query->paginate(10)->withQueryString(),
            'competitions' => Competition::orderBy('name')->get(['id', 'name']),
            'competition' => $competition,
            'stats' => $user->stats(),
            'status' => $status,
        ]);
    }
}
