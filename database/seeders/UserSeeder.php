<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@bakhanet.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create moderator user
        User::create([
            'name' => 'Moderator',
            'email' => 'mod@bakhanet.com',
            'password' => Hash::make('mod123'),
            'role' => 'moderator',
            'is_active' => true,
        ]);
    }
}
