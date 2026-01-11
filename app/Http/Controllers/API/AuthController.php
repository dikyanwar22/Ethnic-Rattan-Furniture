<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use Laravel\Passport\HasApiTokens;

class AuthController extends Controller {

    public function register(Request $request) {
        $validatedData = $request->validate([
            'name' => 'required',
            'email' => 'email|required|unique:users',
            'password' => 'required'
        ]);
        $validatedData['password'] = Hash::make($request->password);
        $user = User::create($validatedData);
        return response([
          'status' => 200,
          'message' => 'Success',
          'user' => $user], 200);
      //   return response()->json([
      //     'status' => 200,
      //     'data' => 'Berhasil daftar akun',
      //     'message' => 'Success',
      // ]);
    }

    public function login(Request $request) {
        $loginData = $request->validate([
            'email' => 'email|required',
            'password' => 'required'
        ]);

        if (!auth()->attempt($loginData)) {
            return response(['message' => 'User does not exist, please check your details'], 400);
        }

        $accessToken = auth()->user()->createToken('authToken')->accessToken;

        return response(['user' => auth()->user(), 'access_token' => $accessToken]);
    }

    public function logout(Request $request) {
        auth()->user()->tokens()->delete();
        return [
            'message' => 'Logged out'
        ];
    }
}
