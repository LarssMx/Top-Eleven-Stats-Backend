<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    // Listar usuarios
    public function index()
    {
        //
        $user = User::all();
        return response()->json($user);
    }

    // Crear usuario
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:4',
            'nickname' => 'nullable|string|max:255',
            'country_id' => 'nullable|integer|exists:countries,id',
        ]);

        $user = User::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'nickname' => $validated['nickname'] ?? null,
            'country' => $validated['country'] ?? null,
        ]);

        // Ocultar el campo password
        $user->makeHidden('password');

        return response()->json([
            'code' => 200,
            'message' => 'El usuario se creó de manera correcta',
            'data' => $user,
        ], 200);
    }

    // Mostrar un usuario
    public function show($id)
    {
        $user = User::findOrFail($id);
        $user->makeHidden('password');
        return response()->json($user);
    }

    // Actualizar usuario
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'full_name' => 'sometimes|string|max:255',
            'nickname' => 'sometimes|string|max:255',
            'country_id' => 'sometimes|nullable|integer|exists:countries,id',
            'email' => 'sometimes|string|email|unique:users,email,' . $id,
            'password' => 'sometimes|string|min:4',
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        // Ocultar el campo password
        $user->makeHidden('password');

        return response()->json([
            'code' => 200,
            'message' => 'El usuario se actualizó de manera correcta',
            'data' => $user,
        ], 200);
    }

    // Eliminar usuario
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user) {
            $user->delete();
            return response()->json([
                'code' => 200,
                'message' => 'El usuario se eliminó de manera correcta',
            ], 200);
        } else {
            return response()->json([
                'code' => 404,
                'message' => 'Usuario no encontrado',
            ], 404);
        }
    }

    // Iniciar sesión
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'code' => 401,
                'message' => 'Credenciales inválidas',
            ], 401);
        }

        // Generar token
        $token = $user->createToken('API Token')->plainTextToken;

        // Ocultar el campo password
        $user->makeHidden('password');

        return response()->json([
            'code' => 200,
            'message' => 'Inicio de sesión exitoso',
            'session' => $user,
            'token' => $token,
        ], 200);
    }
}
