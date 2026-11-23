<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            // Foreign key para relacionar con clubs
            $table->unsignedBigInteger('club_id');
            $table->foreign('club_id')
                ->references('id')
                ->on('clubs')
                ->onDelete('cascade');
            $table->string('name');
            $table->string('last_name');
            $table->unsignedInteger('age');
            // Foreign key para relacionar con countries
            $table->unsignedBigInteger('country_id'); 
            $table->foreign('country_id')
                ->references('id')         // Columna que relaciona en la tabla de países (normalmente es 'id')
                ->on('countries')          // El nombre de la tabla de países
                ->onDelete('cascade');     // Si se borra el país, ¿qué pasa con el jugador?
            // $table->string('positions'); // Ya no es necesario porque ahora tenemos una tabla pivote para las posiciones
            $table->unsignedInteger('total_matches');
            $table->unsignedInteger('total_goals');
            $table->unsignedInteger('total_assists');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
