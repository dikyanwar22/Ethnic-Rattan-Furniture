<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('sub_menu')->delete();
        DB::table('menu')->delete();

        $now = now();

        $menus = [
            ['id' => 1, 'nama' => 'Dashboard', 'icon' => 'fas fa-tachometer-alt', 'uri' => 'dashboard', 'tipe' => 'menu'],
            ['id' => 2, 'nama' => 'Konten Website', 'icon' => 'fas fa-layer-group', 'uri' => 'content', 'tipe' => 'dropdown'],
            ['id' => 3, 'nama' => 'Pengguna', 'icon' => 'fas fa-users', 'uri' => 'pengguna', 'tipe' => 'dropdown'],
            ['id' => 4, 'nama' => 'Menu Navigasi', 'icon' => 'fas fa-bars', 'uri' => 'menu', 'tipe' => 'menu'],
            ['id' => 5, 'nama' => 'Level / Role', 'icon' => 'fas fa-user-shield', 'uri' => 'level', 'tipe' => 'menu'],
        ];

        foreach ($menus as $menu) {
            DB::table('menu')->insert(array_merge($menu, [
                'level_id' => '1',
                'deleted' => 0,
                'created_by' => 1,
                'created_username' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }

        $subMenus = [
            ['menu_id' => '2', 'nama' => 'Produk', 'icon' => 'fas fa-couch', 'uri' => 'products'],
            ['menu_id' => '2', 'nama' => 'Kategori', 'icon' => 'fas fa-tags', 'uri' => 'categories'],
            ['menu_id' => '2', 'nama' => 'Pengaturan Website', 'icon' => 'fas fa-sliders-h', 'uri' => 'settings'],
            ['menu_id' => '3', 'nama' => 'Admin', 'icon' => 'fas fa-user-shield', 'uri' => 'users'],
        ];

        foreach ($subMenus as $subMenu) {
            DB::table('sub_menu')->insert(array_merge($subMenu, [
                'level_id' => '1',
                'deleted' => 0,
                'created_by' => 1,
                'created_username' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }
}
