<?php

namespace App\Http\Controllers\Buyer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class ReturnController extends Controller
{
    /* ── Halaman utama ── */
    public function index()
    {
        return view('marketplace.buyer.return');
    }

    /* ── AJAX: ambil daftar return milik user ── */
    public function list(Request $request)
    {
        $userId = Auth::id();
        $status = $request->input('status');          // null = semua

        $query = DB::table('returns')
            ->where('user_id', $userId)
            ->orderByDesc('created_at');

        if ($status && $status !== 'semua') {
            $query->where('status', $status);
        }

        $returns = $query->get();

        // Lampirkan foto bukti
        foreach ($returns as $r) {
            $r->images = DB::table('return_images')
                ->where('return_id', $r->id)
                ->pluck('file_path');
        }

        // Hitung summary
        $summary = DB::table('returns')
            ->where('user_id', $userId)
            ->selectRaw("
                COUNT(*) as total,
                SUM(status = 'pending')   as pending,
                SUM(status = 'diproses')  as diproses,
                SUM(status = 'disetujui') as disetujui,
                SUM(status = 'ditolak')   as ditolak,
                SUM(status = 'selesai')   as selesai
            ")
            ->first();

        return response()->json([
            'success' => true,
            'data'    => $returns,
            'summary' => $summary,
        ]);
    }

    /* ── AJAX: ajukan return baru ── */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id'     => 'required|string|max:50',
            'product_name' => 'required|string|max:255',
            'qty'          => 'required|integer|min:1',
            'jenis_kembali'=> 'required|in:refund,tukar_barang',
            'alasan'       => 'required|string|max:100',
            'keterangan'   => 'required|string',
            'foto.*'       => 'nullable|image|mimes:jpg,jpeg,png|max:5120', // 5 MB
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $userId = Auth::id();

        // Generate return_code unik: RTN-YYYYMMDD-XXX
        do {
            $code = 'RTN-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
        } while (DB::table('returns')->where('return_code', $code)->exists());

        // Insert return
        $returnId = DB::table('returns')->insertGetId([
            'return_code'  => $code,
            'order_id'     => $request->order_id,
            'user_id'      => $userId,
            'product_name' => $request->product_name,
            'qty'          => $request->qty,
            'price'        => $request->price_item,
            'jenis_kembali'=> $request->jenis_kembali,
            'alasan'       => $request->alasan,
            'keterangan'   => $request->keterangan,
            'status'       => 'pending',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        // (tanpa membuat subfolder berdasarkan return_id)
        if ($request->hasFile('foto')) {
            $uploadDir = public_path('uploads/return');

            // Pastikan folder uploads/return ada
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            foreach ($request->file('foto') as $file) {
                // Nama file dibuat unik dan ditambahkan return code agar mudah dilacak
                $filename = $code . '_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                // Simpan langsung ke folder uploads/return
                $file->move($uploadDir, $filename);

                // Simpan path ke database
                DB::table('return_images')->insert([
                    'return_id'  => $returnId,
                    'file_path'  => 'uploads/return/' . $filename,
                    'created_at' => now(),
                ]);
            }
        }

        // Notifikasi per-user: pengajuan return terkirim
        createNotification(
            $userId,
            'Pengajuan Return Dikirim',
            'Pengajuan return ' . $code . ' untuk ' . $request->product_name . ' berhasil dikirim. Menunggu persetujuan admin.',
            'fas fa-undo',
            'info'
        );

        // Notifikasi Admin — return baru
        createAdminNotification(
            'Return Baru: ' . $code,
            'Pengajuan return ' . $code . ' — ' . $request->product_name . ' x' . $request->qty . ' dari user #' . $userId,
            'fas fa-undo',
            'warning',
            'return',
            '/return_goods',
            $returnId
        );

        return response()->json([
            'success'     => true,
            'message'     => 'Pengajuan pengembalian berhasil dikirim.',
            'return_code' => $code,
        ]);
    }

    /* ── AJAX: batalkan return (hanya status pending) ── */
    public function cancel(Request $request)
    {
        $id     = $request->input('id');
        $userId = Auth::id();

        $return = DB::table('returns')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->where('status', 'pending')
            ->first();

        if (!$return) {
            return response()->json([
                'success' => false,
                'message' => 'Pengajuan tidak ditemukan atau tidak dapat dibatalkan.',
            ], 404);
        }

        DB::table('returns')
            ->where('id', $id)
            ->update(['status' => 'selesai', 'updated_at' => now()]);

        createNotification(
            $userId,
            'Pengajuan Return Dibatalkan',
            'Pengajuan return ' . $return->return_code . ' berhasil dibatalkan.',
            'fas fa-times-circle',
            'warning'
        );
        // Opsional: hapus record & gambar jika ingin benar-benar dihapus:
        // DB::table('return_images')->where('return_id', $id)->delete();
        // DB::table('returns')->where('id', $id)->delete();

        return response()->json(['success' => true, 'message' => 'Pengajuan berhasil dibatalkan.']);
    }

    /* ── AJAX: simpan nomor resi pengiriman barang balik ── */
    public function simpanResi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'   => 'required|integer',
            'resi' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $userId = Auth::id();

        $return = DB::table('returns')
            ->where('id', $request->id)
            ->where('user_id', $userId)
            ->where('status', 'disetujui')
            ->first();

        if (!$return) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan.'], 404);
        }

        DB::table('returns')->where('id', $request->id)->update([
            'nomor_resi' => $request->resi,
            'status'     => 'diproses',
            'updated_at' => now(),
        ]);

        createNotification(
            $userId,
            'Resi Return Dikirim',
            'Nomor resi ' . $request->resi . ' untuk return ' . $return->return_code . ' berhasil disimpan. Status menjadi diproses.',
            'fas fa-shipping-fast',
            'primary'
        );

        return response()->json(['success' => true, 'message' => 'Nomor resi berhasil disimpan.']);
    }
}