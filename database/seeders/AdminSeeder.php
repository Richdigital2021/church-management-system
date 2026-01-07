<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'name' => 'Church Admin',
            'email' => 'admin@church.com',
            'password' => Hash::make('password'),
        ]);
    }
}
