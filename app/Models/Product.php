<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'category_id',
        'nama',
        'slug',
        'gambar',
        'alt',
        'deskripsi',
        'kata_kunci',
        'ukuran',
        'bahan',
        'finishing',
        'pengerjaan',
        'unggulan',
        'urutan',
    ];

    protected $casts = [
        'unggulan' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function getImageUrlAttribute(): string
    {
        return Category::imageUrl($this->gambar);
    }

    public function specs(): array
    {
        $specs = [];

        if ($this->ukuran) {
            $specs['Ukuran'] = $this->ukuran;
        }
        if ($this->bahan) {
            $specs['Bahan'] = $this->bahan;
        }
        if ($this->finishing) {
            $specs['Finishing'] = $this->finishing;
        }
        if ($this->pengerjaan) {
            $specs['Pengerjaan'] = $this->pengerjaan;
        }

        return $specs;
    }

    public function toCatalogArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->nama,
            'category' => $this->category->slug ?? '',
            'categoryLabel' => $this->category->nama ?? '',
            'image' => $this->image_url,
            'alt' => $this->alt ?: $this->nama,
            'desc' => $this->deskripsi ?: '',
            'keywords' => $this->kata_kunci ?: '',
            'specs' => $this->specs(),
        ];
    }
}
