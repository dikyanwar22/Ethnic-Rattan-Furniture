<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Non-breaking: tabel baru terpisah dari notifications buyer
        if (!Schema::hasTable('admin_notifications')) {
            Schema::create('admin_notifications', function (Blueprint $table) {
                $table->id();
                $table->string('type', 50)->default('info'); // info|order|user|return|message
                $table->string('icon', 100)->default('fas fa-bell');
                $table->string('icon_type', 20)->default('info'); // success|info|warning|danger|primary
                $table->string('title', 255);
                $table->text('description');
                $table->string('link', 500)->nullable(); // url admin tujuan
                $table->unsignedBigInteger('related_id')->nullable(); // id terkait: order_id/user_id/return_id
                $table->boolean('is_read')->default(0);
                $table->timestamps();
                $table->index(['is_read', 'created_at']);
                $table->index('type');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_notifications');
    }
};
