<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
class SettingController extends Controller
{
    public function carousel()
    {
        $data['title'] = 'Carousel';
        return view('admin.setting.carousel', $data);
    }

    public function carouselData() {
        $data = DB::table('carousel')->orderBy('id', 'desc')->get();

        $result = $data->map(function ($item, $index) {
            return [
                'no' => $index + 1,
                'image' => '<img src="'.asset('uploads/carousel/'.$item->image).'" width="120">',
                'action' => '
                    <button class="btn btn-sm btn-warning btn-edit" 
                        data-id="'.$item->id.'"
                        data-image="'.asset('uploads/carousel/'.$item->image).'">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger btn-delete" data-id="'.$item->id.'">
                        <i class="fas fa-trash"></i>
                    </button>'
            ];
        });

        return response()->json(['data' => $result]);
    }

    public function carouselStore(Request $request) {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $file = $request->file('image');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads/carousel'), $filename);

        DB::table('carousel')->insert([
            'image' => $filename,
            'created_by' => auth()->id(),
            'created_at' => now()
        ]);

        return response()->json(['success' => true, 'message' => 'Berhasil ditambahkan']);
    }

    public function carouselUpdate(Request $request, $id)
    {
        $data = [];
    
        if ($request->hasFile('image')) {
    
            $old = DB::table('carousel')->where('id', $id)->first();
    
            // hapus gambar lama
            if ($old && $old->image) {
                $path = public_path('uploads/carousel/' . $old->image);
    
                if (File::exists($path)) {
                    File::delete($path);
                }
            }
    
            // upload baru
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/carousel'), $filename);
    
            $data['image'] = $filename;
        }
    
        $data['updated_by'] = auth()->id();
        $data['updated_at'] = now();
    
        DB::table('carousel')->where('id', $id)->update($data);
    
        return response()->json([
            'success' => true,
            'message' => 'Berhasil diupdate'
        ]);
    }

public function carouselDestroy($id)
{
    $data = DB::table('carousel')->where('id', $id)->first();

    if ($data && $data->image) {
        $path = public_path('uploads/carousel/' . $data->image);

        if (File::exists($path)) {
            File::delete($path);
        }
    }

    DB::table('carousel')->where('id', $id)->delete();

    return response()->json([
        'success' => true,
        'message' => 'Berhasil dihapus'
    ]);
}

public function campaign()
    {
        $data['title'] = 'Manajemen Campaign';
        return view('admin.setting.campaign', $data);
    }

    public function campaignData()
{
    $data = DB::table('product_campaigns')
        ->orderBy('id', 'desc')
        ->get();

    $result = $data->map(function ($item, $index) {
        $now = now();
        
        // Badge status waktu
        if ($item->start_date && $item->end_date) {
            $start = \Carbon\Carbon::parse($item->start_date);
            $end   = \Carbon\Carbon::parse($item->end_date);

            if ($now->lt($start)) {
                $badge = '<span class="badge badge-secondary">Belum Mulai</span>';
            } elseif ($now->between($start, $end)) {
                $badge = '<span class="badge badge-success">Aktif</span>';
            } else {
                $badge = '<span class="badge badge-danger">Selesai</span>';
            }
        } else {
            $badge = '<span class="badge badge-info">Permanen</span>';
        }

        // Badge type
        $typeColors = [
            'flash_sale' => 'danger',
            'popular'    => 'primary',
            'terlaris'   => 'warning',
            'promo'      => 'success',
        ];
        $typeColor = $typeColors[$item->type] ?? 'secondary';
        $typeBadge = '<span class="badge badge-' . $typeColor . '">' . ucfirst($item->type) . '</span>';

        // Toggle Active/Inactive
        $checked = $item->is_active ? 'checked' : '';
        $toggleSwitch = '
            <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input toggle-active" 
                       id="toggle-' . $item->id . '" 
                       data-id="' . $item->id . '" ' . $checked . '>
                <label class="custom-control-label" for="toggle-' . $item->id . '"></label>
            </div>';

        return [
            'no'         => $index + 1,
            'name'       => $item->name,
            'type'       => $typeBadge,
            'start_date' => $item->start_date ? \Carbon\Carbon::parse($item->start_date)->format('d/m/Y H:i') : '-',
            'end_date'   => $item->end_date ? \Carbon\Carbon::parse($item->end_date)->format('d/m/Y H:i') : '-',
            'status'     => $badge,
            'is_active'  => $toggleSwitch, // ← TAMBAH
            'action'     => '
                <button class="btn btn-sm btn-warning btn-edit"
                    data-id="'       . $item->id         . '"
                    data-name="'     . htmlspecialchars($item->name) . '"
                    data-type="'     . $item->type       . '"
                    data-start="'    . $item->start_date . '"
                    data-end="'      . $item->end_date   . '">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-danger btn-delete"
                    data-id="' . $item->id . '"
                    data-name="' . htmlspecialchars($item->name) . '">
                    <i class="fas fa-trash"></i>
                </button>',
        ];
    });

    return response()->json(['data' => $result]);
}

public function campaignStore(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'type' => 'required|string|max:100',
        'start_date' => 'nullable|date',
        'end_date' => 'nullable|date|after:start_date',
    ]);

    DB::table('product_campaigns')->insert([
        'name'       => $request->name,
        'type'       => $request->type,
        'is_active'  => 1, // ← default aktif
        'start_date' => $request->start_date,
        'end_date'   => $request->end_date,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Campaign berhasil ditambahkan',
    ]);
}

