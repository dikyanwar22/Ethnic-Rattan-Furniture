<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $data['title'] = 'Kategori';
        $data['categories'] = Category::withCount('products')->orderBy('urutan')->orderBy('id')->get();

        return view('admin.category.index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Kategori';
        $data['category'] = new Category();

        return view('admin.category.form', $data);
    }

    public function store(Request $request)
    {
        $validated = $this->validateCategory($request);
        $validated['slug'] = $this->uniqueSlug($request->nama);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->uploadImage($request);
        }

        Category::create($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        $data['title'] = 'Edit Kategori';
        $data['category'] = $category;

        return view('admin.category.form', $data);
    }

    public function update(Request $request, Category $category)
    {
        $validated = $this->validateCategory($request);
        $validated['slug'] = $this->uniqueSlug($request->nama, $category->id);

        if ($request->hasFile('gambar')) {
            $this->deleteImage($category->gambar);
            $validated['gambar'] = $this->uploadImage($request);
        }

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih memiliki produk.');
        }

        $this->deleteImage($category->gambar);
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }

    private function validateCategory(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'urutan' => 'nullable|integer|min:0',
        ]);
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'kategori';
        $slug = $base;
        $counter = 2;

        while (Category::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    private function uploadImage(Request $request): string
    {
        $directory = public_path('uploads/categories');

        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        $file = $request->file('gambar');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return 'uploads/categories/' . $filename;
    }

    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
