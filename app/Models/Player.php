<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Country;
use App\Models\Club;
use App\Models\Position;


class Player extends Model
{
    use HasFactory;

    // Correcto: es $table, no $players
    protected $table = 'players'; 

    protected $fillable = [
        'club_id',
        'name',
        'last_name',
        'age',
        'country_id',
        // 'position',
        'total_matches',
        'total_goals',
        'total_assists',
    ];


    /**
     * Relación: Un jugador pertenece a un club
     */
    public function club()
    {
        // Un jugador pertenece a un club
        return $this->belongsTo(Club::class, 'club_id', 'id');
    }

    /**
     * Relación: Un jugador pertenece a un país.
     */
    public function country()
    {
        // belongsTo(ModeloRelacionado, llave_foranea_en_esta_tabla, llave_primaria_en_otra_tabla)
        // belongsTo: Le dice a Laravel que Player es el "hijo" en la relación 
        // porque él es quien tiene el ID del país.
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    /**
     * Relación: Un jugador pertenece a una o varias posiciones.
     */
    public function positions()
    {
        return $this->belongsToMany(Position::class);
    }
}