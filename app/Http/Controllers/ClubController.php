<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Club;

class ClubController extends Controller
{
    // Listar clubs
    public function index()
    {
        $clubs = Club::all();
        return response()->json($clubs);
    }

    // Crear club
    public function store(Request $request)
    {
        // 1. Validamos todos los datos
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'name_club' => 'required|string|max:255',
            'founding_date' => 'required|date',
            'country_id' => 'required|integer|exists:countries,id',
            'leagues' => 'required|integer|min:0',
            'elite_league' => 'required|integer|min:0',
            'golden_league' => 'required|integer|min:0',
            'cups' => 'required|integer|min:0',
            'super_cups' => 'required|integer|min:0',
        ]);

        // 2. Verificamos si viene una imagen en la petición
        if ($request->hasFile('image_path')) {
            // Guardamos el archivo en 'storage/app/public/clubs'
            // Esto nos devuelve un string con la ruta, ej: 'clubs/xyZ123.png'
            $path = $request->file('image_path')->store('clubs', 'public');

            // Reemplazamos el objeto del archivo en el arreglo por la ruta de texto
            $validated['image_path'] = $path;
        }

        // 3. Creamos el club. 
        // Si subió imagen, guardará la ruta. Si no, guardará null (por tu regla nullable).
        $club = Club::create($validated);

        return response()->json([
            'code' => 200,
            'message' => 'El club se creó de manera correcta',
            'data' => $club,
        ], 200);
    }

    // Mostrar un club
    public function show($id)
    {
        $club = Club::find($id);
        return response()->json($club);
    }

    // Actualizar club
    public function update(Request $request, $id)
    {
        $club = Club::find($id);

        $validated = $request->validate([
            'user_id' => 'sometimes|integer|exists:users,id',
            'image_path' => 'sometimes|image|mimes:jpeg,png,jpg,webp|max:2048',
            'name_club' => 'sometimes|string|max:255',
            'founding_date' => 'sometimes|date',
            'country_id' => 'sometimes|integer|exists:countries,id',
            'leagues' => 'sometimes|integer|min:0',
            'elite_league' => 'sometimes|integer|min:0',
            'golden_league' => 'sometimes|integer|min:0',
            'cups' => 'sometimes|integer|min:0',
            'super_cups' => 'sometimes|integer|min:0',
        ]);

        // Guardamos la ruta de la imagen anterior antes de actualizar
        $oldImagePath = $club->image_path;

        if ($request->hasFile('image_path')) {
            $path = $request->file('image_path')->store('clubs', 'public');
            $validated['image_path'] = $path;
        }

        $club->update($validated);


        /*
        * Si el club tenía una imagen previa y se subió una nueva, eliminamos la anterior.
        * Solo eliminamos si la ruta anterior no es una URL (es decir, es un archivo local en storage).
        */
        if (
            isset($validated['image_path'])
            && $validated['image_path'] !== $oldImagePath
            && $oldImagePath
            && !filter_var($oldImagePath, FILTER_VALIDATE_URL)
        ) {
            // Eliminamos la imagen anterior del storage
            // para evitar duplicado de imagenes y ocupar espacio innecesario.
            Storage::disk('public')->delete($oldImagePath);
        }

        return response()->json([
            'code' => 200,
            'message' => 'El club se actualizó de manera correcta',
            'data' => $club,
        ], 200);
    }

    // Eliminar club
    public function destroy($id)
    {
        $club = Club::find($id);
        if ($club) {
            $club->delete();
            return response()->json([
                'code' => 200,
                'message' => 'El club se eliminó de manera correcta',
            ], 200);
        } else {
            return response()->json([
                'code' => 404,
                'message' => 'Club no encontrado',
            ], 404);
        }
    }
}