public function campaignUpdate(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'type' => 'required|string|max:100',
        'start_date' => 'nullable|date',
        'end_date' => 'nullable|date|after:start_date',
    ]);

    DB::table('product_campaigns')->where('id', $id)->update([
        'name'       => $request->name,
        'type'       => $request->type,
        'start_date' => $request->start_date,
        'end_date'   => $request->end_date,
        'updated_at' => now(),
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Campaign berhasil diupdate',
    ]);
}

// ← TAMBAH METHOD INI
public function campaignToggle($id)
{
    $campaign = DB::table('product_campaigns')->where('id', $id)->first();
    
    if (!$campaign) {
        return response()->json([
            'success' => false,
            'message' => 'Campaign tidak ditemukan',
        ], 404);
    }

    $newStatus = !$campaign->is_active;

    DB::table('product_campaigns')->where('id', $id)->update([
        'is_active'  => $newStatus,
        'updated_at' => now(),
    ]);

    $statusText = $newStatus ? 'diaktifkan' : 'dinonaktifkan';

    return response()->json([
        'success' => true,
        'message' => "Campaign berhasil {$statusText}",
        'is_active' => $newStatus,
    ]);
}

public function campaignDelete($id)
{
    // Cek apakah campaign memiliki produk
    $hasProducts = DB::table('product_campaign_items')
        ->where('campaign_id', $id)
        ->exists();

    if ($hasProducts) {
        return response()->json([
            'success' => false,
            'message' => 'Campaign tidak dapat dihapus karena masih memiliki produk',
        ], 422);
    }

    DB::table('product_campaigns')->where('id', $id)->delete();

    return response()->json([
        'success' => true,
        'message' => 'Campaign berhasil dihapus',
    ]);
}

public function message() {
    $data['title'] = 'Inbox';
    return view('admin.setting.message', $data);
}

public function get_message(Request $request) {
    $query = DB::table('contact_messages')->orderBy('created_at', 'desc');

    $total = $query->count();

    $rows = $query->offset($request->start)
                  ->limit($request->length)
                  ->get();

    $data = [];
    foreach ($rows as $i => $row) {
        $badgeColor = match($row->topik) {
            'Pesanan & Pengiriman'  => 'primary',
            'Pembayaran & Tagihan'  => 'warning',
            'Pengembalian Barang'   => 'danger',
            'Akun & Keamanan'       => 'dark',
            'Kemitraan Seller'      => 'success',
            default                 => 'secondary',
        };

        $data[] = [
            'no'         => $request->start + $i + 1,
            'nama'       => e($row->nama),
            'kontak'     => e($row->kontak),
            'topik'      => '<span class="badge badge-'.$badgeColor.'">'.e($row->topik).'</span>',
            'pesan'      => '<span class="text-truncate d-inline-block" style="max-width:220px;" title="'.e($row->pesan).'">'.e($row->pesan).'</span>',
            'created_at' => \Carbon\Carbon::parse($row->created_at)->format('d M Y, H:i'),
            'action'     => '
                <button class="btn btn-sm btn-info btn-detail"
                    data-id="'.$row->id.'"
                    data-nama="'.e($row->nama).'"
                    data-kontak="'.e($row->kontak).'"
                    data-topik="'.e($row->topik).'"
                    data-pesan="'.e($row->pesan).'"
                    data-waktu="'.\Carbon\Carbon::parse($row->created_at)->format('d M Y, H:i').'"
                    data-ip="'.e($row->ip_address).'">
                    <i class="fas fa-eye"></i>
                </button>
                <button class="btn btn-sm btn-danger btn-delete" data-id="'.$row->id.'">
                    <i class="fas fa-trash"></i>
                </button>
            ',
        ];
    }

    return response()->json([
        'draw'            => intval($request->draw),
        'recordsTotal'    => $total,
        'recordsFiltered' => $total,
        'data'            => $data,
    ]);
}

public function delete_message(Request $request) {
    DB::table('contact_messages')->where('id', $request->id)->delete();
    return response()->json(['success' => true, 'message' => 'Pesan berhasil dihapus.']);
}

}
