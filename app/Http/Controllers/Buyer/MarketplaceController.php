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
        return view('marketplace/index', $data);
    }

    public function home() {

        $products = DB::table('products as p')
            ->leftJoin('product_images as pi', function($join){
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
    
        $flashSale = (clone $products)
            ->join('product_campaign_items as pci', 'p.id', '=', 'pci.product_id')
            ->join('product_campaigns as pc', 'pc.id', '=', 'pci.campaign_id')
            ->where('pc.type', 'flash_sale')
            ->whereRaw('NOW() BETWEEN pc.start_date AND pc.end_date')
            ->get();
    
        $popular = (clone $products)
            ->join('product_campaign_items as pci', 'p.id', '=', 'pci.product_id')
            ->join('product_campaigns as pc', 'pc.id', '=', 'pci.campaign_id')
            ->where('pc.type', 'popular')
            ->get();
    
        return response()->json([
            'flash_sale' => $flashSale,
            'popular' => $popular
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

}
