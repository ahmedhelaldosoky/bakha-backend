<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subscriber;
use App\Models\Package;
use Carbon\Carbon;

class SubscriberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packages = Package::all();

        if ($packages->isEmpty()) {
            return;
        }

        $subscribers = [
            [
                'username' => 'user001',
                'password' => 'pass001',
                'full_name' => 'محمد أحمد',
                'phone' => '01012345678',
                'email' => 'mohamed@example.com',
                'address' => 'القاهرة - مصر الجديدة',
                'national_id' => '12345678901234',
                'package_id' => $packages->random()->id,
                'start_date' => Carbon::now()->subDays(10),
                'end_date' => Carbon::now()->addDays(20),
                'status' => 'active',
                'created_by' => 1,
            ],
            [
                'username' => 'user002',
                'password' => 'pass002',
                'full_name' => 'أحمد محمود',
                'phone' => '01112345678',
                'email' => 'ahmed@example.com',
                'address' => 'الجيزة - الدقي',
                'national_id' => '12345678901235',
                'package_id' => $packages->random()->id,
                'start_date' => Carbon::now()->subDays(25),
                'end_date' => Carbon::now()->addDays(5),
                'status' => 'active',
                'created_by' => 1,
            ],
            [
                'username' => 'user003',
                'password' => 'pass003',
                'full_name' => 'سارة خالد',
                'phone' => '01212345678',
                'email' => 'sara@example.com',
                'address' => 'الإسكندرية - سموحة',
                'national_id' => '12345678901236',
                'package_id' => $packages->random()->id,
                'start_date' => Carbon::now()->subDays(35),
                'end_date' => Carbon::now()->subDays(5),
                'status' => 'expired',
                'created_by' => 1,
            ],
            [
                'username' => 'user004',
                'password' => 'pass004',
                'full_name' => 'علي حسن',
                'phone' => '01512345678',
                'email' => 'ali@example.com',
                'address' => 'القاهرة - مدينة نصر',
                'national_id' => '12345678901237',
                'package_id' => $packages->random()->id,
                'start_date' => null,
                'end_date' => null,
                'status' => 'pending',
                'created_by' => 1,
            ],
            [
                'username' => 'user005',
                'password' => 'pass005',
                'full_name' => 'فاطمة عبدالله',
                'phone' => '01012345679',
                'email' => 'fatma@example.com',
                'address' => 'الجيزة - المهندسين',
                'national_id' => '12345678901238',
                'package_id' => $packages->random()->id,
                'start_date' => Carbon::now()->subDays(20),
                'end_date' => Carbon::now()->addDays(10),
                'status' => 'suspended',
                'created_by' => 1,
            ],
        ];

        foreach ($subscribers as $subscriber) {
            $sub = Subscriber::create($subscriber);

            // Activate RADIUS entries for active subscribers
            if ($sub->status === 'active') {
                $sub->createRadiusEntries();
            }
        }
    }
}
