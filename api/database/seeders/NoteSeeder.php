<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Models\Team;
use Illuminate\Database\Seeder;

class NoteSeeder extends Seeder
{
    public function run(): void
    {
        $teams = Team::all();

        foreach ($teams as $team) {
            setPermissionsTeamId($team->id);

            $eligibleUsers = $team->users()
                ->whereHas('roles', function ($q) {
                    $q->whereIn('name', ['admin', 'editor']);
                })->get();

            foreach ($eligibleUsers as $user) {
                $roleName = $user->hasRole('admin') ? 'Admin' : 'Editor';

                // Loop 3 times to create 3 notes per user
                for ($i = 1; $i <= 3; $i++) {
                    Note::create([
                        'title'   => "Note #{$i} from {$user->name} ({$roleName} of {$team->name})",
                        'content' => fake()->words(3, true),
                        'user_id' => $user->id,
                        'team_id' => $team->id,
                    ]);
                }
            }
        }
    }
}
