<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use Inertia\Inertia;

class CompetitionController extends Controller
{
    public function index()
    {

        $competitions = Competition::withCount('games')->orderBy('name')->get();

        return Inertia::render('Admin/Competitions', [
            'competitions' => $competitions,
        ]);
    }
}
