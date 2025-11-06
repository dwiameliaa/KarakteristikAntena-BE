<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'user',
            'email' => 'user@example.com',
            'password' => bcrypt('user12345'),
        ]);

        User::create([
            'name' => 'Mia',
            'email' => 'mia@example.com',
            'password' => bcrypt('mia12345'),
        ]);
    }
}
