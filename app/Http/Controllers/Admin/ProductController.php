<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $data['title'] = 'Produk';
        $data['products'] = Product::with('category')->orderBy('urutan')->orderBy('id')->get();

        return view('admin.product.index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Produk';
        $data['product'] = new Product();
        $data['categories'] = Category::orderBy('urutan')->get();

        return view('admin.product.form', $data);
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);
        $validated['slug'] = $this->uniqueSlug($request->nama);
        $validated['unggulan'] = $request->boolean('unggulan');

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->uploadImage($request);
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $data['title'] = 'Edit Produk';
        $data['product'] = $product;
        $data['categories'] = Category::orderBy('urutan')->get();

        return view('admin.product.form', $data);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $this->validateProduct($request);
        $validated['slug'] = $this->uniqueSlug($request->nama, $product->id);
        $validated['unggulan'] = $request->boolean('unggulan');

        if ($request->hasFile('gambar')) {
            $this->deleteImage($product->gambar);
            $validated['gambar'] = $this->uploadImage($request);
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $this->deleteImage($product->gambar);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'nama' => 'required|string|max:150',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'alt' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'kata_kunci' => 'nullable|string|max:255',
            'ukuran' => 'nullable|string|max:255',
            'bahan' => 'nullable|string|max:255',
            'finishing' => 'nullable|string|max:255',
            'pengerjaan' => 'nullable|string|max:255',
            'unggulan' => 'nullable',
            'urutan' => 'nullable|integer|min:0',
        ]);
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produk';
        $slug = $base;
        $counter = 2;

        while (Product::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    private function uploadImage(Request $request): string
    {
        $directory = public_path('uploads/products');

        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        $file = $request->file('gambar');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return 'uploads/products/' . $filename;
    }

    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
