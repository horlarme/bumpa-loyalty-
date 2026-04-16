<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Seeder;

class AchievementsSeeder extends Seeder
{
    public function run(): void
    {

        $achievements = [
            [
                'name' => 'Bronze',
                'badges' => 1,
                'description' => 'Earn your first badge',
            ],
            [
                'name' => 'Silver',
                'badges' => 3,
                'description' => 'Earn 3 badges',
            ],
            [
                'name' => 'Gold',
                'badges' => 5,
                'description' => 'Earn all 5 badges',
            ],
        ];

        Achievement::upsert($achievements, ['name'], ['description', 'badges']);
    }
}
