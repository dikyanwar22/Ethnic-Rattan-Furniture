<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CourierController extends Controller
{
    // ══════════════════════════════════════════════
    // PAGE
    // ══════════════════════════════════════════════
    public function index() {
        $data['title'] = 'Kurir';
        return view('admin.courier.index', $data);
    }

    // ══════════════════════════════════════════════
    // DATATABLE KURIR
    // ══════════════════════════════════════════════
    public function data() {
        $couriers = DB::table('couriers')->orderBy('id')->get();

        $result = $couriers->map(function ($item, $index) {

            $totalLayanan = DB::table('courier_services')
                ->where('courier_id', $item->id)
                ->count();

            $statusBadge = $item->is_active
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Nonaktif</span>';

            $toggleBtn = $item->is_active
                ? '<button class="btn btn-sm btn-warning btn-toggle" data-id="'.$item->id.'" title="Nonaktifkan">
                       <i class="fas fa-toggle-on"></i>
                   </button>'
                : '<button class="btn btn-sm btn-success btn-toggle" data-id="'.$item->id.'" title="Aktifkan">
                       <i class="fas fa-toggle-off"></i>
                   </button>';

            return [
                'no'       => $index + 1,
                'name'     => '
                    <div>
                        <strong>'.$item->name.'</strong><br>
                        <small class="text-muted">Kode: <code>'.$item->code.'</code></small>
                    </div>
                ',
                'layanan'  => '<span class="badge badge-info">'.$totalLayanan.' layanan</span>',
                'status'   => $statusBadge,
                'action'   => '
                    <div class="btn-group btn-group-sm">
                        '.$toggleBtn.'
                        <button class="btn btn-info btn-layanan"
                            data-id="'.$item->id.'"
                            data-name="'.$item->name.'">
                            <i class="fas fa-list"></i> Layanan
                        </button>
                        <button class="btn btn-warning btn-edit"
                            data-id="'.$item->id.'"
                            data-name="'.e($item->name).'"
                            data-code="'.e($item->code).'"
                            data-active="'.$item->is_active.'">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-danger btn-delete"
                            data-id="'.$item->id.'"
                            data-name="'.e($item->name).'">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                '
            ];
        });

        return response()->json(['data' => $result]);
    }

    // ══════════════════════════════════════════════
    // CRUD KURIR
    // ══════════════════════════════════════════════
    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:100',
            'code' => 'required|string|max:50|unique:couriers,code',
        ]);

        DB::table('couriers')->insert([
            'name'       => $request->name,
            'code'       => strtolower($request->code),
            'is_active'  => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Kurir berhasil ditambahkan']);
    }

    public function update(Request $request, $id) {
        $request->validate([
            'name' => 'required|string|max:100',
            'code' => 'required|string|max:50|unique:couriers,code,'.$id,
        ]);

        DB::table('couriers')->where('id', $id)->update([
            'name'       => $request->name,
            'code'       => strtolower($request->code),
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Kurir berhasil diupdate']);
    }

    public function destroy($id) {
        // Hapus layanan dulu
        DB::table('courier_services')->where('courier_id', $id)->delete();
        DB::table('couriers')->where('id', $id)->delete();

        return response()->json(['success' => true, 'message' => 'Kurir berhasil dihapus']);
    }

    public function toggle($id) {
        $courier = DB::table('couriers')->where('id', $id)->first();
        $newStatus = $courier->is_active ? 0 : 1;

        DB::table('couriers')->where('id', $id)->update([
            'is_active'  => $newStatus,
            'updated_at' => now(),
        ]);

        $msg = $newStatus ? 'Kurir diaktifkan' : 'Kurir dinonaktifkan';
        return response()->json(['success' => true, 'message' => $msg]);
    }

    // ══════════════════════════════════════════════
    // LAYANAN
    // ══════════════════════════════════════════════
    public function services($courier_id) {
        $services = DB::table('courier_services')
            ->where('courier_id', $courier_id)
            ->orderBy('id')
            ->get();

        return response()->json(['success' => true, 'data' => $services]);
    }

    public function serviceStore(Request $request) {
        $request->validate([
            'courier_id'     => 'required|exists:couriers,id',
            'service'        => 'required|string|max:50',
            'price_per_kg'   => 'required|numeric|min:0',
            'min_price'      => 'required|numeric|min:0',
            'estimated_days' => 'nullable|string|max:50',
        ]);

        DB::table('courier_services')->insert([
            'courier_id'     => $request->courier_id,
            'service'        => strtoupper($request->service),
            'price_per_kg'   => $request->price_per_kg,
            'min_price'      => $request->min_price,
            'estimated_days' => $request->estimated_days ?? null,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Layanan berhasil ditambahkan']);
    }

    public function serviceUpdate(Request $request, $id) {
        $request->validate([
            'service'        => 'required|string|max:50',
            'price_per_kg'   => 'required|numeric|min:0',
            'min_price'      => 'required|numeric|min:0',
            'estimated_days' => 'nullable|string|max:50',
        ]);

        DB::table('courier_services')->where('id', $id)->update([
            'service'        => strtoupper($request->service),
            'price_per_kg'   => $request->price_per_kg,
            'min_price'      => $request->min_price,
            'estimated_days' => $request->estimated_days ?? null,
            'updated_at'     => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Layanan berhasil diupdate']);
    }

    public function serviceDestroy($id) {
        DB::table('courier_services')->where('id', $id)->delete();
        return response()->json(['success' => true, 'message' => 'Layanan berhasil dihapus']);
    }
}