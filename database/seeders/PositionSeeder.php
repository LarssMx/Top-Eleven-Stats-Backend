<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $positions = [
            'GK', 'DC', 'DL', 'DR', 'DMC', 'MR', 
            'MC', 'ML', 'AMR', 'AMC', 'AML', 'ST'
        ];

        foreach ($positions as $pos) {
            Position::create(['name' => $pos]);
        }
    }
}
