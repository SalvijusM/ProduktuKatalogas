<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@admin.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name'     => 'Jonas Jonaitis',
            'email'    => 'jonas@test.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name'     => 'Petras Petraitis',
            'email'    => 'petras@test.com',
            'password' => Hash::make('password'),
        ]);
    }
}
