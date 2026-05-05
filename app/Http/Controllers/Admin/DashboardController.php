<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        $data['title'] = 'Dashboard';
        return view('admin.dashboard', $data);
    }

    public function get() {

        $totalKategori     = DB::table('categories')->count();
        $totalProduk       = DB::table('products')->count();
        $totalMenunggu     = DB::table('orders')->where('status', 'pending')->count();
        $totalDikonfirmasi = DB::table('orders')->where('status', 'confirmed')->count();
    
        return response()->json([
            'status' => 'success',
            'statistik' => [
                'category'       => $totalKategori,
                'product'     => $totalProduk,
                'waiting' => $totalMenunggu,
                'confirmed'   => $totalDikonfirmasi,
            ],
        ]);
    }

}
