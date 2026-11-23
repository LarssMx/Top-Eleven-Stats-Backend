<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'full_name' => 'alan esquivel',
            'email' => 'alan@topes.com.mx',
            'password' => Hash::make('zers91esq'),
            'nickname' => 'LarssMx',
            'country_id' => 1,
        ]);

        User::create([
            'full_name' => 'admin',
            'email' => 'admin@topes.com.mx',
            'password' => Hash::make('admintopes'),
            'nickname' => 'admin',
            'country_id' => 1,
        ]);
    }
}