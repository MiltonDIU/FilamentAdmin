<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;
use App\Models\User;

class TeamTableSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['Developer', 'Project Manager', 'Designer', 'Analyst', 'Tester', 'Client'];
        $users = \App\Models\User::all();

        foreach ($roles as $role) {
            $team = Team::create([
                'name' => $role . ' Team',
                'created_by' => $users->random()->id,
            ]);
            $team->users()->attach($users->random(rand(3, 6))->pluck('id'));
        }
    }
}
