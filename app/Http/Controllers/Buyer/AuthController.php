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

    public function index() {
        return view('marketplace.buyer.index');
    }

     // GET: tampilkan data profil
     public function showProfile()
     {
         $user = Auth::user();

         return response()->json([
             'success' => true,
             'data' => [
                 'name'        => $user->name,
                 'email'       => $user->email,
                 'gender'      => $user->gender,
                 'phone'       => $user->phone,
                 'avatar'      => $user->avatar
                                     ? asset('uploads/avatars/' . $user->avatar)
                                     : null,
                 'province'    => $user->province,
                 'city'        => $user->city,
                 'district'    => $user->district,
                 'village'     => $user->village,
                 'postal_code' => $user->postal_code,
                 'address'     => $user->address,
                 'created_at'  => date($user->created_at),
             ]
         ]);
     }

public function updateProfile(Request $request) {
    $user = Auth::user();

    $validator = Validator::make($request->all(), [
        'name'        => 'required|string|max:255',
        'gender'      => 'nullable|in:1,2',
        'phone'       => 'nullable|string|max:20',
        'province'    => 'nullable|string|max:50',
        'city'        => 'nullable|string|max:50',
        'district'    => 'nullable|string|max:50',
        'village'     => 'nullable|string|max:50',
        'postal_code' => 'nullable|string|max:10',
        'address'     => 'nullable|string',
        'avatar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ], [
        'name.required' => 'Nama wajib diisi',
        'gender.in'     => 'Jenis kelamin tidak valid',
        'avatar.image'  => 'File harus berupa gambar',
        'avatar.max'    => 'Ukuran gambar maksimal 2MB',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => $validator->errors()->first()
        ], 422);
    }

    try {
        DB::beginTransaction();

        $updateData = [
            'name'        => $request->name,
            'gender'      => $request->gender,
            'phone'       => $request->phone,
            'province'    => $request->province,
            'city'        => $request->city,
            'district'    => $request->district,
            'village'     => $request->village,
            'postal_code' => $request->postal_code,
            'address'     => $request->address,
        ];

        // Upload avatar baru
        if ($request->hasFile('avatar')) {
            // Hapus avatar lama
            if ($user->avatar) {
                $oldPath = public_path('uploads/avatars/' . $user->avatar);
                if (file_exists($oldPath)) unlink($oldPath);
            }

            $file     = $request->file('avatar');
            $filename = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/avatars'), $filename);
            $updateData['avatar'] = $filename;
        }

        User::where('id', $user->id)->update($updateData);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui',
            'avatar'  => isset($updateData['avatar'])
                ? asset('uploads/avatars/' . $updateData['avatar'])
                : ($user->avatar ? asset('uploads/avatars/' . $user->avatar) : null)
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Gagal: ' . $e->getMessage()
        ], 500);
    }
}

     // POST: ganti password
     // Method untuk mendapatkan data user saat ini
public function getCurrentUser()
{
    $user = Auth::user();

    return response()->json([
        'success' => true,
        'data' => [
            'name'  => $user->name,
            'email' => $user->email
        ]
    ]);
}

// Method untuk update email dan password
public function updateAccount(Request $request)
{
    $user = Auth::user();

    $rules = [];
    $messages = [];

    // Validasi email jika diisi
    if ($request->filled('email')) {
        $rules['email'] = 'required|email|unique:users,email,' . $user->id;
        $messages['email.required'] = 'Email wajib diisi';
        $messages['email.email'] = 'Format email tidak valid';
        $messages['email.unique'] = 'Email sudah digunakan';
    }

    // Validasi password jika diisi
    if ($request->filled('password')) {
        $rules['password'] = 'required|min:5|confirmed';
        $messages['password.required'] = 'Password baru wajib diisi';
        $messages['password.min'] = 'Password minimal 5 karakter';
        $messages['password.confirmed'] = 'Konfirmasi password tidak cocok';
    }

    // Jika tidak ada yang diisi
    if (empty($rules)) {
        return response()->json([
            'success' => false,
            'message' => 'Tidak ada data yang diubah'
        ], 422);
    }

    $validator = Validator::make($request->all(), $rules, $messages);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => $validator->errors()->first(),
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        DB::beginTransaction();

        $updateData = [];

        // Update email jika diisi
        if ($request->filled('email')) {
            $updateData['email'] = $request->email;
        }

        // Update password jika diisi
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        User::where('id', $user->id)->update($updateData);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Akun berhasil diperbarui',
            'email_changed' => $request->filled('email')
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Gagal memperbarui akun: ' . $e->getMessage()
        ], 500);
    }
}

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
              'level_id'  => '2', //buyer
              'is_active' => '1',
          ]);

          // Notifikasi per-user: akun berhasil didaftarkan
          createNotification(
              $user->id,
              'Akun Berhasil Didaftarkan',
              'Selamat datang, ' . $user->name . '! Akun Anda berhasil dibuat. Silakan login dan mulai berbelanja.',
              'fas fa-user-check',
              'success'
          );

          DB::commit();

          // Notifikasi Admin (non-blocking) — akun baru
          createAdminNotification(
              'Akun Baru: ' . $user->name,
              'User baru mendaftar: ' . $user->name . ' (' . $user->email . ')',
              'fas fa-user-plus',
              'success',
              'user',
              '/users',
              $user->id
          );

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

     public function akun() {
         return view('marketplace.buyer.akun');
     }

}
