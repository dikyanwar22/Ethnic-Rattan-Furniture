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
use App\Models\Order;
use Illuminate\Support\Facades\Log;
class MarketplaceController extends Controller {

    public function index() {
        $data['title'] = 'Marketplace';
        return view('marketplace.index', $data);
    }

    public function home() {

        // ── Carousel ─────────────────────────────────────────────
        $carousel = DB::table('carousel')
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($item) {
                $item->image_url = asset('uploads/carousel/' . $item->image);
                return $item;
            });

        // ── Kategori ─────────────────────────────────────────────
        $categories = DB::table('categories')
            ->orderBy('name')
            ->get();

        // ── Ambil semua campaign dari DB ──────────────────────────
        $campaigns = DB::table('product_campaigns')->where('is_active', 1)->orderBy('id')->get();

        // ── Base query produk ─────────────────────────────────────
        $products = DB::table('products as p')
            ->leftJoin('product_images as pi', function ($join) {
                $join->on('p.id', '=', 'pi.product_id')
                     ->where('pi.is_primary', true);
            })
            ->select(
                'p.id', 'p.slug', 'p.name',
                'p.price', 'p.price_discount',
                'p.rating', 'pi.image_url as cover'
            );

        // ── Flash Sale ────────────────────────────────────────────
        $flashSale = (clone $products)
            ->join('product_campaign_items as pci', 'p.id', '=', 'pci.product_id')
            ->join('product_campaigns as pc', 'pc.id', '=', 'pci.campaign_id')
            ->where('pc.type', 'flash_sale')
            ->where('pc.is_active', 1)
            ->whereRaw('NOW() BETWEEN pc.start_date AND pc.end_date')
            ->orderByDesc('p.id')->limit(15)->get();

        $flashSaleEndDate = DB::table('product_campaigns')
            ->where('type', 'flash_sale')
            ->whereRaw('NOW() BETWEEN start_date AND end_date')
            ->value('end_date');

        // ── Popular ───────────────────────────────────────────────
        $popular = (clone $products)
            ->join('product_campaign_items as pci', 'p.id', '=', 'pci.product_id')
            ->join('product_campaigns as pc', 'pc.id', '=', 'pci.campaign_id')
            ->where('pc.type', 'popular')
            ->where('pc.is_active', 1)
            ->orderByDesc('p.id')->limit(15)->get();

        // ── Terlaris ──────────────────────────────────────────────
        $terlaris = (clone $products)
            ->join('product_campaign_items as pci', 'p.id', '=', 'pci.product_id')
            ->join('product_campaigns as pc', 'pc.id', '=', 'pci.campaign_id')
            ->where('pc.type', 'terlaris')
            ->where('pc.is_active', 1)
            ->orderByDesc('p.id')->limit(15)->get();

        // ── Format cover & diskon ─────────────────────────────────
        $formatProducts = function ($collection) {
            return $collection->map(function ($item) {
                $item->cover = ($item->cover && trim($item->cover) !== '')
                    ? asset('uploads/product/' . basename($item->cover))
                    : asset('uploads/product/no-image.png');

                $item->discount_percent = 0;
                if (!empty($item->price_discount) && $item->price_discount < $item->price) {
                    $item->discount_percent = round((1 - $item->price_discount / $item->price) * 100);
                }
                return $item;
            });
        };

        return response()->json([
            'campaigns'      => $campaigns,
            'carousel'       => $carousel,
            'categories'     => $categories,
            'flash_sale'     => $formatProducts($flashSale),
            'flash_sale_end' => $flashSaleEndDate,
            'popular'        => $formatProducts($popular),
            'terlaris'       => $formatProducts($terlaris),
        ]);
    }

    public function detail($id) {
        $data['title'] = 'Detail Product';
        return view('marketplace/detail', $data);
    }

public function store() {
    $data['title'] = 'Store';
    return view('marketplace/store', $data);
}

