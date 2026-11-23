<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Club extends Model
{
    /** @use HasFactory<\Database\Factories\ClubFactory> */
    use HasFactory;

    protected $table = 'clubs';

    // Campos obligatorios
    protected $fillable = [
        'user_id',
        'image_path',
        'name_club',
        'founding_date',
        'country_id',
        'leagues',
        'elite_league',
        'golden_league',
        'cups',
        'super_cups',
    ];

    // Para convertir automáticamente el campo founding_date a una instancia de Carbon
    protected $casts = [
        'founding_date' => 'date',
    ];

    // Valores por defecto para los campos
    protected $attributes = [
        'image_path' => '',
    ];

    /**
     * Relación: Un Club pertenece a un Usuario (Top Eleven Admin)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Relación: Un Club tiene muchos Jugadores
     */
    public function players()
    {
        // La FK en la tabla players es 'club_id' y la PK aquí es 'id'
        return $this->hasMany(Player::class, 'club_id', 'id');
    }
}
