<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'manuelsansoresg@gmail.com'],
            [
                'name' => 'Manuel',
                'password' => Hash::make('demot00txx!'),
            ]
        );
    }
}
