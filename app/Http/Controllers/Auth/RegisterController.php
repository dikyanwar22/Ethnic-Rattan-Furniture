<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{

  public function index() {
    $data['title'] = 'Daftar Akun';
    return view('register', $data);
  }

  public function register(Request $request)
  {
      // Validasi input
      $request->validate([
          'name' => 'required',
          'email' => 'email|required|unique:users',
          'password' => 'required',
      ]);

      // Buat pengguna baru
      $user = User::create([
          'name' => $request->name,
          'email' => $request->email,
          'password' => Hash::make($request->password),
          'level_id' => '1',
      ]);

      // Berhasil membuat pengguna
      return response()->json(['message' => 'User registered successfully', 'user' => $user], 201);
  }
}
