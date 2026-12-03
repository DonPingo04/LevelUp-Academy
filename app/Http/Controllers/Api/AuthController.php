<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UsuarioResource;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = Usuario::query()
            ->where('username', $credentials['username'])
            ->first();
        $hashedPassword = $user?->password;

        if ($user === null || ! $user->activo || ! is_string($hashedPassword) || ! Hash::check($credentials['password'], $hashedPassword)) {
            return response()->json([
                'message' => 'Las credenciales proporcionadas no son correctas.',
            ], 401);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => UsuarioResource::make($user)->resolve($request),
            'token' => $token,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout exitoso.']);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(UsuarioResource::make($request->user())->resolve($request));
    }
}
