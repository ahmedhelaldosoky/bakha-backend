<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Nas;

class NasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $nasList = [
            [
                'nasname' => '192.168.1.1',
                'shortname' => 'Main-Router',
                'type' => 'cisco',
                'ports' => 1812,
                'secret' => 'testing123',
                'server' => null,
                'community' => 'public',
                'description' => 'Main office router',
                'is_active' => true,
            ],
            [
                'nasname' => '192.168.2.1',
                'shortname' => 'Branch-Router',
                'type' => 'mikrotik',
                'ports' => 1812,
                'secret' => 'testing123',
                'server' => null,
                'community' => 'public',
                'description' => 'Branch office router',
                'is_active' => true,
            ],
        ];

        foreach ($nasList as $nas) {
            Nas::create($nas);
        }
    }
}
