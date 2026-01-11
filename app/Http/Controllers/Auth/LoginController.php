<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{

  public function index() {
    $data['title'] = 'Daftar Akun';
    return view('login', $data);
  }

  public function authenticate(Request $request)
  {
    //Validasi inputan
    $credentials = $request->validate([
      'email' => 'required',
      'password' => 'required'
    ]);

    //jika lolos validasi
    if (Auth::attempt($credentials)) {
      //buatkan session
      $request->session()->regenerate();

      // Menggunakan user yang telah diotentikasi
      $user = Auth::user();
      // Customisasi session
      $request->session()->put('id', $user->id);
      $request->session()->put('email', $user->email);

      //di arahkan ke dashboard
      return redirect()->intended('Dashboard');
    }

    //jika tidak lolos validasi maka tampil pesan login failed
    return back()->withInput()->with('failed','Login Failed!');

  }


  public function logout(Request $request)
  {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
  }

}
