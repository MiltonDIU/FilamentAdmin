<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\TaskNote;
use App\Models\User;

class TaskNoteTableSeeder extends Seeder
{
    public function run(): void
    {
        $tasks = Task::inRandomOrder()->take(20)->get();
        $users = User::all();

        foreach ($tasks as $task) {
            TaskNote::create([
                'task_id' => $task->id,
                'user_id' => $users->random()->id,
                'note' => 'Note on task ' . $task->title,
            ]);
        }
    }
}
