<?php

namespace Database\Seeders;

use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            SettingSeeder::class,
            SkillSeeder::class,
            Subscriber::class,
            CounterSeeder::class,
            ServiceSeeder::class,
            MessageSeeder::class,
            CategorySeeder::class,
            ProjectSeeder::class,
        ]);
    }
}
