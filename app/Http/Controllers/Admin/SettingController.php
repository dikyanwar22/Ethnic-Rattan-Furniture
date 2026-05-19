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

}
