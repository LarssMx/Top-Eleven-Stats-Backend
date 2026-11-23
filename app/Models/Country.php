<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Player;

class Country extends Model
{
    use HasFactory;

    // Correcto: es $table, no $players
    protected $table = 'countries'; 

    protected $fillable = [
        // 'id', NO ES NECESARO DEJARLO AQUI YA QUE ES AUTO_INCREMENT
        'name',
    ];


    public function players()
    {
        // CON ESTO DEFINIMOS QUE UN PAIS PUEDE TENER MUCHOS JUGADORES
        // Laravel buscará automáticamente 'country_id' en players 
        // y lo comparará con 'id' en countries.
        return $this->hasMany(Player::class);
    }
}
