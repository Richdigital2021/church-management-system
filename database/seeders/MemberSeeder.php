<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'first_name' => 'John',
                'last_name' => 'Anderson',
                'email' => 'john.anderson@email.com',
                'phone' => '(555) 123-4567',
                'gender' => 'male',
                'date_of_birth' => '1985-03-15',
                'ministry_id' => 1,
                'address' => '123 Main St, City, State 12345',
            ],
            [
                'first_name' => 'Mary',
                'last_name' => 'Thompson',
                'email' => 'mary.thompson@email.com',
                'phone' => '(555) 234-5678',
                'gender' => 'female',
                'date_of_birth' => '1990-07-22',
                'ministry_id' => 2,
                'address' => '456 Oak Ave, City, State 12345',
            ],
            [
                'first_name' => 'James',
                'last_name' => 'Wilson',
                'email' => 'james.wilson@email.com',
                'phone' => '(555) 345-6789',
                'gender' => 'male',
                'date_of_birth' => '1992-11-08',
                'ministry_id' => 3,
                'address' => '789 Pine Rd, City, State 12345',
            ],
            [
                'first_name' => 'Patricia',
                'last_name' => 'Garcia',
                'email' => 'patricia.garcia@email.com',
                'phone' => '(555) 456-7890',
                'gender' => 'female',
                'date_of_birth' => '1988-05-30',
                'ministry_id' => 4,
                'address' => '321 Elm St, City, State 12345',
            ],
            [
                'first_name' => 'Robert',
                'last_name' => 'Lee',
                'email' => 'robert.lee@email.com',
                'phone' => '(555) 567-8901',
                'gender' => 'male',
                'date_of_birth' => '1982-09-18',
                'ministry_id' => 5,
                'address' => '654 Maple Dr, City, State 12345',
            ],
            [
                'first_name' => 'Linda',
                'last_name' => 'White',
                'email' => 'linda.white@email.com',
                'phone' => '(555) 678-9012',
                'gender' => 'female',
                'date_of_birth' => '1991-02-14',
                'ministry_id' => 1,
                'address' => '987 Cedar Ln, City, State 12345',
            ],
            [
                'first_name' => 'Charles',
                'last_name' => 'Taylor',
                'email' => 'charles.taylor@email.com',
                'phone' => '(555) 789-0123',
                'gender' => 'male',
                'date_of_birth' => '1987-08-25',
                'ministry_id' => 2,
                'address' => '147 Birch Ave, City, State 12345',
            ],
            [
                'first_name' => 'Barbara',
                'last_name' => 'Hall',
                'email' => 'barbara.hall@email.com',
                'phone' => '(555) 890-1234',
                'gender' => 'female',
                'date_of_birth' => '1989-12-03',
                'ministry_id' => 3,
                'address' => '258 Spruce St, City, State 12345',
            ],
        ];

        foreach ($members as $member) {
            Member::create($member);
        }
    }
}
