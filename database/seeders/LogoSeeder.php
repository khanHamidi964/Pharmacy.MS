<?php

namespace Database\Seeders;

use App\Models\LogoName;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LogoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      
        $user = LogoName::create([  
            "name"=> "Pharmacy.MS",
            "logo"=> "logo.jpg",
            ]);
    }
}
