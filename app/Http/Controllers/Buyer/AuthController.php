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
             ]
         ]);
     }
 
     // POST: update profil
     public function updateProfile(Request $request)
     {
         $user = Auth::user();
 
         $validator = Validator::make($request->all(), [
             'name'        => 'required|string|max:255',
             'phone'       => 'nullable|string|max:20',
             'province'    => 'nullable|string|max:50',
             'city'        => 'nullable|string|max:50',
             'district'    => 'nullable|string|max:50',
             'village'     => 'nullable|string|max:50',
             'postal_code' => 'nullable|string|max:10',
             'avatar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
         ], [
             'name.required' => 'Nama wajib diisi',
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
                 'phone'       => $request->phone,
                 'province'    => $request->province,
                 'city'        => $request->city,
                 'district'    => $request->district,
                 'village'     => $request->village,
                 'postal_code' => $request->postal_code,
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
     public function updatePassword(Request $request)
     {
         $validator = Validator::make($request->all(), [
             'current_password' => 'required',
             'new_password'     => 'required|min:6|confirmed',
         ], [
             'current_password.required' => 'Password lama wajib diisi',
             'new_password.required'     => 'Password baru wajib diisi',
             'new_password.min'          => 'Password minimal 6 karakter',
             'new_password.confirmed'    => 'Konfirmasi password tidak sama',
         ]);
 
         if ($validator->fails()) {
             return response()->json([
                 'success' => false,
                 'message' => $validator->errors()->first()
             ], 422);
         }
 
         $user = Auth::user();
 
         if (!Hash::check($request->current_password, $user->password)) {
             return response()->json([
                 'success' => false,
                 'message' => 'Password lama tidak sesuai'
             ], 422);
         }
 
         User::where('id', $user->id)->update([
             'password' => Hash::make($request->new_password)
         ]);
 
         return response()->json([
             'success' => true,
             'message' => 'Password berhasil diubah'
         ]);
     }

}
