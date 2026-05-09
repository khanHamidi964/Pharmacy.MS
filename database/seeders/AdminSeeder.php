<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $user = User::create([  
            "name"=> "khan",
            "email"=> "khan@gmail.com",
            "password"=> bcrypt("khan12345"),
            "profile"=> "default.png",
            
            ]);
    }
}
