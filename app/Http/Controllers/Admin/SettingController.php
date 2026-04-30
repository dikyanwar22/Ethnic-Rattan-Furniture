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

public function flash_sale()
{
    $data['title'] = 'Flash Sale';
    return view('admin.setting.flash_sale', $data);
}

public function flashSaleData()
{
    $data = DB::table('product_campaigns')
        ->where('type', 'flash_sale')
        ->orderBy('id', 'desc')
        ->get();

    $result = $data->map(function ($item, $index) {
        $now       = now();
        $start     = \Carbon\Carbon::parse($item->start_date);
        $end       = \Carbon\Carbon::parse($item->end_date);

        if ($now->lt($start)) {
            $badge = '<span class="badge badge-secondary">Belum Mulai</span>';
        } elseif ($now->between($start, $end)) {
            $badge = '<span class="badge badge-success">Aktif</span>';
        } else {
            $badge = '<span class="badge badge-danger">Selesai</span>';
        }

        return [
            'no'         => $index + 1,
            'name'       => $item->name,
            'type'       => '<span class="badge badge-info">' . $item->type . '</span>',
            'start_date' => $item->start_date,
            'end_date'   => $item->end_date,
            'status'     => $badge,
            'action'     => '
                <button class="btn btn-sm btn-warning btn-edit"
                    data-id="'       . $item->id         . '"
                    data-name="'     . $item->name       . '"
                    data-type="'     . $item->type       . '"
                    data-start="'    . $item->start_date . '"
                    data-end="'      . $item->end_date   . '">
                    <i class="fas fa-edit"></i> Edit
                </button>',
        ];
    });

    return response()->json(['data' => $result]);
}

public function flashSaleUpdate(Request $request, $id)
{
    $request->validate([
        'name'       => 'required|string|max:255',
        'type'       => 'required|string|max:100',
        'start_date' => 'required|date',
        'end_date'   => 'required|date|after:start_date',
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
        'message' => 'Flash Sale berhasil diupdate',
    ]);
}

}
