<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'buyer_return_photos',
            'buyer_returns',
            'carousel',
            'carts',
            'categories',
            'contact_messages',
            'courier_services',
            'couriers',
            'notifications',
            'order_items',
            'order_trackings',
            'orders',
            'product_campaign_items',
            'product_campaigns',
            'product_images',
            'product_sizes',
            'products',
            'return_images',
            'returns',
            'shops',
            'admin_notifications',
            'api',
            'api_list',
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    public function down(): void
    {
        // Tabel marketplace lama tidak dibuat ulang.
    }
};
