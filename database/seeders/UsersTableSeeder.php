<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Admin',
                'phone' => '+380501112204',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('12345678'),
                'usertype' => 'admin', 
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'User',
                'phone' => '+380501112206',
                'email' => 'user@gmail.com',
                'password' => Hash::make('12345678'),
                'usertype' => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Фідря Андрій Ігорович',
                'phone' => '+380669800549',
                'email' => 'findhostcoupons@gmail.com',
                'password' => Hash::make('12345678'),
                'usertype' => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