public function storeDetail(Request $request) {
    $shop = mystore(); // helper yang sudah ada, ambil row dari tabel shops

    if (!$shop) {
        return response()->json(['success' => false, 'message' => 'Toko tidak ditemukan'], 404);
    }

    // Kategori diambil dari semua produk yang ada (karena hanya 1 toko)
    $categories = DB::table('categories as c')
        ->join('products as p', 'p.category_id', '=', 'c.id')
        ->select('c.id', 'c.name', DB::raw('COUNT(p.id) as product_count'))
        ->groupBy('c.id', 'c.name')
        ->get();

    return response()->json([
        'store' => [
            'nama_toko'        => $shop->nama_toko,
            'hp_toko'          => $shop->hp_toko,
            'logo'             => 'uploads/shop/' . $shop->logo,
            'banner'           => 'uploads/banner/' . $shop->banner,
            'kota'             => 'Cirebon', // sesuaikan kalau mau tampilkan nama kota, bukan kode
            'tahun_gabung'     => '2020',
            'rating'           => 4.8,   // ganti sesuai sumber data rating kamu kalau ada
            'followers_count'  => 497,     // sistem follow toko belum ada tabelnya
            'total_produk'     => totalProduct(), // helper yang sudah kamu pakai di blade
            'is_following'     => false,
            'deskripsi'        => 'Nayara Hijab adalah platform e-commerce terdepan di Indonesia yang didirikan pada tahun 2020. Kami berkomitmen untuk menyediakan pengalaman berbelanja online yang aman, nyaman, dan terpercaya bagi seluruh masyarakat Indonesia.', // belum ada kolom deskripsi di tabel shops
        ],
        'categories' => $categories,
    ]);
}

public function storeProducts(Request $request) {
    $keyword  = trim($request->get('q', ''));
    $category = trim($request->get('category', ''));
    $perPage  = 40;
    $page     = max(1, (int) $request->get('page', 1));
    $offset   = ($page - 1) * $perPage;

    $base = DB::table('products as p')
        ->leftJoin('product_images as pi', function ($join) {
            $join->on('p.id', '=', 'pi.product_id')
                 ->where('pi.is_primary', true);
        })
        ->select(
            'p.id', 'p.slug', 'p.name',
            'p.price', 'p.price_discount', 'p.rating',
            'pi.image_url as cover'
        )
        ->orderBy('p.id', 'desc');

    if ($keyword !== '') {
        $base->where('p.name', 'like', "%{$keyword}%");
    }

    if ($category !== '') {
        $base->where('p.category_id', $category);
    }

    $total    = (clone $base)->count();
    $products = (clone $base)->limit($perPage)->offset($offset)->get();

    $products->transform(function ($item) {
        $item->cover = ($item->cover && trim($item->cover) !== '')
            ? asset('uploads/product/' . basename($item->cover))
            : asset('uploads/product/no-image.png');

        $item->discount_percent = 0;
        if (!empty($item->price_discount) && $item->price_discount < $item->price) {
            $item->discount_percent = round((1 - $item->price_discount / $item->price) * 100);
        }
        return $item;
    });

    return response()->json([
        'data'         => $products,
        'total'        => $total,
        'per_page'     => $perPage,
        'current_page' => $page,
        'last_page'    => (int) ceil($total / $perPage),
    ]);
}

