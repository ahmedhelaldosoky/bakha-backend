<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packages = [
            [
                'name_ar' => 'باقة البرونزية',
                'name_en' => 'Bronze Package',
                'description_ar' => 'باقة أساسية للاستخدام المنزلي',
                'description_en' => 'Basic package for home use',
                'price' => 100.00,
                'duration_days' => 30,
                'download_speed' => '10M',
                'upload_speed' => '5M',
                'data_limit' => null, // Unlimited
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name_ar' => 'باقة الفضية',
                'name_en' => 'Silver Package',
                'description_ar' => 'باقة متوسطة للاستخدام العائلي',
                'description_en' => 'Medium package for family use',
                'price' => 200.00,
                'duration_days' => 30,
                'download_speed' => '20M',
                'upload_speed' => '10M',
                'data_limit' => null,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name_ar' => 'باقة الذهبية',
                'name_en' => 'Gold Package',
                'description_ar' => 'باقة متقدمة للاستخدام المكثف',
                'description_en' => 'Advanced package for heavy use',
                'price' => 350.00,
                'duration_days' => 30,
                'download_speed' => '50M',
                'upload_speed' => '25M',
                'data_limit' => null,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name_ar' => 'باقة البلاتينية',
                'name_en' => 'Platinum Package',
                'description_ar' => 'باقة مميزة بسرعات عالية جداً',
                'description_en' => 'Premium package with very high speeds',
                'price' => 500.00,
                'duration_days' => 30,
                'download_speed' => '100M',
                'upload_speed' => '50M',
                'data_limit' => null,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name_ar' => 'باقة تجريبية',
                'name_en' => 'Trial Package',
                'description_ar' => 'باقة تجريبية لمدة 7 أيام',
                'description_en' => 'Trial package for 7 days',
                'price' => 20.00,
                'duration_days' => 7,
                'download_speed' => '5M',
                'upload_speed' => '2M',
                'data_limit' => 50 * 1024, // 50 GB
                'is_active' => true,
                'sort_order' => 0,
            ],
        ];

        foreach ($packages as $package) {
            Package::create($package);
        }
    }
}
