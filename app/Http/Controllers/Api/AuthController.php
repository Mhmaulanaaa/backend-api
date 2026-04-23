<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // $user = User::where('username', $request->username)->first();
        // dd($user);
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $user = User::with(['role', 'pegawai'])
            ->where('username', $request->username)
            ->where('is_active', true)
            ->first();
        // dd(
        //     $request->password,
        //     $user?->password,
        //     $user ? \Illuminate\Support\Facades\Hash::check($request->password, $user->password) : 'user null'
        // );



        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Username atau password salah'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'token' => $token,
            'user' => $user
        ]);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Logout berhasil'
        ]);
    }
}
