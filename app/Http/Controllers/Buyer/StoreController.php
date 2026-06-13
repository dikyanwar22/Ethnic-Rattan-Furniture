<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class StoreController extends Controller {
    
    public function about_us() {
        return view('marketplace.store.about_us');
    }

    public function syarat_ketentuan() {
        return view('marketplace.store.syarat_ketentuan');
    }
    
    public function kebijakan_privasi() {
        return view('marketplace.store.kebijakan_privasi');
    }

    public function contact_us() {
        return view('marketplace.store.contact_us');
    }

    public function send_message(Request $request) {
        $request->validate([
            'nama'   => 'required|string|max:150',
            'kontak' => 'required|string|max:150',
            'topik'  => 'required|string|max:100',
            'pesan'  => 'required|string|max:5000',
        ], [
            'nama.required'   => 'Nama lengkap wajib diisi.',
            'kontak.required' => 'Email atau nomor HP wajib diisi.',
            'topik.required'  => 'Silakan pilih topik pertanyaan.',
            'pesan.required'  => 'Pesan tidak boleh kosong.',
        ]);
    
        DB::table('contact_messages')->insert([
            'nama'       => $request->nama,
            'kontak'     => $request->kontak,
            'topik'      => $request->topik,
            'pesan'      => $request->pesan,
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);
    
        return response()->json(['success' => true, 'message' => 'Pesan Anda berhasil terkirim!']);
    }

}