public function detail_product(Request $request) {
    try {

        $id = $request->id;

        $product = DB::table('products as p')
            ->leftJoin('categories as c', 'p.category_id', '=', 'c.id')
            ->select(
                'p.*',
                'c.name as category_name'
            )
            ->where('p.id', $id)
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        $images = DB::table('product_images')
            ->where('product_id', $id)
            ->orderBy('id')
            ->get();

        $productSizes = DB::table('product_sizes')
            ->where('product_id', $id)
            ->orderBy('id')
            ->get();

        $youMayLike = DB::table('products as a')
        ->join('product_images as b', function ($join) {
            $join->on('a.id', '=', 'b.product_id')
                    ->whereRaw('b.id = (
                        SELECT MIN(id)
                        FROM product_images
                        WHERE product_id = a.id
                    )');
        })
        ->select('a.*', 'b.image_url')
        ->where('a.id', '!=', $id)
        ->inRandomOrder()
        ->limit(12)
        ->get();

        return response()->json([
            'success'       => true,
            'product'       => $product,
            'images'        => $images,
            'product_sizes' => $productSizes,
            'you_may_like'  => $youMayLike
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

    public function searchPage(Request $request) {
        $data['title']   = 'Pencarian Produk';
        $data['keyword'] = $request->get('q', '');
        return view('marketplace/search', $data);
    }

    public function search(Request $request) {
        $keyword  = trim($request->get('q', ''));
        $filter   = $request->get('filter', 'semua');
        $category = trim($request->get('category', ''));
        $campaign = trim($request->get('campaign', ''));
        $perPage  = 48;
        $page     = max(1, (int) $request->get('page', 1));
        $offset   = ($page - 1) * $perPage;

        $base = DB::table('products as p')
            ->leftJoin('product_images as pi', function ($join) {
                $join->on('p.id', '=', 'pi.product_id')
                     ->where('pi.is_primary', true);
            })
            ->leftJoin('categories as c', 'p.category_id', '=', 'c.id')
            ->select(
                'p.id',
                'p.slug',
                'p.name',
                'p.price',
                'p.price_discount',
                'p.rating',
                'p.created_at',
                'pi.image_url as cover',
                'c.name as category_name'
            );

        if ($campaign !== '') {
            $base->join('product_campaign_items as d', 'p.id', '=', 'd.product_id')
                 ->join('product_campaigns as e', 'e.id', '=', 'd.campaign_id')
                 ->where('e.type', $campaign);
        }

        if ($keyword !== '') {
            $base->where(function ($q) use ($keyword) {
                $q->where('p.name', 'like', "%{$keyword}%")
                  ->orWhere('c.name', 'like', "%{$keyword}%");
            });
        }

        if ($category !== '' && $category !== 'semua') {
            $base->where('c.name', $category);
        }

        switch ($filter) {
            case 'termurah':
                $base->orderBy(DB::raw('COALESCE(p.price_discount, p.price)'));
                break;
            case 'terbaru':
            default:
                $base->orderByDesc('p.created_at');
                break;
        }

        $total    = (clone $base)->count();
        $products = (clone $base)->limit($perPage)->offset($offset)->get();

        $products->transform(function ($item) {
            $item->cover = ($item->cover && trim($item->cover) !== '')
                ? asset('uploads/product/' . basename($item->cover))
                : 'https://placehold.co/400x400?text=No+Image';

            $item->discount_percent = 0;
            if (!empty($item->price) && !empty($item->price_discount) && $item->price_discount < $item->price) {
                $item->discount_percent = round((1 - $item->price_discount / $item->price) * 100);
            }

            return $item;
        });

        return response()->json([
            'data'         => $products,
            'total'        => $total,
            'per_page'     => $perPage,
            'current_page' => $page,
            'last_page'    => (int) ceil($total / $perPage),
            'keyword'      => $keyword,
        ]);
    }

public function cart() {
    $data['title'] = 'My Cart';
    return view('marketplace.cart', $data);
}

public function checkout() {
    $data['title'] = 'Checkout';
    return view('marketplace.checkout', $data);
}

private function getGuestToken(Request $request) {
    return $request->header('X-Guest-Token') ?? $request->get('guest_token', '');
}

public function cartAdd(Request $request) {
    $token      = $this->getGuestToken($request);
    $product_id = $request->product_id;
    $quantity   = max(1, (int) $request->get('quantity', 1));
    $size       = $request->get('size');
    $warna      = $request->get('warna');
    $style      = $request->get('style');

    if (!$token || !$product_id) {
        return response()->json(['success' => false, 'message' => 'Data tidak valid'], 422);
    }

    $product = DB::table('products')->where('id', $product_id)->first();
    if (!$product) {
        return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan'], 404);
    }

    // if (!empty($product->size) && !$size) {
    //     return response()->json(['success' => false, 'message' => 'Pilih ukuran terlebih dahulu'], 422);
    // }
    
    if (!empty($product->warna) && !$warna) {
        return response()->json(['success' => false, 'message' => 'Pilih warna terlebih dahulu'], 422);
    }
    if (!empty($product->style) && !$style) {
        return response()->json(['success' => false, 'message' => 'Pilih style terlebih dahulu'], 422);
    }

    $existing = DB::table('carts')
        ->where('product_id', $product_id)
        ->where('size', $size)
        ->where('warna', $warna)
        ->where('style', $style)
        ->first();

    if ($existing) {
        DB::table('carts')
            ->where('id', $existing->id)
            ->update([
                'quantity'   => $existing->quantity + $quantity,
                'updated_at' => now(),
            ]);
    } else {
        DB::table('carts')->insert([
            'user_id'     => auth()->user()->id,
            'product_id'  => $product_id,
            'size'        => $size,
            'warna'       => $warna,
            'style'       => $style,
            'quantity'    => $quantity,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
    }

    $count = DB::table('carts')->where('user_id', auth()->user()->id)->sum('quantity');
    return response()->json([
        'success' => true,
        'message' => 'Produk ditambahkan ke keranjang',
        'count'   => $count,
        'cart_count' => cart_count(),
    ]);
}

public function cartList(Request $request)
{
    if (!Auth::check()) {
        return response()->json([
            'data' => [],
            'total' => 0
        ]);
    }

    $items = DB::table('carts as c')
        ->join('products as p', 'c.product_id', '=', 'p.id')

        ->leftJoin('product_sizes as ps', function ($join) {
            $join->on('ps.product_id', '=', 'p.id')
                 ->on('ps.size', '=', 'c.size');
        })

        ->leftJoin('product_images as pi', function ($join) {
            $join->on('p.id', '=', 'pi.product_id')
                 ->where('pi.is_primary', true);
        })

        ->select(
            'c.id as cart_id',
            'c.quantity',
            'c.size',
            'c.warna',
            'c.style',

            'p.id as product_id',
            'p.name',
            'p.stock',
            'p.is_preorder',

            'p.price',
            'p.price_discount',

            'ps.price as size_price',
            'ps.price_discount as size_price_discount',

            'pi.image_url as cover',

            DB::raw("
                CASE
                    WHEN ps.id IS NOT NULL THEN
                        COALESCE(
                            NULLIF(ps.price_discount, 0),
                            ps.price
                        )
                    ELSE
                        COALESCE(
                            NULLIF(p.price_discount, 0),
                            p.price
                        )
                END as final_price
            "),

            DB::raw("
                CASE
                    WHEN ps.id IS NOT NULL THEN
                        ps.price
                    ELSE
                        p.price
                END as original_price
            ")
        )

        ->where('c.user_id', auth()->user()->id)
        ->orderByDesc('c.id')
        ->get();

    $items->transform(function ($item) {

        $item->cover = ($item->cover && trim($item->cover) !== '')
            ? asset('uploads/product/' . basename($item->cover))
            : asset('uploads/product/no-image.png');

        $item->subtotal = $item->final_price * $item->quantity;

        return $item;
    });

    $total = $items->sum('subtotal');

    return response()->json([
        'success' => true,
        'data'    => $items,
        'total'   => $total,
        'count'   => $items->sum('quantity'),
    ]);
}

public function cartUpdate(Request $request) {

    $cart_id  = $request->cart_id;
    $quantity = max(1, (int) $request->quantity);

    DB::table('carts')
        ->where('id', $cart_id)
        ->update(['quantity' => $quantity, 'updated_at' => now()]);

    return response()->json(['success' => true]);
}

public function cartRemove(Request $request, $id) {

    DB::table('carts')
        ->where('id', $id)
        ->delete();

    $count = DB::table('carts')->where('id', $id)->sum('quantity');

    return response()->json(['success' => true, 'count' => $count]);
}

public function cartCount()
{
    return response()->json([
        'count' => cart_count()
    ]);
}

public function checkoutProcess(Request $request) {
    $user_id = auth()->check() ? auth()->id() : null;

    $request->validate([
        'customer_name'    => 'required|string|max:100',
        'customer_phone'   => 'required|string|max:20',
        'customer_address' => 'required|string',
        'location_type' => 'required|string',
        'province'   => 'required',
        'city'       => 'required',
        'district'   => 'required',
        'village'    => 'required',
        'postal_code'=> 'required',
        'courier'    => 'required',

    ]);

    $cartItems = DB::table('carts as c')
        ->join('products as p', 'c.product_id', '=', 'p.id')
        ->leftJoin('product_sizes as ps', function ($join) {
            $join->on('c.product_id', '=', 'ps.product_id')
                ->on('c.size', '=', 'ps.size');
        })
        ->leftJoin('product_images as pi', function ($join) {
            $join->on('p.id', '=', 'pi.product_id')
                ->where('pi.is_primary', true);
        })
        ->select(
            'c.*',
            'c.size',
            'c.warna',
            'c.style',
            'p.name',
             DB::raw('COALESCE(ps.price_discount, p.price_discount) as price_discount'),
            'pi.image_url as cover'
        )
        ->where('c.user_id', auth()->user()->id)
        ->get();

    if ($cartItems->isEmpty()) {
        return response()->json(['success' => false, 'message' => 'Keranjang kosong'], 422);
    }

    $total = $cartItems->sum(function ($item) {
        return $item->price_discount * $item->quantity;
    });

    $orderCode = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

    $shippingCost = 15000;
    $orderId = DB::table('orders')->insertGetId([
        'user_id'          => $user_id,
        'order_code'       => $orderCode,
        'customer_name'    => $request->customer_name,
        'customer_phone'   => $request->customer_phone,
        'customer_address' => $request->customer_address,
        'location_type'    => $request->location_type,
        'province'         => $request->province,
        'city'             => $request->city,
        'district'         => $request->district,
        'village'          => $request->village,
        'postal_code'      => $request->postal_code,
        'courier'         => $request->courier,
        'courier_service' => $request->courier_service,
        'shipping_cost'   => (int) $request->shipping_cost,
        'total_price'     => $total + $request->shipping_cost,
        'notes'            => $request->notes ?? null,
        'status'           => 'pending',
        'created_at'       => now(),
    ]);

    foreach ($cartItems as $item) {

        $cover = ($item->cover && trim($item->cover) !== '')
            ? asset('uploads/product/' . basename($item->cover))
            : null;

            DB::table('order_items')->insert([
                'order_id'      => $orderId,
                'product_id'    => $item->product_id,
                'product_name'  => $item->name,
                'product_cover' => $cover,
                'size'          => $item->size,
                'warna'         => $item->warna,
                'style'         => $item->style,
                'price'         => $item->price_discount,
                'quantity'      => $item->quantity,
            ]);
    }

    DB::table('carts')->where('user_id', auth()->user()->id)->delete();

    // Notifikasi per-user: checkout berhasil
    createNotification(
        $user_id,
        'Pesanan Berhasil Dibuat',
        'Pesanan ' . $orderCode . ' berhasil dibuat. Total Rp ' . number_format($total + $request->shipping_cost, 0, ',', '.') . '. Menunggu konfirmasi admin.',
        'fas fa-shopping-bag',
        'success'
    );

    // Notifikasi Admin (non-blocking) — pesanan baru
    createAdminNotification(
        'Pesanan Baru: ' . $orderCode,
        'Pesanan ' . $orderCode . ' dari ' . $request->customer_name . ' (' . $request->customer_phone . ') — Total Rp ' . number_format($total + $request->shipping_cost, 0, ',', '.'),
        'fas fa-shopping-cart',
        'warning',
        'order',
        '/orders',
        $orderId
    );

    return response()->json([
        'success'    => true,
        'message'    => 'Pesanan berhasil dibuat',
        'order_code' => $orderCode,
    ]);
}

 // ══════════════════════════════════════════════
// PAGE — Order Success
// ══════════════════════════════════════════════
public function orderSuccess($order_code) {

    // Ambil data order
    $order = DB::table('orders')
        ->where('order_code', $order_code)
        ->first();

    // Ambil item order
    $items = DB::table('order_items')
        ->where('order_id', $order->id)
        ->get();

    $data['title']      = 'Pesanan Berhasil';
    $data['order_code'] = $order_code;
    $data['order']      = $order;
    $data['items']      = $items;

    return view('marketplace.order_success', $data);
}

public function trackOrder() {
    $data['title'] = 'Lacak Pesanan';
    return view('marketplace.order_track', $data);
}

public function trackOrderData(Request $request) {

    $request->validate([
        'order_code' => 'required|string',
        'phone'      => 'nullable|string',   // ← jadikan nullable
    ]);

    $query = Order::with(['items.product', 'trackings'])
        ->where('order_code', $request->order_code);

    if ($request->filled('phone')) {
        $query->where('customer_phone', $request->phone);
    }

    $order = $query->first();

    if (!$order) {
        return response()->json(['success' => false, 'message' => 'Pesanan tidak ditemukan.'], 404);
    }

    $items = DB::table('order_items')
        ->where('order_id', $order->id)
        ->get();

    // ── Ambil tracking dari DB ────────────────────────────
    $trackings = DB::table('order_trackings')
        ->where('order_id', $order->id)
        ->orderBy('created_at', 'asc')
        ->get();

    // ── Definisi semua step ───────────────────────────────
    $allSteps = [
        'pending'   => ['label' => 'Menunggu Konfirmasi', 'icon' => 'fas fa-clock',        'color' => '#ffc107'],
        'confirmed' => ['label' => 'Pesanan Dikonfirmasi', 'icon' => 'fas fa-check-circle', 'color' => '#17a2b8'],
        'shipping'  => ['label' => 'Sedang Dikirim',       'icon' => 'fas fa-truck',        'color' => '#007bff'],
        'delivered' => ['label' => 'Pesanan Diterima',     'icon' => 'fas fa-box-open',     'color' => '#28a745'],
        'cancelled' => ['label' => 'Dibatalkan',           'icon' => 'fas fa-times-circle', 'color' => '#dc3545'],
    ];

    $statusOrder = ['pending', 'confirmed', 'shipping', 'delivered'];

    return response()->json([
        'success'      => true,
        'order'        => $order,
        'items'        => $items,
        'trackings'    => $trackings,
        'all_steps'    => $allSteps,
        'status_order' => $statusOrder,
    ]);
}

// PROVINSI
public function getProvinces() {
    $data = file_get_contents('https://emsifa.github.io/api-wilayah-indonesia/api/provinces.json');
    return response($data)->header('Content-Type', 'application/json');
}

// KOTA
public function getCities($province_id) {
    $url = "https://emsifa.github.io/api-wilayah-indonesia/api/regencies/{$province_id}.json";
    $data = file_get_contents($url);
    return response($data)->header('Content-Type', 'application/json');
}

// KECAMATAN
public function getDistricts($city_id) {
    $url = "https://emsifa.github.io/api-wilayah-indonesia/api/districts/{$city_id}.json";
    $data = file_get_contents($url);
    return response($data)->header('Content-Type', 'application/json');
}

// KELURAHAN
public function getVillages($district_id) {
    $url = "https://emsifa.github.io/api-wilayah-indonesia/api/villages/{$district_id}.json";
    $data = file_get_contents($url);
    return response($data)->header('Content-Type', 'application/json');
}

public function getOngkir_terakhir(Request $request)
{
    $token = $request->header('X-Guest-Token');

    if (!$token) {
        return response()->json([]);
    }

    $weight = $this->getTotalWeight($token);

    if ($weight <= 0) {
        return response()->json([]);
    }

    $kg = ceil($weight / 1000);

    $couriers = DB::table('couriers')
        ->where('is_active', 1)
        ->get();

    $results = [];

    foreach ($couriers as $courier) {

        $services = DB::table('courier_services')
            ->where('courier_id', $courier->id)
            ->get();

        $costs = [];

        foreach ($services as $service) {

            $costValue = max($service->price_per_kg * $kg, $service->min_price);

            $costs[] = [
                'service' => $service->service,
                'etd' => $service->estimated_days,
                'cost' => [
                    [
                        'value' => $costValue
                    ]
                ]
            ];
        }

        if (!empty($costs)) {
            $results[] = [
                'name' => $courier->name,
                'code' => $courier->code,
                'costs' => $costs
            ];
        }
    }

    return response()->json($results);
}

//Pilihan Kurir
public function getOngkir(Request $request) {
    $token = $request->header('X-Guest-Token');

    if (!$token) {
        return response()->json([]);
    }

    $weight = $this->getTotalWeight($token);

    if ($weight <= 0) {
        return response()->json([]);
    }

    $kg = ceil($weight / 1000);

    $couriers = DB::table('couriers')
        ->where('is_active', 1)
        ->get();

    $results = [];

    foreach ($couriers as $courier) {

        $services = DB::table('courier_services')
            ->where('courier_id', $courier->id)
            ->get();

        $costs = [];

        foreach ($services as $service) {

            $costValue = max($service->price_per_kg * $kg, $service->min_price);

            $costs[] = [
                'service' => $service->service,
                'etd' => $service->estimated_days,
                'cost' => [
                    [
                        'value' => $costValue
                    ]
                ]
            ];
        }

        if (!empty($costs)) {
            $results[] = [
                'name' => $courier->name,
                'code' => $courier->code,
                'costs' => $costs
            ];
        }
    }

    return response()->json($results);
}

public function getOngkir_old(Request $request)
{
    $token = $request->header('X-Guest-Token');
    $destination = $request->destination;

    // Validasi token & destination
    if (!$token || !$destination) {
        return response()->json([
            'success' => false,
            'message' => 'Token atau destination kosong'
        ], 400);
    }

    // Ambil total berat cart
    $weight = $this->getTotalWeight($token);

    if ($weight <= 0) {
        return response()->json([
            'success' => false,
            'message' => 'Berat produk tidak valid'
        ], 400);
    }

    // Minimal 1000 gram
    $weight = max($weight, 1000);

    // Ambil API Key dari .env
    $apiKey = env('RAJAONGKIR_API_KEY');

    // Origin City RajaOngkir
    $origin = env('RAJAONGKIR_ORIGIN_CITY', 101);

    // Courier Starter Package
    $couriers = ['jne', 'pos', 'tiki'];

    $results = [];

    foreach ($couriers as $courier) {

        try {

            $response = Http::timeout(15)
                ->withHeaders([
                    'key' => $apiKey
                ])
                ->post('https://api.rajaongkir.com/starter/cost', [
                    'origin'      => $origin,
                    'destination' => $destination,
                    'weight'      => $weight,
                    'courier'     => $courier
                ]);

            // Jika request sukses
            if ($response->successful()) {

                $data = $response->json();

                if (isset($data['rajaongkir']['results'][0])) {
                    $results[] = $data['rajaongkir']['results'][0];
                }

            } else {

                // Simpan error response
                Log::error('RajaOngkir Error: ' . $response->body());

            }

        } catch (\Exception $e) {

            // Simpan exception
            Log::error('RajaOngkir Exception: ' . $e->getMessage());

        }

    }

    return response()->json([
        'success' => true,
        'weight'  => $weight,
        'results' => $results
    ]);
}

private function getTotalWeight($token)
{
    $totalWeight = DB::table('carts as c')
        ->join('products as p', 'c.product_id', '=', 'p.id')
        ->selectRaw('SUM(COALESCE(p.weight, 500) * c.quantity) as total_weight')
        ->where('c.user_id', auth()->user()->id)
        ->value('total_weight');

    return $totalWeight ?? 1000;
}

}
