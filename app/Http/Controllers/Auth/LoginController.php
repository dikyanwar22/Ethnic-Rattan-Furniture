<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller {

  public function index() {
    if (Auth::check()) {
       return redirect('/dashboard');
    }
    $data['title'] = 'Login';
    return view('login', $data);
  }

  public function authenticate(Request $request) {
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {

        if (Auth::user()->level_id != 1) {
            Auth::logout();

            return back()
                ->withInput()
                ->with('failed', 'Anda tidak memiliki akses login.');
        }

        $request->session()->regenerate();

        session([
            'user' => Auth::user()->toArray()
        ]);

        return redirect()->intended('/dashboard');
    }

    return back()
        ->withInput()
        ->with('failed', 'Login Failed!');
}

  public function logout(Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
  }

}
