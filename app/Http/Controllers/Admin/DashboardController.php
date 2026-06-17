<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        if (auth()->check() && auth()->user()->level_id != 1) {
            return redirect('/');
        }

        $data['title'] = 'Dashboard';
        return view('admin.dashboard', $data);
    }

    public function get() {

        $totalKategori     = DB::table('categories')->count();
        $totalProduk       = DB::table('products')->count();
        $totalMenunggu     = DB::table('orders')->where('status', 'pending')->count();
        $totalDikonfirmasi = DB::table('orders')->where('status', 'confirmed')->count();
    
        // ── Grafik penjualan 30 hari terakhir ────────────────
        $penjualan = DB::table('orders')
            ->selectRaw('DATE(created_at) as tanggal, SUM(total_price) as total, COUNT(id) as jumlah')
            ->where('created_at', '>=', now()->subDays(29)->startOfDay())
            ->where('status', '!=', 'cancelled')
            ->groupByRaw('DATE(created_at)')
            ->orderBy('tanggal', 'asc')
            ->get();
    
        // ── Generate 30 hari lengkap (isi 0 jika tidak ada order) ──
        $labels = [];
        $totals = [];
        $counts = [];
    
        for ($i = 29; $i >= 0; $i--) {
            $tgl    = now()->subDays($i)->format('Y-m-d');
            $label  = now()->subDays($i)->format('d M');
            $found  = $penjualan->firstWhere('tanggal', $tgl);
    
            $labels[] = $label;
            $totals[] = $found ? (int) $found->total  : 0;
            $counts[] = $found ? (int) $found->jumlah : 0;
        }
    
        return response()->json([
            'status' => 'success',
            'statistik' => [
                'category'  => $totalKategori,
                'product'   => $totalProduk,
                'waiting'   => $totalMenunggu,
                'confirmed' => $totalDikonfirmasi,
            ],
            'grafik' => [
                'labels' => $labels,
                'totals' => $totals,
                'counts' => $counts,
            ],
        ]);
    }

}
