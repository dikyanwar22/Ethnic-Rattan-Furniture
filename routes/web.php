<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ModulController;
use App\Http\Controllers\SiteController;

/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [SiteController::class, 'index'])->name('home');
Route::get('/katalog', [SiteController::class, 'katalog'])->name('katalog');
Route::get('/sejarah', [SiteController::class, 'sejarah'])->name('sejarah');
Route::get('/tentang', [SiteController::class, 'tentang'])->name('tentang');
Route::get('/alamat', [SiteController::class, 'alamat'])->name('alamat');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'index'])->name('login');
Route::post('/login_action', [App\Http\Controllers\Auth\LoginController::class, 'authenticate'])->name('login.action');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Panel
|--------------------------------------------------------------------------
*/
Route::middleware('authenticate')->group(function () {

    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Produk
    Route::prefix('Menu/content')->name('admin.')->group(function () {
        Route::get('products', [App\Http\Controllers\Admin\ProductController::class, 'index'])->name('products.index');
        Route::get('products/create', [App\Http\Controllers\Admin\ProductController::class, 'create'])->name('products.create');
        Route::post('products', [App\Http\Controllers\Admin\ProductController::class, 'store'])->name('products.store');
        Route::get('products/{product}/edit', [App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('products.edit');
        Route::put('products/{product}', [App\Http\Controllers\Admin\ProductController::class, 'update'])->name('products.update');
        Route::delete('products/{product}', [App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('products.destroy');

        // Kategori
        Route::get('categories', [App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('categories.index');
        Route::get('categories/create', [App\Http\Controllers\Admin\CategoryController::class, 'create'])->name('categories.create');
        Route::post('categories', [App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('categories.store');
        Route::get('categories/{category}/edit', [App\Http\Controllers\Admin\CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('categories/{category}', [App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

        // Pengaturan Website
        Route::get('settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    });

    // Admin / Pengguna
    Route::prefix('Menu/pengguna')->name('admin.')->group(function () {
        Route::get('users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
        Route::get('users/create', [App\Http\Controllers\Admin\UserController::class, 'create'])->name('users.create');
        Route::post('users', [App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
        Route::get('users/{user}/edit', [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('users.edit');
        Route::put('users/{user}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');
    });

    // Level / Role
    Route::get('/level', [App\Http\Controllers\Admin\LevelController::class, 'index'])->name('level');
    Route::get('Menu/team/role/data', [App\Http\Controllers\Admin\LevelController::class, 'getData']);
    Route::post('Menu/team/role/store', [App\Http\Controllers\Admin\LevelController::class, 'store']);
    Route::post('Menu/team/role/update/{id}', [App\Http\Controllers\Admin\LevelController::class, 'update']);
    Route::delete('Menu/team/role/delete/{id}', [App\Http\Controllers\Admin\LevelController::class, 'destroy']);

    // Menu & Sub Menu
    Route::controller(ModulController::class)->group(function () {
        Route::get('/menu', 'menu')->name('menu');
        Route::get('/add-menu', 'menu_add')->name('menu_add');
        Route::post('/add-menu-action', 'menu_add_action')->name('menu_add_action');
        Route::get('/menu_edit/{id}', 'menu_edit')->name('menu_edit');
        Route::put('menu_update', 'menu_update')->name('menu_update');

        Route::get('/sub_menu/{menu_id}', 'submenu')->name('sub_menu');
        Route::get('/submenu_add/{menu_id}', 'submenu_add')->name('submenu_add');
        Route::post('/submenu_add_action', 'submenu_add_action')->name('submenu_add_action');
        Route::get('/submenu_edit/{sub_menu_id}', 'submenu_edit')->name('submenu_edit');
        Route::put('submenu_update/{id}', 'submenu_update')->name('submenu_update');

        Route::get('/tampil_modul', 'tampil_modul')->name('tampil_modul');
        Route::post('/all_menu', 'all_menu')->name('all_menu');
        Route::post('/modul_sub_menu', 'modul_sub_menu')->name('modul_sub_menu');
    });

    // Profile
    Route::prefix('Profile')->group(function () {
        Route::get('/', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile');
        Route::post('/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
        Route::post('/update-password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
    });
});
