<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
        'gambar',
        'urutan',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    public function getImageUrlAttribute(): string
    {
        return self::imageUrl($this->gambar);
    }

    public static function imageUrl(?string $path): string
    {
        if (!$path) {
            return asset('template/assets/img/hero.jpg');
        }

        if (preg_match('#^https?://#', $path)) {
            return $path;
        }

        return asset($path);
    }
}
