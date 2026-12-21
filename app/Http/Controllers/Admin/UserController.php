<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index()
    {
        $query = User::withCount('predictions')->orderByDesc('points');
        $search = request()->query('search');
        $status = request()->query('status', 'all');

        $filters = [
            'all' => fn($query) => $query,
            'players' => fn($query) => $query->where('role', 'user'),
            'admins' => fn($query) => $query->where('role', 'admin'),
        ];

        $applyFilter = $filters[$status] ?? $filters['all'];
        $applyFilter($query);

        if ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
            });
        }

        return Inertia::render('Admin/Users', [
            'users' => $query->get(),
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function show(User $user)
    {
        $exactScore = $user->predictions()->where('points', 10)->count();
        $totalPredictions = $user->predictions()->count();
        $rank = User::where('role', '!=', 'admin')->where('points', '>', $user->points)->count() + 1;
        $lastPredictions = $user->predictions()->with('game')->orderByDesc('created_at')->take(5)->get();

        $groups = $user->groups;

        return Inertia::render('Admin/UserDetail', [
            'user' => $user,
            'exactScore' => $exactScore,
            'totalPredictions' => $totalPredictions,
            'rank' => $rank,
            'lastPredictions' => $lastPredictions,
            'groups' => $groups,
        ]);
    }

    public function update(User $user)
    {
        abort_if($user->id === Auth::id(), 403);

        $validateData = request()->validate([
            'role' => 'required|in:user,admin',
        ]);

        $user->update($validateData);

        return back();
    }

    public function destroy(User $user)
    {
        abort_if($user->id === Auth::id(), 403);
        $user->delete();

        return back();
    }
}
