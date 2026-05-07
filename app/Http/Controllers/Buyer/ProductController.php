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
    // GET /endpoint/my-orders?status=confirmed|shipping|done|cancelled
    // Header: X-Guest-Token
    // ══════════════════════════════════════════════
    public function myOrders(Request $request)
    {
        $guestToken = $request->header('X-Guest-Token');
        $status     = $request->input('status'); // confirmed | shipping | done | cancelled

        if (!$guestToken) {
            return response()->json(['success' => false, 'message' => 'Token tidak valid'], 401);
        }

        // Map status tab → status di database
        $allowedStatuses = ['pending', 'confirmed', 'shipping', 'done', 'cancelled'];
        if (!in_array($status, $allowedStatuses)) {
            return response()->json(['success' => false, 'message' => 'Status tidak valid'], 422);
        }

        // Ambil pesanan milik guest berdasarkan token & status
        $orders = DB::table('orders')
            ->where('guest_token', $guestToken)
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
                    DB::raw('oi.quantity * oi.price as subtotal'),
                    'p.name',
                    'p.slug',
                    'pi.image_url as cover'
                )
                ->get()
                ->map(function ($item) {
                    return [
                        'id'       => $item->id,
                        'name'     => $item->name,
                        'slug'     => $item->slug,
                        'quantity' => $item->quantity,
                        'price'    => $item->price,
                        'subtotal' => $item->subtotal,
                        'cover'    => $item->cover ? asset($item->cover) : null,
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

        $guestToken = $request->header('X-Guest-Token');

        if (!$guestToken) {
            return response()->json(['success' => false, 'message' => 'Token tidak valid'], 401);
        }

        $order = DB::table('orders')
            ->where('order_code', $request->order_code)
            ->where('guest_token', $guestToken)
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

        // Update status ke done
        DB::table('orders')
            ->where('id', $order->id)
            ->update([
                'status'     => 'done',
                'updated_at' => now(),
            ]);

        // Catat di order_trackings (jika tabel ada)
        try {
            DB::table('order_trackings')->insert([
                'order_id'    => $order->id,
                'status'      => 'done',
                'description' => 'Pembeli mengkonfirmasi pesanan telah diterima',
                'actor'       => 'Pembeli',
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        } catch (\Exception $e) {
            // Abaikan jika tabel tidak ada
        }

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dikonfirmasi diterima',
        ]);
    }

}
