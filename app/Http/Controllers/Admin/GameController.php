<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\GroupUser;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class GameController extends Controller
{
    public function index()
    {
        $status = request()->query('status', 'upcoming');
        $search = request()->query('search');

        $filters = [
            'upcoming' => fn($query) => $query->where('status', 'scheduled')->orderBy('kickoff_at'),
            'today' => fn($query) => $query->whereDate('kickoff_at', today())->orderBy('kickoff_at'),
            'finished' => fn($query) => $query->where('status', 'finished')->orderByDesc('kickoff_at'),
            'postponed' => fn($query) => $query->where('status', 'postponed')->orderByDesc('kickoff_at'),
        ];

        $query = Game::with('competition')->withCount('predictions');

        $applyFilter = $filters[$status] ?? $filters['upcoming'];
        $applyFilter($query);

        if ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('home_team', 'like', "%{$search}%")->orWhere('away_team', 'like', "%{$search}%");
            });
        }

        return Inertia::render('Admin/Games', [
            'games' => $query->get(),
            'status' => $status,
            'search' => $search,
            'upcomingGames' => Game::where('kickoff_at', '>', now())->count(),
        ]);
    }

    public function show(Game $game)
    {
        $game->load('competition');
        $predictions = $game->predictions()->with('user')->orderByDesc('points')->get();

        $home = $predictions->filter(fn($p) => $p->home_score > $p->away_score)->count();
        $away = $predictions->filter(fn($p) => $p->home_score < $p->away_score)->count();
        $draw = $predictions->filter(fn($p) => $p->home_score === $p->away_score)->count();

        $exact = $predictions->where('points', 10)->count();
        $points = $predictions->sum('points');
        $total = $predictions->count();

        return Inertia::render('Admin/DetailGame', [
            'game' => $game,
            'stats' => [
                'home' => $home,
                'away' => $away,
                'draw' => $draw,
                'exact' => $exact,
                'points' => $points,
                'total' => $total,
            ],
            'predictions' => $predictions,
        ]);
    }

    public function updateScore(Request $request, Game $game)
    {
        $request->validate([
            'home_score' => ['required', 'integer', 'min:0'],
            'away_score' => ['required', 'integer', 'min:0'],
        ]);

        $game->home_score = $request->home_score;
        $game->away_score = $request->away_score;
        $game->status = 'finished';

        $game->save();
        $this->recalculatePoints($game);

        return back();
    }

    public function recalculate(Game $game)
    {
        $this->recalculatePoints($game);

        return back();
    }

    private function recalculatePoints(Game $game): void
    {
        DB::transaction(function () use ($game) {
            foreach ($game->predictions as $prediction) {

                $oldPoints = $prediction->points ?? 0;
                $newPoints = $prediction->calculatePoints($game);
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

    public function cancel(Game $game)
    {
        abort_if($game->status !== 'postponed', 403);

        $game->status = 'cancelled';
        $game->save();

        return back();
    }
}
