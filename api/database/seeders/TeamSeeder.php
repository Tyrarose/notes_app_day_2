<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Note;
use App\Models\Team;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);

        $teamData = [
            ['name' => 'Blue Team', 'email' => 'jackie@example.com', 'user_name' => 'Jackie'],
            ['name' => 'Red Team', 'email' => 'john@example.com', 'user_name' => 'John'],
            ['name' => 'Green Team', 'email' => 'borer@example.com', 'user_name' => 'Borer'],
            ['name' => 'Yellow Team', 'email' => 'aiden@example.com', 'user_name' => 'Aiden'],
        ];

        foreach ($teamData as $data) {
            // Create the team_admin
            $team_admin = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['user_name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'remember_token' => \Illuminate\Support\Str::random(10),
                ]
            );

            if ($team_admin->email === 'jackie@example.com') {
                setPermissionsTeamId(null);
                $team_admin->assignRole($superAdminRole);
            }

            // Create the Team
            $team = Team::firstOrCreate(
                ['name' => $data['name']],
                ['team_admin' => $team_admin->id]
            );

            // Link team_admin to Team (avoid duplicates)
            if (!$team_admin->teams()->where('team_id', $team->id)->exists()) {
                $team_admin->teams()->attach($team);
            }

            // Set Spatie Context and Assign Admin Role
            setPermissionsTeamId($team->id);
            $team_admin->assignRole('admin');

            // Create Team Members
            $existingMemberCount = $team->users()->where('user_id', '!=', $team_admin->id)->count();

            if ($existingMemberCount < 2) {
                $members = User::factory()->count(2 - $existingMemberCount)->create();

                foreach ($members as $member) {
                    $team->users()->attach($member);
                }

                // Assign roles with team context set
                if (isset($members[0])) {
                    $members[0]->roles()->detach();
                    $members[0]->assignRole('editor');
                }
                if (isset($members[1])) {
                    $members[1]->roles()->detach();
                    $members[1]->assignRole('viewer');
                }
            }

            setPermissionsTeamId(null);
        }
    }
}
