<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title' => 'Sunday Morning Service',
                'description' => 'Join us for inspiring worship, relevant teaching, and warm community every Sunday morning.',
                'event_date' => now()->addDays(2),
                'event_time' => '09:00:00',
                'location' => 'Main Sanctuary',
            ],
            [
                'title' => 'Community BBQ',
                'description' => 'Join us for our annual community barbecue! Bring your family and friends for food, games, and fellowship.',
                'event_date' => now()->addDays(14),
                'event_time' => '16:00:00',
                'location' => 'Church Grounds',
            ],
            [
                'title' => 'Summer Youth Camp',
                'description' => 'Middle and high school students won\'t want to miss our exciting summer camp experience with worship, games, and spiritual growth.',
                'event_date' => now()->addDays(21),
                'event_time' => '09:00:00',
                'location' => 'Mountain View Camp',
            ],
            [
                'title' => 'Women\'s Bible Study',
                'description' => 'Join our women\'s group for a transformative study through the book of James. All women welcome!',
                'event_date' => now()->addDays(7),
                'event_time' => '09:30:00',
                'location' => 'Church Fellowship Hall',
            ],
            [
                'title' => 'Men\'s Breakfast',
                'description' => 'Men of all ages gather for breakfast, fellowship, and practical discussion about faith and life.',
                'event_date' => now()->addDays(10),
                'event_time' => '08:00:00',
                'location' => 'Church Fellowship Hall',
            ],
            [
                'title' => 'Prayer Meeting',
                'description' => 'Join us for a time of corporate prayer as we seek God together and intercede for our church and community.',
                'event_date' => now()->subDays(5),
                'event_time' => '19:00:00',
                'location' => 'Prayer Room',
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }
    }
}
