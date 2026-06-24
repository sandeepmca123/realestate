<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class BuyerSeeder extends Seeder
{
    public function run()
    {
        
        User::create([
            'name' => 'Aman',
            'email' => 'amanbuyer@gmail.com',
            'password' => Hash::make('123456'),
            'role_id' => 3
        ]);

        User::create([
            'name' => 'Rohit',
            'email' => 'rohitbuyer@gmail.com',
            'password' => Hash::make('123456'),
            'role_id' => 3
        ]);
    }
}