<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Player;

class PlayerController extends Controller
{
    //
    public function index()
    {
        $players = Player::all();
        return response()->json($players);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'club_id' => 'required|integer|exists:clubs,id',
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'age' => 'required|integer|min:0',
            'country_id' => 'required|integer|exists:countries,id',
            'positions' => 'required|array|max:3', // Validamos que sea un array de máx 3
            'positions.*' => 'exists:positions,id', // Cada ID debe existir
            'total_matches' => 'required|integer|min:0',
            'total_goals' => 'required|integer|min:0',
            'total_assists' => 'required|integer|min:0',
        ]);

        // 1. Creamos al jugador
        $player = Player::create($validated);

        // 2. Asociamos las posiciones en la tabla pivote
        $player->positions()->sync($request->positions);

        return response()->json([
            'code' => 200,
            'message' => 'El jugador se creó de manera correcta',
            'data' => $player,
        ], 200);
    }

    public function show($id)
    {
        $player = Player::find($id);
        return response()->json($player);
    }

    public function update(Request $request, $id)
    {
        // 1. Usar findOrFail para que si el ID no existe, mande un 404 automáticamente
        $player = Player::findOrFail($id);

        $validated = $request->validate([
            'club_id' => 'sometimes|integer|exists:clubs,id',
            'name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'age' => 'sometimes|integer|min:0',
            'country_id' => 'sometimes|integer|exists:countries,id',
            'positions' => 'sometimes|array|max:3',
            'positions.*' => 'exists:positions,id',
            'total_matches' => 'sometimes|integer|min:0',
            'total_goals' => 'sometimes|integer|min:0',
            'total_assists' => 'sometimes|integer|min:0',
        ]);

        // 2. Actualizamos los campos básicos
        $player->update($validated);

        // 3. ACTUALIZACIÓN CRÍTICA: Solo sincronizar si el usuario envió posiciones
        if ($request->has('positions')) {
            $player->positions()->sync($request->positions);
        }

        return response()->json([
            'code' => 200,
            'message' => 'El jugador se actualizó de manera correcta',
            'data' => $player,
        ], 200);
    }

    public function destroy($id)
    {
        $player = Player::find($id);
        if ($player) {
            $player->delete();
            return response()->json([
                'code' => 200,
                'message' => 'El jugador se eliminó de manera correcta',
            ], 200);
        } else {
            return response()->json([
                'code' => 404,
                'message' => 'Jugador no encontrado',
            ], 404);
        }
    }

    public function getPlayerPosition(Request $request)
    {
        $query = Player::query();

        // Si el usuario manda un parámetro ?position=DC en la URL
        if ($request->has('position')) {
            $query->whereHas('positions', function($q) use ($request) {
                $q->where('name', $request->position);
            });
        }

        return response()->json($query->with('positions')->get());
    }
}
