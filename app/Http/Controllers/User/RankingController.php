<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class RankingController extends Controller
{
    public function index()
    {
        $user = User::findOrFail(Auth::id());
        $users = User::where('role', '!=', 'admin')->orderByDesc('points')->select(['id', 'name', 'points'])->withCount(['predictions as exactScore' => fn($query) => $query->where('points', 10)])->get();


        return Inertia::render('User/Ranking', [
            'users' => $users,
            'stats' => $user->stats(),
        ]);
    }
}
