<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id')->nullable()->index();
            $table->string('nama', 150);
            $table->string('slug', 180)->unique();
            $table->string('gambar', 255)->nullable();
            $table->string('alt', 255)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('kata_kunci', 255)->nullable();
            $table->string('ukuran', 255)->nullable();
            $table->string('bahan', 255)->nullable();
            $table->string('finishing', 255)->nullable();
            $table->string('pengerjaan', 255)->nullable();
            $table->boolean('unggulan')->default(false);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
