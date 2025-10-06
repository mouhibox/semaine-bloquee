<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\User;
use Illuminate\Database\Seeder;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // إنشاء حساب الإدارة إذا لم يكن موجودًا
        User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'حساب الادارة',
                'password' => bcrypt('password'),
            ]
        );

        Institution::firstOrCreate([
            'ministry' => 'وزارة التربية',
            'regional_delegation' => 'المندوبية الجهوية بأريانة',
            'city' => 'تونس',
            'institution_name' => 'المدرسة الإعدادية حي المهرجان',
            'director_name' => 'فتحي بن علي',
            'academic_year' => '2024 / 2025',
        ]);
    }
}
