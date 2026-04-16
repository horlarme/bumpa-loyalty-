<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            [
                'name' => 'First Step',
                'description' => 'Take your first step into the journey',
            ],
            [
                'name' => 'Achiever',
                'description' => 'Start achieving your goals',
            ],
            [
                'name' => 'Badge Collector',
                'description' => 'Collect multiple badges',
            ],
            [
                'name' => 'Speedster',
                'description' => 'Progress quickly through challenges',
            ],
            [
                'name' => 'Champion',
                'description' => 'Reach the pinnacle of achievement',
            ],
        ];

        Badge::upsert($badges, ['name'], ['description']);
    }
}
