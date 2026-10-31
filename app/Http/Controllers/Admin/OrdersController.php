<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
class OrdersController extends Controller
{
    // ----------------------------------------------------------------
    // Status flow yang diizinkan
    // ----------------------------------------------------------------
    // pending  → confirmed  (acc / terima order)
    // confirmed → shipping   (kirim barang)
    // shipping  → delivered  (barang diterima pembeli) → stok berkurang
    // pending|confirmed|shipping → cancelled (batalkan)
    // ----------------------------------------------------------------

    private array $statusLabel = [
        'pending'   => 'Menunggu Konfirmasi',
        'confirmed' => 'Dikonfirmasi',
        'shipping'   => 'Dikirim',
        'delivered' => 'Diterima Pembeli',
        'cancelled' => 'Dibatalkan',
    ];

    private array $trackingInfo = [
        'pending' => [
            'title'       => 'Pesanan Masuk',
            'description' => 'Pesanan baru telah masuk dan menunggu konfirmasi admin.',
        ],
        'confirmed' => [
            'title'       => 'Pesanan Dikonfirmasi',
            'description' => 'Pesanan telah dikonfirmasi oleh admin dan sedang diproses.',
        ],
        'shipping' => [
            'title'       => 'Barang Dikirim',
            'description' => 'Barang telah dikemas dan sedang dalam perjalanan ke alamat pembeli.',
        ],
        'delivered' => [
            'title'       => 'Barang Diterima',
            'description' => 'Barang telah diterima oleh pembeli. Transaksi selesai.',
        ],
        'cancelled' => [
            'title'       => 'Pesanan Dibatalkan',
            'description' => 'Pesanan telah dibatalkan.',
        ],
    ];

    // ----------------------------------------------------------------
    // Halaman utama list orders
    // ----------------------------------------------------------------
    public function index()
    {
        $data['title'] = 'Manajemen Pesanan';
        return view('admin.orders.index', $data);
    }

    // ----------------------------------------------------------------
    // Data JSON untuk DataTables (AJAX)
    // ----------------------------------------------------------------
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

        $query = DB::table('orders')
            ->select(
                'id', 'order_code', 'customer_name', 'customer_phone',
                'customer_address', 'total_price', 'shipping_cost', 'status', 'created_at'
            );

        if ($status === 'pending') {
            // Menunggu konfirmasi: tampilkan semua tanpa terikat filter tanggal
            $query->where('status', 'pending');
        } else {
            // Selain pending, filter tanggal tetap berlaku
            $query->whereDate('created_at', '>=', $dateFrom)
                  ->whereDate('created_at', '<=', $dateTo);

            if ($status === 'delivered') {
                $query->where('status', 'delivered');
            }
        }

        $orders = $query->orderByDesc('created_at')->get();

        $no = 1;
        $rows = $orders->map(function ($o) use (&$no) {
            // Badge warna per status
            $badgeMap = [
                'pending'   => 'warning',
                'confirmed' => 'info',
                'shipping'   => 'primary',
                'delivered' => 'success',
                'cancelled' => 'danger',
            ];
            $badge = $badgeMap[$o->status] ?? 'secondary';
            $label = $this->statusLabel[$o->status] ?? $o->status;

            $statusBadge = "<span class=\"badge badge-{$badge}\">{$label}</span>";

            // Tombol aksi
            $btnDetail = "<button class=\"btn btn-sm btn-info btn-detail mr-1\" 
                data-id=\"{$o->id}\" title=\"Detail\">
                <i class=\"fas fa-eye\"></i>
              </button>
              <a href=\"" . route('orders.resi', $o->id) . "\" 
                 target=\"_blank\"
                 class=\"btn btn-sm btn-dark mr-1\" title=\"Cetak Resi\">
                 <i class=\"fas fa-print\"></i>
              </a>";

            // Tombol update status (hanya jika belum selesai/cancel)
            $btnStatus = '';
            if (!in_array($o->status, ['delivered', 'cancelled'])) {
                $btnStatus = "<button class=\"btn btn-sm btn-primary btn-update-status\" 
                                data-id=\"{$o->id}\" 
                                data-code=\"{$o->order_code}\"
                                data-status=\"{$o->status}\" title=\"Update Status\">
                                <i class=\"fas fa-exchange-alt\"></i>
                              </button>";
            }

            return [
                'no'           => $no++,
                'order_code'   => "<span class=\"font-weight-bold text-dark\">{$o->order_code}</span>",
                'customer'     => "<div><strong>{$o->customer_name}</strong><br>
                                   <small class=\"text-muted\">{$o->customer_phone}</small></div>",
                'total_price'  => 'Rp ' . number_format($o->total_price, 0, ',', '.'),
                'shipping_cost'  => 'Rp ' . number_format($o->shipping_cost, 0, ',', '.'),
                'status'       => $statusBadge,
                'created_at'   => date('d M Y H:i', strtotime($o->created_at)),
                'action'       => $btnDetail . $btnStatus,
            ];
        });

