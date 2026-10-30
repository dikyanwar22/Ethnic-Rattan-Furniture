<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    // ===================== CATEGORY =====================

    public function category()
    {
        $data['title'] = 'Kategori Produk';
        return view('admin.product.category', $data);
    }

    public function categoryData()
{
    $categories = DB::table('categories')->orderBy('id', 'desc')->get();

    $result = $categories->map(function ($item, $index) {
        $imgTag = $item->icon
            ? '<img src="' . asset($item->icon) . '" width="40" height="40" style="object-fit:cover;border-radius:50%;">'
            : '<span class="badge badge-secondary">No Icon</span>';

        return [
            'no'     => $index + 1,
            'id'     => $item->id,
            'name'   => $item->name,
            'icon'   => $imgTag,
            'slug'   => $item->slug,
            'action' =>
                '<button class="btn btn-sm btn-warning btn-edit-category"
                data-id="' . $item->id . '"
                data-name="' . htmlspecialchars($item->name) . '"
                data-icon="' . htmlspecialchars($item->icon ?? '') . '">
                <i class="fa fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-danger btn-delete-category" data-id="' . $item->id . '">
                    <i class="fas fa-trash"></i>
                </button>',
        ];
    });

    return response()->json(['data' => $result]);
}

public function categoryStore(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'icon' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048', // max 2MB
    ]);

    $iconPath = null;

    if ($request->hasFile('icon')) {
        if (!file_exists(public_path('uploads/category'))) {
            mkdir(public_path('uploads/category'), 0755, true);
        }

        $file     = $request->file('icon');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/category'), $filename);
        $iconPath = 'uploads/category/' . $filename;
    }

    DB::table('categories')->insert([
        'name' => $request->name,
        'icon' => $iconPath,
        'slug' => Str::slug($request->name),
    ]);

    return response()->json(['success' => true, 'message' => 'Kategori berhasil ditambahkan']);
}

public function categoryUpdate(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'icon' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $category = DB::table('categories')->where('id', $id)->first();
    if (!$category) {
        return response()->json(['success' => false, 'message' => 'Kategori tidak ditemukan']);
    }

    $updateData = [
        'name' => $request->name,
        'slug' => Str::slug($request->name),
    ];

    if ($request->hasFile('icon')) {
        if (!file_exists(public_path('uploads/category'))) {
            mkdir(public_path('uploads/category'), 0755, true);
        }

        // Hapus icon lama kalau ada
        if ($category->icon && file_exists(public_path($category->icon))) {
            @unlink(public_path($category->icon));
        }

        $file     = $request->file('icon');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/category'), $filename);
        $updateData['icon'] = 'uploads/category/' . $filename;
    }

    DB::table('categories')->where('id', $id)->update($updateData);

    return response()->json(['success' => true, 'message' => 'Kategori berhasil diupdate']);
}

