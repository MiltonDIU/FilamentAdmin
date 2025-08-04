<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HelpRequest;
use App\Models\Task;
use App\Models\User;

class HelpRequestTableSeeder extends Seeder
{
    public function run(): void
    {
        $tasks = Task::inRandomOrder()->take(15)->get();
        $users = User::all();
        $statuses = ['pending', 'approved', 'declined'];

        foreach ($tasks as $task) {
            HelpRequest::create([
                'task_id' => $task->id,
                'requested_by' => $users->random()->id,
                'requested_to' => $users->random()->id,
                'reason' => 'Need help with ' . $task->title,
                'status' => $statuses[array_rand($statuses)],
            ]);
        }
    }
}
