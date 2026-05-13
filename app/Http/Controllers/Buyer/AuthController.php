<?php

namespace App\Http\Controllers\Buyer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\User;

class AuthController extends Controller
{

    public function login()
    {
        if (Auth::check()) {
            return redirect()->route('marketplace.index');
        }
        return view('marketplace.auth.login');
    }

    public function register()
    {
        return view('marketplace.auth.register');
    }

    public function doLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:3',
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 3 karakter',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $credentials = [
            'email' => $request->email,
            'password' => $request->password
        ];

        if (Auth::attempt($credentials, $request->remember ?? false)) {
            $request->session()->regenerate();

            return response()->json([
                'success' => true,
                'message' => 'Login berhasil',
                'user' => Auth::user()
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Email atau password salah'
        ], 401);
    }

public function doRegister(Request $request) {
    $validator = Validator::make($request->all(), [
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|min:3|confirmed',
    ], [
        'name.required'      => 'Nama wajib diisi',
        'email.required'     => 'Email wajib diisi',
        'email.email'        => 'Format email tidak valid',
        'email.unique'       => 'Email sudah terdaftar',
        'password.required'  => 'Password wajib diisi',
        'password.min'       => 'Password minimal 3 karakter',
        'password.confirmed' => 'Konfirmasi password tidak sama',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => $validator->errors()->first()
        ], 422);
    }

    try {
        DB::beginTransaction();

        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'is_active' => '1',
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil! Silakan login',
        ], 201);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ], 200);
    }









    public function index() {
        return view('marketplace.buyer.index');
    }

    
    public function akun() {
        return view('marketplace.buyer.akun');
    }

    public function notifikasi() {
        return view('marketplace.buyer.notification');
    }

    public function about_us() {
        return view('marketplace.buyer.about_us');
    }

    public function refund() {
        return view('marketplace.buyer.refund');
    }

    public function syarat_ketentuan() {
        return view('marketplace.buyer.syarat_ketentuan');
    }
    
    public function kebijakan_privasi() {
        return view('marketplace.buyer.kebijakan_privasi');
    }
}