public function categoryDestroy($id)
{
    $category = DB::table('categories')->where('id', $id)->first();

    if ($category && $category->icon && file_exists(public_path($category->icon))) {
        @unlink(public_path($category->icon));
    }

    DB::table('categories')->where('id', $id)->delete();
    return response()->json(['success' => true, 'message' => 'Kategori berhasil dihapus']);
}

    // ===================== PRODUCT =====================
    public function items()
    {
        $data['title'] = 'Produk';
        return view('admin.product.index', $data);
    }

    public function productData(Request $request)
    {
        // Default filter: hari ini
        $dateFrom = $request->input('date_from') ?: now()->toDateString();
        $dateTo   = $request->input('date_to') ?: now()->toDateString();

        try {
            $dateFrom = \Carbon\Carbon::parse($dateFrom)->toDateString();
            $dateTo   = \Carbon\Carbon::parse($dateTo)->toDateString();
        } catch (\Exception $e) {
            $dateFrom = now()->toDateString();
            $dateTo   = now()->toDateString();
        }

        // Jika tanggal terbalik, tukar supaya hasil tetap tampil
        if ($dateFrom > $dateTo) {
            [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
        }

        $products = DB::table('products as p')
            ->leftJoin('categories as c', 'p.category_id', '=', 'c.id')
            ->leftJoin('product_images as pi', function ($join) {
                $join->on('pi.product_id', '=', 'p.id')
                     ->where('pi.is_primary', '=', 1);
            })
            ->leftJoin('product_campaign_items as pc', 'p.id', '=', 'pc.product_id')
            ->leftJoin('product_campaigns AS pcs', 'pc.campaign_id', '=', 'pcs.id')
            ->select(
                'p.id', 'p.name', 'p.price', 'p.price_discount',
                'p.stock', 'p.is_preorder',
                'c.name as category_name',
                'pi.image_url',
                'pcs.name as campaign'
            )
            ->whereDate('p.created_at', '>=', $dateFrom)
            ->whereDate('p.created_at', '<=', $dateTo)
            ->orderBy('p.id', 'desc')
            ->get();

        $result = $products->map(function ($item, $index) {
            $imgTag = $item->image_url
                ? '<img src="' . asset($item->image_url) . '" width="50" height="50" style="object-fit:cover;border-radius:5px;">'
                : '<span class="badge badge-secondary">No Image</span>';

            $preorder = $item->is_preorder
                ? '<span class="badge badge-warning">Pre-order</span>'
                : '<span class="badge badge-success">Ready</span>';

            return [
                'no'         => $index + 1,
                'image'      => $imgTag,
                'name'       => $item->name,
                'campaign'   => $item->campaign,
                'category'   => $item->category_name ?? '-',
                'price'      => 'Rp ' . number_format($item->price, 0, ',', '.'),
                'price_disc' => $item->price_discount
                    ? 'Rp ' . number_format($item->price_discount, 0, ',', '.')
                    : '-',
                'stock'      => $item->stock,
                'preorder'   => $preorder,
                'action'     =>
                    '<a href="' . url('Menu/product/items/' . $item->id . '/edit') . '"
                        class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button class="btn btn-sm btn-danger btn-delete-product"
                        data-id="' . $item->id . '"
                        data-name="' . htmlspecialchars($item->name) . '">
                        <i class="fas fa-trash"></i>
                    </button>',
            ];
        });

        return response()->json(['data' => array_values($result->toArray())]);
    }

    public function create()
    {
        $data['title']      = 'Tambah Produk';
        $data['categories'] = DB::table('categories')->orderBy('name')->get();
        $data['campaigns']  = DB::table('product_campaigns')->orderBy('name')->get();
        return view('admin.product.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'                       => 'required|string|max:255',
            'category_id'                => 'required|integer',
            'price'                      => 'required|numeric|min:0',
            'stock'                      => 'required|integer|min:0',
            'rating'                     => 'required',
            'weight'                     => 'required|integer|min:0',
            'images'                     => 'nullable|array',
            'warna'                      => 'nullable|string|max:500',
            'style'                      => 'nullable|string|max:500'
        ]);

        $productId = DB::table('products')->insertGetId([
            'category_id'    => $request->category_id,
            'name'           => $request->name,
            'slug'           => Str::slug($request->name),
            'description'    => $request->description ?? '',
            'price'          => $request->price,
            'price_discount' => $request->price_discount ?: null,
            'stock'          => $request->stock,
            'weight'         => $request->weight,
            'rating'         => $request->rating,
            'is_preorder'    => $request->has('is_preorder') ? 1 : 0,
            'warna'          => $request->warna ?: null,
            'style'          => $request->style ?: null,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        $files = (array) $request->file('images');

        // ===== Simpan sizes =====
        if ($request->has('sizes') && is_array($request->sizes)) {
            foreach ($request->sizes as $s) {
                if (empty($s['size'])) continue;
                DB::table('product_sizes')->insert([
                    'product_id'     => $productId,
                    'size'           => $s['size'],
                    'price'          => $s['price'] ?? 0,
                    'price_discount' => !empty($s['price_discount']) ? $s['price_discount'] : null,
                    'stock'          => $s['stock'] ?? 0,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);
            }
        }

        // ===== Upload gambar =====
        foreach ((array) $request->file('images') as $index => $file) {
            if (!$file || !$file->isValid()) continue;

            if (!file_exists(public_path('uploads/product'))) {
                mkdir(public_path('uploads/product'), 0755, true);
            }

            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/product'), $filename);

            DB::table('product_images')->insert([
                'product_id' => $productId,
                'image_url'  => 'uploads/product/' . $filename,
                'is_primary' => $index === 0 ? 1 : 0,   // foto pertama jadi primary
                'created_at' => now(),
            ]);
        }

        // ===== Campaign =====
        if ($request->campaign_id) {
            DB::table('product_campaign_items')->insert([
                'product_id'  => $productId,
                'campaign_id' => $request->campaign_id,
            ]);
        }

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }
        return redirect()->route('product.items')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $product = DB::table('products')->where('id', $id)->first();

        if (!$product) {
            return redirect()->route('product.items')->with('error', 'Produk tidak ditemukan.');
        }

        $images = DB::table('product_images')
            ->where('product_id', $id)
            ->orderBy('is_primary', 'desc')
            ->get();

        $campaignItem = DB::table('product_campaign_items')->where('product_id', $id)->first();

        // ===== Load sizes =====
        $sizes = DB::table('product_sizes')->where('product_id', $id)->get();

        $data['title']           = 'Edit Produk';
        $data['product']         = $product;
        $data['images']          = $images;
        $data['categories']      = DB::table('categories')->orderBy('name')->get();
        $data['campaigns']       = DB::table('product_campaigns')->orderBy('name')->get();
        $data['active_campaign'] = $campaignItem ? $campaignItem->campaign_id : null;
        $data['sizes']           = $sizes; // <-- tambahan baru

        return view('admin.product.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'                       => 'required|string|max:255',
            'category_id'                => 'required|integer',
            'price'                      => 'required|numeric|min:0',
            'stock'                      => 'required|integer|min:0',
            'rating'                     => 'required',
            'weight'                     => 'required|integer|min:0',
            'images'                     => 'nullable|array',
            'warna'                      => 'nullable|string|max:500',
            'style'                      => 'nullable|string|max:500',
            'sizes'                      => 'nullable|array',
            'sizes.*.size'               => 'required_with:sizes|string|max:50',
            'sizes.*.price'              => 'required_with:sizes|numeric|min:0',
            'sizes.*.price_discount'     => 'nullable|numeric|min:0',
            'sizes.*.stock'              => 'required_with:sizes|integer|min:0',
        ]);

        // ===== Update produk utama =====
        DB::table('products')->where('id', $id)->update([
            'category_id'    => $request->category_id,
            'name'           => $request->name,
            'slug'           => Str::slug($request->name),
            'description'    => $request->description ?? '',
            'price'          => $request->price,
            'price_discount' => $request->price_discount ?: null,
            'stock'          => $request->stock,
            'weight'         => $request->weight,
            'rating'         => $request->rating,
            'is_preorder'    => $request->has('is_preorder') ? 1 : 0,
            'warna'          => $request->warna ?: null,
            'style'          => $request->style ?: null,
            'updated_at'     => now(),
        ]);

        // ===== Update sizes =====
        // Strategi: kumpulkan ID yang dikirim form, update existing, insert baru, hapus yang hilang
        $submittedIds = [];

        if ($request->has('sizes') && is_array($request->sizes)) {
            foreach ($request->sizes as $s) {
                if (empty($s['size'])) continue;

                $sizeId          = isset($s['id']) && $s['id'] ? (int)$s['id'] : null;
                $priceDiscount   = !empty($s['price_discount']) ? $s['price_discount'] : null;

                if ($sizeId) {
                    // Update existing size
                    $exists = DB::table('product_sizes')
                        ->where('id', $sizeId)
                        ->where('product_id', $id)
                        ->exists();

                    if ($exists) {
                        DB::table('product_sizes')->where('id', $sizeId)->update([
                            'size'           => $s['size'],
                            'price'          => $s['price'] ?? 0,
                            'price_discount' => $priceDiscount,
                            'stock'          => $s['stock'] ?? 0,
                            'updated_at'     => now(),
                        ]);
                        $submittedIds[] = $sizeId;
                    }
                } else {
                    // Insert size baru
                    $newId = DB::table('product_sizes')->insertGetId([
                        'product_id'     => $id,
                        'size'           => $s['size'],
                        'price'          => $s['price'] ?? 0,
                        'price_discount' => $priceDiscount,
                        'stock'          => $s['stock'] ?? 0,
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ]);
                    $submittedIds[] = $newId;
                }
            }
        }

        // Hapus sizes yang tidak ada di form (user menghapus baris di UI)
        DB::table('product_sizes')
            ->where('product_id', $id)
            ->when(!empty($submittedIds), function ($q) use ($submittedIds) {
                $q->whereNotIn('id', $submittedIds);
            })
            ->delete();

        // Kalau sizes kosong sama sekali, hapus semua
        if (empty($submittedIds)) {
            DB::table('product_sizes')->where('product_id', $id)->delete();
        }

        // ===== Upload gambar baru =====
        if ($request->files->has('images') && count($request->file('images')) > 0) {
            if (!file_exists(public_path('uploads/product'))) {
                mkdir(public_path('uploads/product'), 0755, true);
            }

            // Cek apakah sudah ada primary
            $hasPrimary = DB::table('product_images')
                ->where('product_id', $id)
                ->where('is_primary', 1)
                ->exists();

                foreach ((array) $request->file('images') as $index => $file) {
                    if (!$file || !$file->isValid()) continue;
                    
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/product'), $filename);
                    $path = 'uploads/product/' . $filename;
                    
                    $hasPrimary = DB::table('product_images')
                        ->where('product_id', $id)
                        ->where('is_primary', 1)
                        ->exists();
                
                    DB::table('product_images')->insert([
                        'product_id' => $id,
                        'image_url'  => $path,
                        'is_primary' => (!$hasPrimary) ? 1 : 0,
                        'created_at' => now(),
                    ]);
                }
        }

        // ===== Campaign =====
        DB::table('product_campaign_items')->where('product_id', $id)->delete();
        if ($request->campaign_id) {
            DB::table('product_campaign_items')->insert([
                'product_id'  => $id,
                'campaign_id' => $request->campaign_id,
            ]);
        }

        return redirect()->route('product.edit', $id)->with('success', 'Produk berhasil diupdate!');
    }

    public function destroy($id)
    {
        $images = DB::table('product_images')->where('product_id', $id)->get();
        foreach ($images as $img) {
            if (file_exists(public_path($img->image_url))) {
                @unlink(public_path($img->image_url));
            }
        }
        DB::table('product_images')->where('product_id', $id)->delete();
        DB::table('product_sizes')->where('product_id', $id)->delete(); // hapus sizes juga
        DB::table('products')->where('id', $id)->delete();

        return response()->json(['success' => true, 'message' => 'Produk berhasil dihapus']);
    }

    // ===================== PRODUCT IMAGES =====================

    public function imageSetPrimary(Request $request, $id)
    {
        $image = DB::table('product_images')->where('id', $id)->first();
        if (!$image) {
            return response()->json(['success' => false, 'message' => 'Gambar tidak ditemukan']);
        }

        DB::table('product_images')->where('product_id', $image->product_id)->update(['is_primary' => 0]);
        DB::table('product_images')->where('id', $id)->update(['is_primary' => 1]);

        return response()->json(['success' => true, 'message' => 'Foto primary berhasil diubah']);
    }

    public function imageDelete($id)
    {
        $image = DB::table('product_images')->where('id', $id)->first();
        if (!$image) {
            return response()->json(['success' => false, 'message' => 'Gambar tidak ditemukan']);
        }

        if (file_exists(public_path($image->image_url))) {
            @unlink(public_path($image->image_url));
        }
        DB::table('product_images')->where('id', $id)->delete();

        if ($image->is_primary) {
            $next = DB::table('product_images')->where('product_id', $image->product_id)->first();
            if ($next) {
                DB::table('product_images')->where('id', $next->id)->update(['is_primary' => 1]);
            }
        }

        return response()->json(['success' => true, 'message' => 'Foto berhasil dihapus']);
    }
}