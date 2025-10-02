<?php

namespace Database\Seeders;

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

    }
}
