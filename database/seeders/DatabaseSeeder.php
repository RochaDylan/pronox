<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Game;
use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Prediction;
use App\Services\PointsService;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(PointsService $points): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@pronox.com',
            'password' => bcrypt('admin'),
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Dylan',
            'email' => 'dylan@pronox.com',
            'password' => bcrypt('dylan'),
            'role' => 'user',
            'points' => 0,
        ]);

        User::factory(5)->create();


        Artisan::call('games:sync');
        Group::factory(5)->create()->each(function ($group) {
            $users = User::inRandomOrder()->take(rand(2, 5))->get();
            foreach ($users as $user) {
                GroupUser::create([
                    'group_id' => $group->id,
                    'user_id' => $user->id,
                    'role' => 'member',
                    'points' => 0,
                    'joined_at' => now(),
                ]);
            }
        });

        $players = User::where('role', 'user')->get();
        $finishedGames = Game::where('status', 'finished')->latest('kickoff_at')->take(10)->get();

        foreach ($finishedGames as $game) {
            foreach ($players as $player) {
                Prediction::factory()->create([
                    'user_id' => $player->id,
                    'game_id' => $game->id,
                ]);
            }

            $points->recalculate($game);
        }
    }
}
