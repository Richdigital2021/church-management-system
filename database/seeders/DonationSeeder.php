<?php

namespace Database\Seeders;

use App\Models\Donation;
use Illuminate\Database\Seeder;

class DonationSeeder extends Seeder
{
    public function run(): void
    {
        $donations = [
            [
                'member_id' => 1,
                'amount' => 100.00,
                'donation_type' => 'Tithe',
                'donated_at' => now()->subDays(7),
            ],
            [
                'member_id' => 1,
                'amount' => 50.00,
                'donation_type' => 'Offering',
                'donated_at' => now()->subDays(7),
            ],
            [
                'member_id' => 2,
                'amount' => 200.00,
                'donation_type' => 'Tithe',
                'donated_at' => now()->subDays(7),
            ],
            [
                'member_id' => 3,
                'amount' => 75.00,
                'donation_type' => 'Offering',
                'donated_at' => now()->subDays(7),
            ],
            [
                'member_id' => 4,
                'amount' => 150.00,
                'donation_type' => 'Tithe',
                'donated_at' => now()->subDays(14),
            ],
            [
                'member_id' => 5,
                'amount' => 300.00,
                'donation_type' => 'Project',
                'donated_at' => now()->subDays(14),
            ],
            [
                'member_id' => 6,
                'amount' => 120.00,
                'donation_type' => 'Tithe',
                'donated_at' => now()->subDays(14),
            ],
            [
                'member_id' => 7,
                'amount' => 80.00,
                'donation_type' => 'Offering',
                'donated_at' => now()->subDays(21),
            ],
            [
                'member_id' => null,
                'amount' => 500.00,
                'donation_type' => 'Project',
                'donated_at' => now()->subDays(21),
            ],
            [
                'member_id' => 8,
                'amount' => 180.00,
                'donation_type' => 'Tithe',
                'donated_at' => now()->subDays(28),
            ],
            [
                'member_id' => 2,
                'amount' => 60.00,
                'donation_type' => 'Offering',
                'donated_at' => now()->subDays(35),
            ],
            [
                'member_id' => 3,
                'amount' => 250.00,
                'donation_type' => 'Project',
                'donated_at' => now()->subDays(42),
            ],
        ];

        foreach ($donations as $donation) {
            Donation::create($donation);
        }
    }
}
