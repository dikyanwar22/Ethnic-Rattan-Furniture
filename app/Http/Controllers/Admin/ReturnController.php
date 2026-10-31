<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ReturnController extends Controller
{
    public function index()
    {
        $data['title'] = 'Return of Goods';

        $data['stats'] = [
            'pending'   => DB::table('returns')->where('status', 'pending')->count(),
            'approved'  => DB::table('returns')->where('status', 'disetujui')->count(), // tetap pakai key approved agar view tidak berubah
            'rejected'  => DB::table('returns')->where('status', 'ditolak')->count(),   // tetap pakai key rejected agar view tidak berubah
            'completed' => DB::table('returns')->where('status', 'selesai')->count(),   // tetap pakai key completed agar view tidak berubah
            'total'     => DB::table('returns')->count(),
        ];

        return view('admin.return.index', $data);
    }

    public function data(Request $request)
    {
        $status = $request->input('status');

        // Default filter: hari ini
        $dateFrom = $request->input('date_from') ?: now()->toDateString();
        $dateTo   = $request->input('date_to') ?: now()->toDateString();

        try {
            $dateFrom = \Carbon\Carbon::parse($dateFrom)->toDateString();
            $dateTo   = \Carbon\Carbon::parse($dateTo)->toDateString();
        } catch (\Exception $e) {
            $dateFrom = now()->toDateString();
            $dateTo   = now()->toDateString();
        }

        // Jika tanggal terbalik, tukar supaya hasil tetap tampil
        if ($dateFrom > $dateTo) {
            [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
        }

        $query = DB::table('returns as r')
            ->join('users as u', 'r.user_id', '=', 'u.id')
            ->select(
                'r.id',
                'r.return_code',
                'r.order_id',
                'r.product_name',
                'r.qty',
                'r.price',
                'r.jenis_kembali',
                'r.alasan',
                'r.status',
                'r.created_at',
                'u.name as customer_name',
                'u.email as customer_email'
            );

        if ($status && $status !== 'selesai') {
            // Status selain selesai: tampilkan semua tanpa terikat filter tanggal
            $query->where('r.status', $status);
        } else {
            // Status selesai / semua status: filter tanggal berlaku
            $query->whereDate('r.created_at', '>=', $dateFrom)
                  ->whereDate('r.created_at', '<=', $dateTo);

            if ($status === 'selesai') {
                $query->where('r.status', 'selesai');
            }
        }

        $returns = $query->orderBy('r.created_at', 'desc')->get();

        $no = 1;

        foreach ($returns as $return) {
            $return->no = $no++;

            /*
            |--------------------------------------------------------------------------
            | Badge Status
            |--------------------------------------------------------------------------
            | Enum status:
            | pending, diproses, disetujui, ditolak, selesai
            */
            // Badge status
$statusColors = [
    'pending'   => 'warning',
    'diproses'  => 'primary',
    'disetujui' => 'info',
    'ditolak'   => 'danger',
    'selesai'   => 'success',
];

$statusText = [
    'pending'   => 'Menunggu',
    'diproses'  => 'Diproses',
    'disetujui' => 'Disetujui',
    'ditolak'   => 'Ditolak',
    'selesai'   => 'Selesai',
];

            $return->status_badge =
                '<span class="badge badge-' .
                ($statusColors[$return->status] ?? 'secondary') .
                '">' .
                ($statusText[$return->status] ?? ucfirst($return->status)) .
                '</span>';

            /*
            |--------------------------------------------------------------------------
            | Badge Jenis Kembali
            |--------------------------------------------------------------------------
            */
            $jenisColors = [
                'tukar_barang' => 'info',
                'uang_kembali' => 'success',
                'refund'       => 'success',
            ];

            $jenisText = [
                'tukar_barang' => 'Tukar Barang',
                'uang_kembali' => 'Uang Kembali',
                'refund'       => 'Refund',
            ];

            $return->jenis_badge =
                '<span class="badge badge-' .
                ($jenisColors[$return->jenis_kembali] ?? 'secondary') .
                '">' .
                ($jenisText[$return->jenis_kembali] ?? $return->jenis_kembali) .
                '</span>';

            /*
            |--------------------------------------------------------------------------
            | Format Tanggal
            |--------------------------------------------------------------------------
            */
            $return->date = date('d M Y H:i', strtotime($return->created_at));

            /*
            |--------------------------------------------------------------------------
            | Total Nilai Return
            |--------------------------------------------------------------------------
            */
            $return->total = 'Rp ' . number_format(
                ($return->price ?? 0) * ($return->qty ?? 0),
                0,
                ',',
                '.'
            );

            /*
            |--------------------------------------------------------------------------
            | Tombol Action
            |--------------------------------------------------------------------------
            */
            $return->action = '
                <button class="btn btn-sm btn-info btn-detail-return"
                    data-id="' . $return->id . '"
                    title="Detail">
                    <i class="fas fa-eye"></i>
                </button>';

            if ($return->status === 'pending') {
                $return->action .= '
                    <button class="btn btn-sm btn-success btn-approve-return"
                        data-id="' . $return->id . '"
                        data-code="' . $return->return_code . '"
                        title="Setujui">
                        <i class="fas fa-check"></i>
                    </button>

                    <button class="btn btn-sm btn-danger btn-reject-return"
                        data-id="' . $return->id . '"
                        data-code="' . $return->return_code . '"
                        title="Tolak">
                        <i class="fas fa-times"></i>
                    </button>';
            }

            elseif ($return->status === 'diproses') {
                $return->action .= '
                    <button class="btn btn-sm btn-success btn-approve-return"
                        data-id="' . $return->id . '"
                        data-code="' . $return->return_code . '"
                        title="Setujui">
                        <i class="fas fa-check"></i>
                    </button>

                    <button class="btn btn-sm btn-danger btn-reject-return"
                        data-id="' . $return->id . '"
                        data-code="' . $return->return_code . '"
                        title="Tolak">
                        <i class="fas fa-times"></i>
                    </button>';
            }

            // Status disetujui dapat diproses menjadi selesai
            elseif ($return->status === 'disetujui') {
                $return->action .= '
                    <button class="btn btn-sm btn-primary btn-process-return"
                        data-id="' . $return->id . '"
                        data-code="' . $return->return_code . '"
                        data-jenis="' . $return->jenis_kembali . '"
                        title="Proses">
                        <i class="fas fa-cog"></i>
                    </button>';
            }
        }

        return response()->json([
            'data' => $returns
        ]);
    }

    public function detail($id)
    {
        $return = DB::table('returns as r')
            ->join('users as u', 'r.user_id', '=', 'u.id')
            ->select(
                'r.*',
                'u.name as customer_name',
                'u.email as customer_email',
                'u.phone as customer_phone'
            )
            ->where('r.id', $id)
            ->first();

        if (!$return) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        // Ambil gambar bukti
        $images = DB::table('return_images')
            ->where('return_id', $id)
            ->pluck('file_path')
            ->toArray();

        $return->images = $images;

        return response()->json([
            'success' => true,
            'data'    => $return
        ]);
    }

    public function approve(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $return = DB::table('returns')
                ->where('id', $id)
                ->first();

            if (!$return) {
                throw new \Exception('Data return tidak ditemukan');
            }

            // if ($return->status !== 'pending') {
            //     throw new \Exception(
            //         'Return dengan status ' . $return->status . ' tidak dapat disetujui'
            //     );
            // }

            // pending -> disetujui
            DB::table('returns')
                ->where('id', $id)
                ->update([
                    'status'     => 'disetujui',
                    'updated_at' => now()
                ]);

            createNotification(
                $return->user_id,
                'Pengajuan Return Disetujui',
                'Pengajuan return ' . $return->return_code . ' disetujui admin. Silakan kirim barang sesuai instruksi.',
                'fas fa-check-circle',
                'success'
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Return berhasil disetujui'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'alasan_tolak' => 'required|string'
        ]);

        try {
            DB::beginTransaction();

            $return = DB::table('returns')
                ->where('id', $id)
                ->first();

            if (!$return) {
                throw new \Exception('Data return tidak ditemukan');
            }

            if ($return->status !== 'pending') {
                throw new \Exception(
                    'Return dengan status ' . $return->status . ' tidak dapat ditolak'
                );
            }

            // pending -> ditolak
            DB::table('returns')
                ->where('id', $id)
                ->update([
                    'status'       => 'ditolak',
                    'alasan_tolak' => $request->alasan_tolak,
                    'updated_at'   => now()
                ]);

            createNotification(
                $return->user_id,
                'Pengajuan Return Ditolak',
                'Pengajuan return ' . $return->return_code . ' ditolak. Alasan: ' . $request->alasan_tolak,
                'fas fa-times-circle',
                'danger'
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Return berhasil ditolak'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function process(Request $request, $id)
    {
        $request->validate([
            'nomor_resi'   => 'nullable|string',
            'dana_kembali' => 'nullable|numeric'
        ]);

        try {
            DB::beginTransaction();

            $return = DB::table('returns')
                ->where('id', $id)
                ->first();

            if (!$return) {
                throw new \Exception('Data return tidak ditemukan');
            }

            // Hanya status disetujui yang dapat diproses
            if ($return->status !== 'disetujui') {
                throw new \Exception(
                    'Hanya return dengan status disetujui yang dapat diproses'
                );
            }

            $updateData = [
                // disetujui -> selesai
                'status'     => 'selesai',
                'updated_at' => now()
            ];

            // Jika tukar barang, simpan nomor resi
            if ($return->jenis_kembali === 'tukar_barang' && $request->nomor_resi) {
                $updateData['nomor_resi'] = $request->nomor_resi;
            }

            // Jika refund / uang kembali, simpan nominal
            if (
                in_array($return->jenis_kembali, ['uang_kembali', 'refund']) &&
                $request->dana_kembali
            ) {
                $updateData['dana_kembali'] = $request->dana_kembali;
            }

            DB::table('returns')
                ->where('id', $id)
                ->update($updateData);

            createNotification(
                $return->user_id,
                'Return Selesai Diproses',
                'Return ' . $return->return_code . ' telah selesai diproses.' . (!empty($request->nomor_resi) ? ' Resi: ' . $request->nomor_resi : '') . (!empty($request->dana_kembali) ? ' Dana kembali: Rp ' . number_format($request->dana_kembali, 0, ',', '.') : ''),
                'fas fa-check-double',
                'success'
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Return berhasil diproses dan diselesaikan'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}