<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::updateOrCreate(
            ['username' => 'yeremia'],
            [
                'name' => 'Yeremia Wijaya',
                'password' => Hash::make('adminyeremia'),
                'role' => Admin::ROLE_SUPERADMIN,
            ]
        );
    }
}
