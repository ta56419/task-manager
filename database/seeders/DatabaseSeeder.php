<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Task::create([
            'title' => 'Set up the project repository',
            'description' => 'Create the repository, add the README and push the first commit.',
            'status' => Task::STATUS_COMPLETED,
        ]);

        Task::create([
            'title' => 'Review open pull requests',
            'description' => null,
            'status' => Task::STATUS_PENDING,
        ]);

        Task::create([
            'title' => 'Prepare demo for Friday',
            'description' => "Show creating, editing and completing tasks.\nKeep it under ten minutes.",
            'status' => Task::STATUS_PENDING,
        ]);
    }
}
