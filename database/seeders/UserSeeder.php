<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'id'         => 1,
                'name'       => 'John Doe',
                'email'      => 'john@example.com',
                'password'   => Hash::make('password'),
                'role'       => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id'         => 2,
                'name'       => 'Jane Doe',
                'email'      => 'jane@example.com',
                'password'   => Hash::make('password'),
                'role'       => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id'         => 3,
                'name'       => 'Alice Smith',
                'email'      => 'alice@example.com',
                'password'   => Hash::make('password'),
                'role'       => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id'         => 4,
                'name'       => 'Bob Johnson',
                'email'      => 'bob@example.com',
                'password'   => Hash::make('password'),
                'role'       => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id'         => 5,
                'name'       => 'Charlie Brown',
                'email'      => 'charlie@example.com',
                'password'   => Hash::make('password'),
                'role'       => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}