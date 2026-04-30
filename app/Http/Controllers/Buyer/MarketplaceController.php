<?php

namespace App\Http\Controllers\Buyer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Exports\TaskExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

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
    
        // ── Base query produk ────────────────────────────────────
        $products = DB::table('products as p')
            ->leftJoin('product_images as pi', function ($join) {
                $join->on('p.id', '=', 'pi.product_id')
                     ->where('pi.is_primary', true);
            })
            ->select(
                'p.id',
                'p.slug',
                'p.name',
                'p.price',
                'p.price_discount',
                'pi.image_url as cover'
            );
    
        // ── Flash Sale ───────────────────────────────────────────
        $flashSale = (clone $products)
            ->join('product_campaign_items as pci', 'p.id', '=', 'pci.product_id')
            ->join('product_campaigns as pc', 'pc.id', '=', 'pci.campaign_id')
            ->where('pc.type', 'flash_sale')
            ->whereRaw('NOW() BETWEEN pc.start_date AND pc.end_date')
            ->orderByDesc('p.id')
            ->limit(10)
            ->get();
    
        // ── Popular ──────────────────────────────────────────────
        $popular = (clone $products)
            ->join('product_campaign_items as pci', 'p.id', '=', 'pci.product_id')
            ->join('product_campaigns as pc', 'pc.id', '=', 'pci.campaign_id')
            ->where('pc.type', 'popular')
            ->orderByDesc('p.id')
            ->limit(10)
            ->get();
    
        // ── Fallback cover & hitung diskon ───────────────────────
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
            'carousel'    => $carousel,
            'categories'  => $categories,
            'flash_sale'  => $formatProducts($flashSale),
            'popular'     => $formatProducts($popular),
        ]);
    }

    public function detail($id) {
        $data['title'] = 'Detail Product';
        return view('marketplace/detail', $data);
    }

    public function detail_product(Request $request) {

        $id = $request->id;
    
        // ambil produk
        $product = DB::table('products as p')
            ->leftJoin('categories as c', 'p.category_id', '=', 'c.id')
            ->select('p.*', 'c.name as category_name')
            ->where('p.id', $id)
            ->first();
    
        // ambil semua gambar
        $images = DB::table('product_images')
            ->where('product_id', $id)
            ->get();
    
        return response()->json([
            'product' => $product,
            'images' => $images
        ]);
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
        $perPage  = 50;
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
                'p.created_at',
                'pi.image_url as cover',   // ← sama persis dengan method home()
                'c.name as category_name'
            );
    
        if ($keyword !== '') {
            $base->where(function ($q) use ($keyword) {
                $q->where('p.name', 'like', "%{$keyword}%")
                  ->orWhere('c.name', 'like', "%{$keyword}%");
                  // ↑ hapus p.description karena kolom itu belum tentu ada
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
            if (
                !empty($item->price) &&
                !empty($item->price_discount) &&
                $item->price_discount < $item->price
            ) {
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

}
