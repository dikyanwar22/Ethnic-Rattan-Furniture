<?php

use Illuminate\Support\Facades\DB;

/**
 * Helper Notifikasi Per-User
 * Semua notifikasi ditujukan ke user_id spesifik, tidak broadcast ke semua user.
 */

if (!function_exists('createNotification')) {
    /**
     * Buat notifikasi untuk satu user.
     *
     * @param int    $userId
     * @param string $title
     * @param string $description
     * @param string $icon        FontAwesome class, ex: 'fas fa-check-circle'
     * @param string $iconType    success|info|warning|danger|primary
     * @return int   inserted id
     */
    function createNotification(int $userId, string $title, string $description, string $icon = 'fas fa-bell', string $iconType = 'info'): int
    {
        return DB::table('notifications')->insertGetId([
            'user_id'     => $userId,
            'icon'        => $icon,
            'icon_type'   => $iconType,
            'title'       => $title,
            'description' => $description,
            'is_read'     => 0,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
    }
}

if (!function_exists('notificationUnreadCount')) {
    function notificationUnreadCount(?int $userId = null): int
    {
        if ($userId === null) {
            $userId = auth()->id();
        }
        if (!$userId) {
            return 0;
        }
        return (int) DB::table('notifications')
            ->where('user_id', $userId)
            ->where('is_read', 0)
            ->count();
    }
}
