<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MyshopController extends Controller
{
    public function index() {
        $data['title'] = 'My Shop';
        $data['shop']  = DB::table('shops')->first();
        return view('admin.myshop.index', $data);
    }

    public function update(Request $request) {
        $request->validate([
            'nama_toko'   => 'required|string|max:100',
            'hp_toko'     => 'required|string|max:20',
            'telp_toko' => 'nullable|string|max:20',
            'email'     => 'nullable|email|max:100',
            'alamat'      => 'required|string',
            'province'    => 'nullable|string|max:100',
            'city'        => 'nullable|string|max:100',
            'district'    => 'nullable|string|max:100',
            'village'     => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'logo'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);
    
        $updateData = [
            'nama_toko'   => $request->nama_toko,
            'telp_toko'   => $request->telp_toko,
            'hp_toko'     => $request->hp_toko,
            'email'       => $request->email,
            'alamat'      => $request->alamat,
            'province'    => $request->province,
            'city'        => $request->city,
            'district'    => $request->district,
            'village'     => $request->village,
            'postal_code' => $request->postal_code,
            'updated_at'  => now(),
        ];
    
        if ($request->hasFile('logo')) {
            $file     = $request->file('logo');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/shop'), $filename);
            $updateData['logo'] = $filename;
        }

        if ($request->hasFile('banner')) {
            $file = $request->file('banner');
            $filename = 'banner_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/banner'), $filename);
            $updateData['banner'] = $filename;
        }
    
        DB::table('shops')->where('id', $request->id)->update($updateData);
    
        return redirect()->back()->with('success', 'Data toko berhasil diperbarui.');
    }
    
}