<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Account
        User::updateOrCreate(
            ['email' => 'admin@67garage.id'],
            [
                'name'     => 'Admin 67 Garage',
                'email'    => 'admin@67garage.id',
                'password' => Hash::make('Admin@67Garage'),
                'role'     => 'admin',
                'phone'    => '081234567890',
                'address'  => 'Jl. Otomotif Raya No. 67, Bandung',
            ]
        );

        // Demo User Account
        User::updateOrCreate(
            ['email' => 'user@67garage.id'],
            [
                'name'     => 'Pelanggan Demo',
                'email'    => 'user@67garage.id',
                'password' => Hash::make('User@67Garage'),
                'role'     => 'user',
                'phone'    => '089876543210',
                'address'  => 'Jl. Merdeka No. 10, Bandung',
            ]
        );
    }
}
