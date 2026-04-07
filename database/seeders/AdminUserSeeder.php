<?php

namespace Database\Seeders;

use App\Models\AdminUser;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            AdminUser::factory()->create(
                [
                'name' => 'Admin',
                'email' => 'admin@brainvire.com',
                'is_super_admin' => 1,
                ]
            );
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
