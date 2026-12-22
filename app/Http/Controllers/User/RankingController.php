<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\User;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class RankingController extends Controller
{
    public function index()
    {
        $user = User::findOrFail(Auth::id());
        $users = User::where('role', '!=', 'admin')->orderByDesc('points')->select(['id', 'name', 'points'])->withCount(['predictions as exactScore' => fn($query) => $query->where('points', 10)])->get();

        $rankTab = request()->query('tab', 'world');

        $groupsOfUser = $user->groups()->with('competition')->withCount('users')->get()->each(fn($group) => $group->position = $group->rank($group->pivot->points));

        return Inertia::render('User/Ranking', [
            'users' => $users,
            'stats' => $user->stats(),
            'groupsOfUser' => $groupsOfUser,
            'rankTab' => $rankTab,
        ]);
    }


    public function show(Group $group)
    {
        $user = User::findOrFail(Auth::id());
        abort_if(! $group->users()->where('user_id', $user->id)->exists(), 403);

        $members = $group->users()->orderByPivot('points', 'desc')->withCount(['predictions as exactScore' => fn($query) => $query->where('points', 10)])->get();
        $myself = $members->firstWhere('id', $user->id);

        $rank = $group->rank($myself->pivot->points);

        $group->load('competition');

        return Inertia::render('User/GroupRanking', [
            'group' => $group,
            'members' => $members,
            'rank' => $rank,
        ]);
    }
}
