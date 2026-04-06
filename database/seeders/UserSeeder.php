<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Laythan LK',

            'email' => 'laythan@gmail.com',

            'password' => Hash::make('123456'),

            'alamat' => 'Bogor',

            'role' => 'user',
        ]);

        // USER 2

        User::create([
            'name' => 'admin',

            'email' => 'admin@gmail.com',

            'password' => Hash::make('123456'),

            'alamat' => 'Jakarta',

            'role' => 'admin',
        ]);

        // USER 3

        User::create([
            'name' => 'Siti Aisyah',

            'email' => 'siti@gmail.com',

            'password' => Hash::make('123456'),

            'alamat' => 'Bandung',

            'role' => 'user',
        ]);
    }
}
