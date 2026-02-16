<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Task::factory()->count(3)->create();
        $tasks = [
            ['title' => 'Helyszín foglalás'],
            ['title' => 'Egyeztetés',
             'description' => 'Igazgatóval megbeszélés',
             'status' => 'folyamatban']
        ];
        foreach($tasks as $task)
        {
            Task::create($task);
        }
    }
}
