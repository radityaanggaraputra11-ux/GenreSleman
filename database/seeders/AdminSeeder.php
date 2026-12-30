<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin_sleman'],
            [
                'name' => 'Admin Forum GenRe Sleman',
                'email' => null,
                'whatsapp' => '081200000000',
                'birth_date' => '2000-01-01',
                'address' => 'Kabupaten Sleman, DI Yogyakarta',
                'password' => Hash::make('AdminGenreSleman!2026'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );
    }
}