<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Player;

class Position extends Model
{
    use HasFactory;

    // Correcto: es $table, no $players
    protected $table = 'positions'; 

    protected $fillable = [
        // 'id', NO ES NECESARO DEJARLO AQUI YA QUE ES AUTO_INCREMENT
        'name',
    ];

    public function players()
    {
        return $this->belongsToMany(Player::class);
    }
}
