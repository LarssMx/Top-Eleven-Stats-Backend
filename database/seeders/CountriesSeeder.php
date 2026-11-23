<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Country;

class CountriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = [
            "México","Argentina","Brasil","Colombia","España","Alemania","Suiza","Inglaterra","Bélgica","Francia",
            "Portugal","Noruega","Costa Rica","Uruguay","Italia","Estados Unidos","Canadá","Chile","Perú","Ecuador",
            "Paraguay","Bolivia","Venezuela","Panamá","Guatemala","Honduras","El Salvador","Nicaragua","Cuba",
            "República Dominicana","Puerto Rico","Jamaica","Haití","Islandia","Irlanda","Escocia","Suecia","Finlandia",
            "Dinamarca","Países Bajos","Luxemburgo","Polonia","República Checa","Eslovaquia","Hungría","Austria",
            "Rumania","Bulgaria","Grecia","Turquía","Rusia","Ucrania","China","Japón","Corea del Sur","Corea del Norte",
            "India","Pakistán","Bangladesh","Indonesia","Tailandia","Vietnam","Filipinas","Malasia","Singapur",
            "Australia","Nueva Zelanda","Sudáfrica","Egipto","Marruecos","Argelia","Túnez","Nigeria","Kenia",
            "Arabia Saudita","Emiratos Árabes Unidos","Israel","Irán","Irak","Qatar","Kuwait"
        ];

        foreach ($countries as $country) {
            Country::firstOrCreate([
                'name' => $country
            ]);
        }
    }
}