        return response()->json(['data' => $rows]);
    }

    // ----------------------------------------------------------------
    // Detail order (untuk modal) + tracking
    // ----------------------------------------------------------------
    public function show($id)
    {
        $order = DB::table('orders')->where('id', $id)->first();
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order tidak ditemukan.'], 404);
        }

        $items = DB::table('order_items')->where('order_id', $id)->get();
        $trackings = DB::table('order_trackings')
            ->where('order_id', $id)
            ->orderBy('created_at')
            ->get();

        // Tentukan aksi yang tersedia
        $availableActions = $this->getAvailableActions($order->status);

        return response()->json([
            'success'          => true,
            'order'            => $order,
            'items'            => $items,
            'trackings'        => $trackings,
            'available_actions'=> $availableActions,
            'status_label'     => $this->statusLabel,
        ]);
    }

    // ----------------------------------------------------------------
    // Update status order
    // ----------------------------------------------------------------
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status'      => 'required|in:confirmed,shipping,delivered,cancelled',
            'description' => 'nullable|string|max:500',
        ]);

        $order = DB::table('orders')->where('id', $id)->first();
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order tidak ditemukan.'], 404);
        }

        // Validasi alur status
        $allowed = $this->getAvailableActions($order->status);
        $newStatus = $request->status;

        if (!in_array($newStatus, array_column($allowed, 'status'))) {
            return response()->json([
                'success' => false,
                'message' => 'Perubahan status tidak diizinkan dari ' . $order->status . ' ke ' . $newStatus,
            ], 422);
        }

        DB::beginTransaction();
        try {
            // 1. Update status order
            DB::table('orders')->where('id', $id)->update([
                'status'     => $newStatus,
                'updated_at' => now(),
            ]);

            // 2. Insert tracking
            $trackingDesc = $request->filled('description')
                ? $request->description
                : $this->trackingInfo[$newStatus]['description'];

            DB::table('order_trackings')->insert([
                'order_id'    => $id,
                'status'      => $newStatus,
                'title'       => $this->trackingInfo[$newStatus]['title'],
                'description' => $trackingDesc,
                'actor'       => 'Admin',
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            // 3. Kurangi stok jika status = delivered
            if ($newStatus === 'delivered') {
                $items = DB::table('order_items')->where('order_id', $id)->get();
                foreach ($items as $item) {
                    DB::table('products')
                        ->where('id', $item->product_id)
                        ->decrement('stock', $item->quantity);
                }
            }

            // 4. Notifikasi per-user untuk pembeli
            if (!empty($order->user_id)) {
                $notifMap = [
                    'confirmed' => ['icon' => 'fas fa-check-circle', 'type' => 'info', 'title' => 'Pesanan Dikonfirmasi', 'desc' => 'Pesanan ' . $order->order_code . ' telah dikonfirmasi admin dan sedang diproses.'],
                    'shipping'  => ['icon' => 'fas fa-shipping-fast', 'type' => 'primary', 'title' => 'Pesanan Dikirim', 'desc' => 'Pesanan ' . $order->order_code . ' sedang dikirim. ' . $trackingDesc],
                    'delivered' => ['icon' => 'fas fa-box-open', 'type' => 'success', 'title' => 'Pesanan Diterima', 'desc' => 'Pesanan ' . $order->order_code . ' telah diterima. Terima kasih telah berbelanja!'],
                    'cancelled' => ['icon' => 'fas fa-times-circle', 'type' => 'danger', 'title' => 'Pesanan Dibatalkan', 'desc' => 'Pesanan ' . $order->order_code . ' dibatalkan. ' . $trackingDesc],
                ];
                if (isset($notifMap[$newStatus])) {
                    $n = $notifMap[$newStatus];
                    createNotification($order->user_id, $n['title'], $n['desc'], $n['icon'], $n['type']);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Status pesanan berhasil diperbarui ke: ' . $this->statusLabel[$newStatus],
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    // ----------------------------------------------------------------
    // Helper: aksi yang tersedia berdasarkan status saat ini
    // ----------------------------------------------------------------
    private function getAvailableActions(string $currentStatus): array
    {
        $map = [
            'pending'   => [
                ['status' => 'confirmed', 'label' => 'Konfirmasi Pesanan',   'color' => 'success'],
                ['status' => 'cancelled', 'label' => 'Batalkan Pesanan',      'color' => 'danger'],
            ],
            'confirmed' => [
                ['status' => 'shipping',   'label' => 'Tandai Sudah Dikirim', 'color' => 'primary'],
                ['status' => 'cancelled', 'label' => 'Batalkan Pesanan',      'color' => 'danger'],
            ],
            'shipping'   => [
                ['status' => 'delivered', 'label' => 'Tandai Sudah Diterima','color' => 'success'],
                ['status' => 'cancelled', 'label' => 'Batalkan Pesanan',      'color' => 'danger'],
            ],
            'delivered' => [],
            'cancelled' => [],
        ];

        return $map[$currentStatus] ?? [];
    }

public function cetakResi($id)
{
    $order = DB::table('orders')->where('id', $id)->first();
    $myshop = DB::table('shops')->first();

    if (!$order) {
        abort(404, 'Order tidak ditemukan');
    }

    $items = DB::table('order_items')
        ->where('order_id', $id)
        ->get();

    $data = [
        'order'  => $order,
        'items'  => $items,
        'myshop' => $myshop
    ];

    $pdf = Pdf::loadView('admin.orders.resi', $data)
        ->setPaper([0, 0, 226.77, 340.16], 'portrait') // ukuran 8x12cm
        ->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled'      => true,
            'defaultFont'          => 'sans-serif',
        ]);

    return $pdf->stream('resi-' . $order->order_code . '.pdf');
}
    
}