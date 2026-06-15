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
            return [
                'no'     => $index + 1,
                'id'     => $item->id,
                'name'   => $item->name,
                'icon'   => '<i class="' . $item->icon . '"></i> ' . $item->icon,
                'slug'   => $item->slug,
                'action' =>
                    '<button class="btn btn-sm btn-warning btn-edit-category"
                    data-id="' . $item->id . '"
                    data-name="' . htmlspecialchars($item->name) . '"
                    data-icon="' . htmlspecialchars($item->icon) . '">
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
            'icon' => 'required|string|max:255'
        ]);

        DB::table('categories')->insert([
            'name' => $request->name,
            'icon' => $request->icon,
            'slug' => Str::slug($request->name),
        ]);

        return response()->json(['success' => true, 'message' => 'Kategori berhasil ditambahkan']);
    }

    public function categoryUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'required|string|max:255'
        ]);

        DB::table('categories')->where('id', $id)->update([
            'name' => $request->name,
            'icon' => $request->icon,
            'slug' => Str::slug($request->name),
        ]);

        return response()->json(['success' => true, 'message' => 'Kategori berhasil diupdate']);
    }

    public function categoryDestroy($id)
    {
        DB::table('categories')->where('id', $id)->delete();
        return response()->json(['success' => true, 'message' => 'Kategori berhasil dihapus']);
    }

    // ===================== PRODUCT =====================

    public function items()
    {
        $data['title'] = 'Produk';
        return view('admin.product.index', $data);
    }

    public function productData()
    {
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
            'name'        => 'required|string|max:255',
            'category_id' => 'required|integer',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'rating'      => 'required',
            'weight'      => 'required|integer|min:0',
            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'size'        => 'nullable|string|max:500',
            'warna'       => 'nullable|string|max:500',
            'style'       => 'nullable|string|max:500',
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
            'size'           => $request->size ?: null,
            'warna'          => $request->warna ?: null,
            'style'          => $request->style ?: null,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        if ($request->hasFile('images')) {
            if (!file_exists(public_path('uploads/product'))) {
                mkdir(public_path('uploads/product'), 0755, true);
            }
            foreach ($request->file('images') as $index => $file) {
                $filename = time() . '_' . $index . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/product'), $filename);
                $path = 'uploads/product/' . $filename;
                DB::table('product_images')->insert([
                    'product_id' => $productId,
                    'image_url'  => $path,
                    'is_primary' => $index === 0 ? 1 : 0,
                    'created_at' => now(),
                ]);
            }
        }

        if ($request->campaign_id) {
            DB::table('product_campaign_items')->insert([
                'product_id'  => $productId,
                'campaign_id' => $request->campaign_id,
            ]);
        }

        return redirect()->route('product.items')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $product = DB::table('products')->where('id', $id)->first();

        if (!$product) {
            return redirect()->route('product.items')->with('error', 'Produk tidak ditemukan.');
        }

        $image = DB::table('product_images')
            ->where('product_id', $id)
            ->where('is_primary', 1)
            ->first();

        $campaignItem = DB::table('product_campaign_items')->where('product_id', $id)->first();

        $data['title']           = 'Edit Produk';
        $data['product']         = $product;
        $data['image']           = $image;
        $data['categories']      = DB::table('categories')->orderBy('name')->get();
        $data['campaigns']       = DB::table('product_campaigns')->orderBy('name')->get();
        $data['active_campaign'] = $campaignItem ? $campaignItem->campaign_id : null;

        return view('admin.product.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|integer',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'rating'      => 'required',
            'weight'      => 'required|integer|min:0',
            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'size'        => 'nullable|string|max:500',
            'warna'       => 'nullable|string|max:500',
            'style'       => 'nullable|string|max:500',
        ]);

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
            'size'           => $request->size ?: null,
            'warna'          => $request->warna ?: null,
            'style'          => $request->style ?: null,
            'updated_at'     => now(),
        ]);

        if ($request->hasFile('images')) {
            if (!file_exists(public_path('uploads/product'))) {
                mkdir(public_path('uploads/product'), 0755, true);
            }

            $hasPrimary = DB::table('product_images')->where('product_id', $id)->where('is_primary', 1)->exists();

            foreach ($request->file('images') as $index => $file) {
                $filename = time() . '_' . $index . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/product'), $filename);
                $path = 'uploads/product/' . $filename;
                DB::table('product_images')->insert([
                    'product_id' => $id,
                    'image_url'  => $path,
                    'is_primary' => (!$hasPrimary && $index === 0) ? 1 : 0,
                    'created_at' => now(),
                ]);
            }
        }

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

        // Reset semua jadi 0 dulu
        DB::table('product_images')->where('product_id', $image->product_id)->update(['is_primary' => 0]);
        // Set yang dipilih jadi primary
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

        // Jika yang dihapus adalah primary, set gambar lain sebagai primary
        if ($image->is_primary) {
            $next = DB::table('product_images')->where('product_id', $image->product_id)->first();
            if ($next) {
                DB::table('product_images')->where('id', $next->id)->update(['is_primary' => 1]);
            }
        }

        return response()->json(['success' => true, 'message' => 'Foto berhasil dihapus']);
    }

}