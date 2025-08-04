<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use App\Models\Team;

class TaskTableSeeder extends Seeder
{
    /**
     * Seed the tasks table with random data.
     *
     * @return void
     */

    public function run(): void
    {
        $statuses = ['todo', 'in-progress', 'review', 'done'];
        $projects = \App\Models\Project::all();
        $users = \App\Models\User::all();
        $teams = \App\Models\Team::all();

        foreach ($projects as $project) {
            for ($i = 1; $i <= rand(5, 10); $i++) {
                $creator = $users->random();
                $assignee = $users->random();
                $task = Task::create([
                    'project_id' => $project->id,
                    'title' => 'Task ' . $i . ' for ' . $project->name,
                    'description' => 'Auto-generated task',
                    'status' => $statuses[array_rand($statuses)],
                    'priority' => 'medium',
                    'due_date' => now()->addDays(rand(7, 20)),
                    'main_assignee_id' => $assignee->id,
                    'created_by' => $creator->id,
                ]);
                $task->users()->attach($users->random(rand(2, 4))->pluck('id')->mapWithKeys(fn($id) => [$id => ['role' => 'collaborator', 'added_by' => $creator->id]]));
                $task->teams()->attach($teams->random(rand(1, 2))->pluck('id'));
            }
        }
    }
}
