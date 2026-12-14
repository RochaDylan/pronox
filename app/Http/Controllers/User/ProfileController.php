<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use App\Models\User;
use App\Models\Competition;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;


class ProfileController extends Controller
{
    public function index()
    {
        $user = User::findOrFail(Auth::id());
        $groupsCount = $user->groups()->count();

        $competitions = Competition::whereHas('predictions', fn($q) => $q->where('user_id', $user->id))->withSum(['predictions as points' => fn($query) => $query->where('user_id', $user->id)], 'points')->orderByDesc('points')->get();


        return Inertia::render('User/Profile', [
            'groupsCount' => $groupsCount,
            'stats' => $user->stats(),
            'competitions' => $competitions,
        ]);
    }

    public function edit()
    {
        $user = User::findOrFail(Auth::id());

        return Inertia::render('User/EditProfile', [
            'stats' => $user->stats(),
        ]);
    }

    public function update(Request $request)
    {
        $user = User::findOrFail(Auth::id());

        $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:20', Rule::unique(User::class)->ignore($user->id)],
        ]);

        $user->name = $request->name;

        $user->save();

        return redirect()->route('user.profile');
    }
}
