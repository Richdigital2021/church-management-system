<?php

namespace Database\Seeders;

use App\Models\Ministry;
use Illuminate\Database\Seeder;

class MinistrySeeder extends Seeder
{
    public function run(): void
    {
        $ministries = [
            [
                'name' => 'Worship Ministry',
                'leader_name' => 'David Johnson',
                'description' => 'Leading the congregation in meaningful worship experiences through music and praise.',
            ],
            [
                'name' => 'Children\'s Ministry',
                'leader_name' => 'Sarah Williams',
                'description' => 'Providing spiritual education and activities for children from nursery to 5th grade.',
            ],
            [
                'name' => 'Youth Ministry',
                'leader_name' => 'Michael Brown',
                'description' => 'Mentoring and guiding middle and high school students in their faith journey.',
            ],
            [
                'name' => 'Small Groups',
                'leader_name' => 'Jennifer Davis',
                'description' => 'Facilitating small group gatherings for fellowship, Bible study, and prayer.',
            ],
            [
                'name' => 'Outreach Ministry',
                'leader_name' => 'Robert Martinez',
                'description' => 'Serving our local community through various outreach programs and events.',
            ],
        ];

        foreach ($ministries as $ministry) {
            Ministry::create($ministry);
        }
    }
}
