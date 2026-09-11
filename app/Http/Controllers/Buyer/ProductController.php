<?php

namespace App\Http\Controllers\Buyer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Exports\TaskExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    public function index() {
        $data['title'] = 'Marketplace';
        return view('marketplace.product.index', $data);
    }

    // ══════════════════════════════════════════════
    // API: Ambil daftar pesanan berdasarkan status
    //
    // GET /endpoint/my-orders?status=confirmed|shipping|delivered|cancelled
    // Header: X-Guest-Token
    // ══════════════════════════════════════════════
    public function myOrders(Request $request)
    {
        $status     = $request->input('status'); // confirmed | shipping | delivered | cancelled
        $user_id = auth()->check() ? auth()->id() : null;

        // Map status tab → status di database
        $allowedStatuses = ['pending', 'confirmed', 'shipping', 'delivered', 'cancelled'];
        if (!in_array($status, $allowedStatuses)) {
            return response()->json(['success' => false, 'message' => 'Status tidak valid'], 422);
        }

        // Ambil pesanan milik guest berdasarkan token & status
        $orders = DB::table('orders')
            ->where('user_id', $user_id)
            ->where('status', $status)
            ->orderBy('id', 'desc')
            ->get();

        $result = $orders->map(function ($order) {
            // Ambil item pesanan beserta gambar produk
            $items = DB::table('order_items as oi')
                ->join('products as p', 'oi.product_id', '=', 'p.id')
                ->leftJoin('product_images as pi', function ($join) {
                    $join->on('pi.product_id', '=', 'p.id')
                         ->where('pi.is_primary', '=', 1);
                })
                ->where('oi.order_id', $order->id)
                ->select(
                    'oi.id',
                    'oi.quantity',
                    'oi.price',
                    'oi.size',  
                    'oi.warna',  
                    'oi.style', 
                    DB::raw('oi.quantity * oi.price as subtotal'),
                    'p.id as product_id',
                    'p.name',
                    'p.slug',
                    'pi.image_url as cover'
                )
                ->get()
                ->map(function ($item) {
                    return [
                        'id'       => $item->id,
                        'product_id' => $item->product_id,
                        'name'     => $item->name,
                        'slug'     => $item->slug,
                        'quantity' => $item->quantity,
                        'price'    => $item->price,
                        'subtotal' => $item->subtotal,
                        'cover'    => $item->cover ? asset($item->cover) : null,
                        'size'       => $item->size  ?? null,
                        'warna'      => $item->warna ?? null,  
                        'style'      => $item->style ?? null,  
                    ];
                });

            return [
                'order_code'      => $order->order_code,
                'status'          => $order->status,
                'total_price'     => $order->total_price,
                'created_at'      => $order->created_at,
                'courier_name'    => $order->courier_name    ?? null,
                'courier_service' => $order->courier_service ?? null,
                'resi'            => $order->resi            ?? null,
                'items'           => $items,
            ];
        });

        return response()->json([
            'success' => true,
            'status'  => $status,
            'total'   => $result->count(),
            'data'    => $result->values(),
        ]);
    }

    // ══════════════════════════════════════════════
    // API: Konfirmasi pesanan sudah diterima
    //
    // POST /endpoint/order/confirm-received
    // Header: X-Guest-Token, X-CSRF-TOKEN
    // Body: order_code
    // ══════════════════════════════════════════════
    public function confirmReceived(Request $request)
    {
        $request->validate([
            'order_code' => 'required|string',
        ]);

        $user_id = auth()->check() ? auth()->id() : null;

        $order = DB::table('orders')
            ->where('order_code', $request->order_code)
            ->where('user_id', $user_id)
            ->first();

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Pesanan tidak ditemukan'], 404);
        }

        if ($order->status !== 'shipping') {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak dalam status pengiriman'
            ], 422);
        }

        // Update status ke delivered
        DB::table('orders')
            ->where('id', $order->id)
            ->update([
                'status'     => 'delivered',
                'updated_at' => now(),
            ]);

        // Catat di order_trackings (jika tabel ada)
        try {
            DB::table('order_trackings')->insert([
                'order_id'    => $order->id,
                'status'      => 'delivered',
                'title'       => 'Pesanan Diterima',
                'description' => 'Pembeli mengkonfirmasi pesanan telah diterima',
                'actor'       => 'Pembeli',
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        } catch (\Exception $e) {
            // Abaikan jika tabel tidak ada
        }

        // Notifikasi per-user: pesanan dikonfirmasi diterima pembeli
        if (!empty($order->user_id)) {
            createNotification(
                $order->user_id,
                'Pesanan Diterima',
                'Anda mengkonfirmasi pesanan ' . $order->order_code . ' telah diterima. Terima kasih telah berbelanja!',
                'fas fa-box-open',
                'success'
            );
        }

        // Notifikasi Admin — pembeli konfirmasi diterima
        createAdminNotification(
            'Pesanan Diterima Buyer: ' . $order->order_code,
            'Buyer mengkonfirmasi pesanan ' . $order->order_code . ' telah diterima.',
            'fas fa-box-open',
            'success',
            'order',
            '/orders',
            $order->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dikonfirmasi diterima',
        ]);
    }

}
