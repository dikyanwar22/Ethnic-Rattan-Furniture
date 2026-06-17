<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class SignController extends Controller
{   
  public function sign_action(Request $request)
  {
      $credentials = $request->validate([
          'email'    => 'required|email',
          'password' => 'required',
      ]);
  
      if (Auth::attempt($credentials)) {
          $user = Auth::user();
  
          if ($user->level_id == 1) {
              Auth::logout();
              $request->session()->invalidate();
              $request->session()->regenerateToken();
  
              return back()->withInput()->with('failed', 'Akses ditolak. Silakan gunakan halaman login khusus admin.');
          }
  
          $request->session()->regenerate();
          session(['user' => $user->toArray()]);
          return redirect()->intended('/');
      }
  
      return back()->withInput()->with('failed', 'Login Failed!');
  }
    
      public function sign_out(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
      }
}
