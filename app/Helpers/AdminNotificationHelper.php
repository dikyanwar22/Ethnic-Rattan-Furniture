<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Helper Notifikasi Admin — non-breaking, failure tidak mengganggu transaksi utama.
 * Semua admin melihat notifikasi yang sama (global untuk role admin).
 */

if (!function_exists('createAdminNotification')) {
    /**
     * @param string $title
     * @param string $description
     * @param string $icon        FontAwesome, ex: 'fas fa-shopping-bag'
     * @param string $iconType    success|info|warning|danger|primary
     * @param string $type        info|order|user|return|message
     * @param string|null $link   URL admin tujuan, ex: '/orders' atau '/users/detail/1'
     * @param mixed $relatedId
     */
    function createAdminNotification(string $title, string $description, string $icon = 'fas fa-bell', string $iconType = 'info', string $type = 'info', ?string $link = null, $relatedId = null): ?int
    {
        try {
            // Cek tabel ada (untuk safety jika migrasi belum dijalankan di live)
            if (!DB::getSchemaBuilder()->hasTable('admin_notifications')) {
                return null;
            }
            return DB::table('admin_notifications')->insertGetId([
                'type'        => $type,
                'icon'        => $icon,
                'icon_type'   => $iconType,
                'title'       => $title,
                'description' => $description,
                'link'        => $link,
                'related_id'  => $relatedId,
                'is_read'     => 0,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        } catch (\Throwable $e) {
            // Jangan ganggu flow utama — hanya log
            Log::warning('createAdminNotification failed: ' . $e->getMessage());
            return null;
        }
    }
}

if (!function_exists('adminUnreadCount')) {
    function adminUnreadCount(): int
    {
        try {
            if (!DB::getSchemaBuilder()->hasTable('admin_notifications')) return 0;
            return (int) DB::table('admin_notifications')->where('is_read', 0)->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }
}
