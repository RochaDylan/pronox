<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use Inertia\Inertia;

class GroupController extends Controller
{
    public function index()
    {
        $query = Group::with('competition', 'creator')->withCount('users')->orderByDesc('created_at');
        $search = request()->query('search');
        $status = request()->query('status', 'all');

        $filters = [
            'all' => fn ($query) => $query,
            'public' => fn ($query) => $query->where('visibility', 'public'),
            'private' => fn ($query) => $query->where('visibility', 'private'),
        ];

        $applyFilter = $filters[$status] ?? $filters['all'];
        $applyFilter($query);

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        return Inertia::render('Admin/Groups', [
            'groups' => $query->get(),
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function show(Group $group)
    {
        $group->load(['competition', 'creator', 'users' => fn ($query) => $query->orderByPivot('points', 'desc')]);

        $totalPoints = $group->users->sum('pivot.points');

        return Inertia::render('Admin/GroupDetail', [
            'group' => $group,
            'totalPoints' => $totalPoints,
        ]);
    }

    public function destroy(Group $group)
    {
        $group->delete();

        return back();
    }
}
