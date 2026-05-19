<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

if (!function_exists('cart_count')) {
    function cart_count()
    {
        if (!Auth::check()) {
            return 0;
        }

        return DB::table('carts')
            ->where('user_id', Auth::id())
            ->sum('quantity');
    }
}