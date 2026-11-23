<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Club;

class ClubSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $countryId = Country::where('name', 'Mexico')->first()->id;
        //
        Club::create([
            'user_id' => 1,
            'image_path' => null,
            'name_club' => 'Chivas',
            'founding_date' => '1950-05-08',
            'country_id' => $countryId,
            'leagues' => 20,
            'elite_league' => 3,
            'golden_league' => 1,
            'cups' => 12,
            'super_cups' => 5,
        ]);
    }
}
