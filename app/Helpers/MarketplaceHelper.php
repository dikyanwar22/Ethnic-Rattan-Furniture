<?php

use Illuminate\Support\Facades\DB;

if (!function_exists('getMarketplaceCategories')) {
    function getMarketplaceCategories()
    {
        return DB::table('categories')
            ->select('id', 'name', 'icon', 'slug')
            ->orderBy('name', 'asc')
            ->get();
    }
}

if(!function_exists('mystore')) {
    function mystore()
    {
        return DB::table('shops')
            ->first();
    }
}

if (!function_exists('totalProduct')) {
    function totalProduct()
    {
        return DB::table('products')->count();
    }
}


