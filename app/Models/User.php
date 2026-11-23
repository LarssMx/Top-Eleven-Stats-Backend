<?php

namespace App\Models;

// HasFactory siempre se usa
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Authenticatable solo en modelos que inician sesion
use Illuminate\Foundation\Auth\User as Authenticatable;
// HasApiTokens solo en modelos para generar tokens de autenticación con Sanctum
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory;

    // para que sirve $table? definimos a que tabla deben ir los registros que creamos
    // desde front o con los factories
    protected $table = 'users';

    // Campos obligatorios
    protected $fillable = [
        'full_name',
        'email',
        'password',
        'nickname',
        'country_id',
    ];

    protected $hidden = [
        'password',
    ];

    public function club()
    {
        return $this->hasOne(Club::class, 'user_id', 'id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}