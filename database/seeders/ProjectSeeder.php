<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::updateOrCreate(['name' => 'Project'],[
            'description' => 'This is First Project Created!',
            'image' => 'Project Image', 
            'link' => 'Project Link', 
            'category_id' => 1, 
        ]);
    }
}
