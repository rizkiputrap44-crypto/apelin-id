<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
   public function run(): void
{
    User::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'username' => 'rizki',
        'password' => Hash::make('putra'),
    ]
);

    }
}
