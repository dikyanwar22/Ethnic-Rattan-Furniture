<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class SiteController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')
            ->orderBy('urutan')
            ->get();

        $totalProducts = Product::count();

        return view('site.index', compact('categories', 'totalProducts'));
    }

    public function katalog()
    {
        $categories = Category::orderBy('urutan')->get();

        $products = Product::with('category')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $catalogProducts = $products->map->toCatalogArray()->values();

        return view('site.katalog', compact('categories', 'products', 'catalogProducts'));
    }

    public function sejarah()
    {
        return view('site.sejarah');
    }

    public function tentang()
    {
        return view('site.tentang');
    }

    public function alamat()
    {
        return view('site.alamat');
    }
}
