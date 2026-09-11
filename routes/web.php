<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ModulController;
use App\Http\Controllers\API\Documentation AS Api_doc;
use App\Http\Controllers\helpdesk\Helpdesk;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/', [App\Http\Controllers\Buyer\MarketplaceController::class, 'index']);

//modul & Menu & Sub Menu
Route::controller(ModulController::class)->group(function() {
    //Menu
    Route::get('/menu', 'menu')->name('menu')->middleware('authenticate');
    Route::get('/add-menu', 'menu_add')->name('menu_add')->middleware('authenticate');
    Route::post('/add-menu-action', 'menu_add_action')->name('menu_add_action')->middleware('authenticate');
    Route::get('/menu_edit/{id}', 'menu_edit')->name('menu_edit')->middleware('authenticate');
    Route::put('menu_update', 'menu_update')->name('menu_update')->middleware('authenticate');

    //Sub Menu
    Route::get('/sub_menu/{menu_id}', 'submenu')->name('sub_menu')->middleware('authenticate');
    Route::get('/submenu_add/{menu_id}', 'submenu_add')->name('submenu_add')->middleware('authenticate');
    Route::post('/submenu_add_action', 'submenu_add_action')->name('submenu_add_action')->middleware('authenticate');
    Route::get('/submenu_edit/{sub_menu_id}', 'submenu_edit')->name('submenu_edit')->middleware('authenticate');
    Route::put('submenu_update/{id}', 'submenu_update')->name('submenu_update')->middleware('authenticate');

    //untuk menampilkan modul
    Route::get('/tampil_modul', 'tampil_modul')->name('tampil_modul')->middleware('authenticate');
    Route::post('/all_menu', 'all_menu')->name('all_menu')->middleware('authenticate');
    Route::post('/modul_sub_menu', 'modul_sub_menu')->name('modul_sub_menu')->middleware('authenticate');
});
//modul & Menu & Sub Menu

//modul helpdesk
Route::controller(Helpdesk::class)->group(function() {
  Route::get('/total_helpdesk', 'total_helpdesk')->name('total_helpdesk')->middleware('authenticate');
  Route::get('/helpdesk_in', 'helpdesk_in')->name('helpdesk_in')->middleware('authenticate');
});
//modul helpdesk

//Membuat dokumentasi API
Route::controller(Api_doc::class)->group(function() {
  Route::get('/api/Documentation', 'index')->middleware('authenticate');
  Route::post('/api/Documentation/api_add', 'api_add')->middleware('authenticate');
  Route::get('/api/Documentation/editModal/{item}', 'editModal')->middleware('authenticate');
  Route::put('/api/Documentation/api_edit', 'api_edit')->middleware('authenticate');
  Route::get('/api/Documentation/deleted_api/{item}', 'deleted_api')->middleware('authenticate');
  Route::get('/api/Documentation/list_api/{item}', 'list_api')->middleware('authenticate');
  Route::get('/api/Documentation/add_list_api/{item}', 'add_list_api')->middleware('authenticate');
  Route::post('/api/Documentation/action_add_list_api', 'action_add_list_api')->middleware('authenticate');
  Route::get('api/Documentation/edit_list_api/{item1}/{item2}', 'edit_list_api')->middleware('authenticate');
  Route::get('/api/Documentation/deleted_list_api/{item}', 'deleted_list_api')->middleware('authenticate');
  Route::get('/api/Documentation/result/{item}', 'result')->middleware('authenticate');
  Route::put('api/Documentation/action_edit_list_api/{item}', 'action_edit_list_api')->middleware('authenticate');
});
//Membuat dokumentasi API

//API untuk get Provinsi
Route::get('api/provinces', [App\Http\Controllers\Buyer\MarketplaceController::class, 'getProvinces']);
Route::get('api/cities/{province_id}', [App\Http\Controllers\Buyer\MarketplaceController::class, 'getCities']);
Route::get('api/districts/{city_id}', [App\Http\Controllers\Buyer\MarketplaceController::class, 'getDistricts']);
Route::get('api/villages/{district_id}', [App\Http\Controllers\Buyer\MarketplaceController::class, 'getVillages']);
Route::post('api/ongkir', [App\Http\Controllers\Buyer\MarketplaceController::class, 'getOngkir']);

//Marketplace
Route::prefix('marketplace')->group(function () {
  Route::get('detail/{item1}/{item2}', [App\Http\Controllers\Buyer\MarketplaceController::class, 'detail']);
  Route::get('store', [App\Http\Controllers\Buyer\MarketplaceController::class, 'store']);
  Route::get('search', [App\Http\Controllers\Buyer\MarketplaceController::class, 'searchPage']);
  Route::get('checkout', [App\Http\Controllers\Buyer\MarketplaceController::class, 'checkout'])->middleware('authentication');
  Route::get('order-success/{order_code}', [App\Http\Controllers\Buyer\MarketplaceController::class, 'orderSuccess'])->middleware('authentication');
  Route::get('track-order', [App\Http\Controllers\Buyer\MarketplaceController::class, 'trackOrder'])->middleware('authentication');  
  Route::get('status_product', [App\Http\Controllers\Buyer\ProductController::class, 'index'])->middleware('authentication');
});

Route::prefix('endpoint')->group(function () {
  Route::get('/', [App\Http\Controllers\Buyer\MarketplaceController::class, 'home']);
  Route::get('detail_product', [App\Http\Controllers\Buyer\MarketplaceController::class, 'detail_product']);
  Route::get('search', [App\Http\Controllers\Buyer\MarketplaceController::class, 'search']);

  // ── Cart ───────────────────────────────────────────────────
  Route::post('cart/add', [App\Http\Controllers\Buyer\MarketplaceController::class, 'cartAdd']);
  Route::get('cart/list', [App\Http\Controllers\Buyer\MarketplaceController::class, 'cartList']);
  Route::post('cart/update', [App\Http\Controllers\Buyer\MarketplaceController::class, 'cartUpdate']);
  Route::delete('cart/remove/{id}', [App\Http\Controllers\Buyer\MarketplaceController::class, 'cartRemove']);
  Route::get('cart/count', [App\Http\Controllers\Buyer\MarketplaceController::class, 'cartCount']);

  // ── Checkout ────────────────────────────────────────────────
  Route::post('checkout/process', [App\Http\Controllers\Buyer\MarketplaceController::class, 'checkoutProcess']);
  Route::get('track-order', [App\Http\Controllers\Buyer\MarketplaceController::class, 'trackOrderData']);

  // API: Daftar pesanan berdasarkan status (dikemas/dikirim/diterima/dibatalkan)
  Route::get('myOrders', [App\Http\Controllers\Buyer\ProductController::class, 'myOrders']);
  // API: Konfirmasi pesanan sudah diterima
  Route::post('order/confirm-received', [App\Http\Controllers\Buyer\ProductController::class, 'confirmReceived']);

  //halaman produk di profile toko
  Route::get('store_detail', [App\Http\Controllers\Buyer\MarketplaceController::class, 'storeDetail']);
  Route::get('store_products', [App\Http\Controllers\Buyer\MarketplaceController::class, 'storeProducts']);
});

Route::prefix('sign')->group(function () {
  Route::get('/', [App\Http\Controllers\Buyer\AuthController::class, 'login']);
  Route::get('register', [App\Http\Controllers\Buyer\AuthController::class, 'register']);
});

// Endpoint AJAX
Route::prefix('endpoint')->group(function () {
  Route::post('login',    [App\Http\Controllers\Buyer\AuthController::class, 'doLogin']);
  Route::post('register', [App\Http\Controllers\Buyer\AuthController::class, 'doRegister']);
  Route::post('logout',   [App\Http\Controllers\Buyer\AuthController::class, 'logout']);
});

Route::get('about_us', [App\Http\Controllers\Buyer\StoreController::class, 'about_us']);
Route::get('syarat_ketentuan', [App\Http\Controllers\Buyer\StoreController::class, 'syarat_ketentuan']);
Route::get('kebijakan_privasi', [App\Http\Controllers\Buyer\StoreController::class, 'kebijakan_privasi']);
Route::get('contact_us', [App\Http\Controllers\Buyer\StoreController::class, 'contact_us']);
Route::post('send_message', [App\Http\Controllers\Buyer\StoreController::class, 'send_message']);

//buyer
Route::middleware('authentication')->group(function () {

    Route::prefix('buyer_account')->group(function () {
      Route::get('/', [App\Http\Controllers\Buyer\AuthController::class, 'index']);
      Route::get('akun', [App\Http\Controllers\Buyer\AuthController::class, 'akun']);
      Route::get('current', [App\Http\Controllers\Buyer\AuthController::class, 'getCurrentUser']);
      Route::post('update', [App\Http\Controllers\Buyer\AuthController::class, 'updateAccount']);
      Route::post('logout', [App\Http\Controllers\Buyer\AuthController::class, 'logout']);
      
      Route::get('/',           [App\Http\Controllers\Buyer\AuthController::class, 'index']);
      Route::get('akun',        [App\Http\Controllers\Buyer\AuthController::class, 'akun']);

      Route::get('notifikasi',              [App\Http\Controllers\Buyer\NotificationController::class, 'index']);
      Route::get('notifikasi/list',         [App\Http\Controllers\Buyer\NotificationController::class, 'list']);
      Route::get('notifikasi/unread-count', [App\Http\Controllers\Buyer\NotificationController::class, 'unreadCount']);
      Route::post('notifikasi/mark-read/{id}',  [App\Http\Controllers\Buyer\NotificationController::class, 'markRead']);
      Route::post('notifikasi/mark-all-read',   [App\Http\Controllers\Buyer\NotificationController::class, 'markAllRead']);
      
      Route::get('cart', [App\Http\Controllers\Buyer\MarketplaceController::class, 'cart']);
    });
  
    Route::prefix('endpoint')->group(function () {
      Route::get('profile',           [App\Http\Controllers\Buyer\AuthController::class, 'showProfile']);
      Route::post('profile/update',   [App\Http\Controllers\Buyer\AuthController::class, 'updateProfile']);
      Route::post('password/update',  [App\Http\Controllers\Buyer\AuthController::class, 'updatePassword']);
    });

    Route::get('return', [App\Http\Controllers\Buyer\ReturnController::class, 'index']);
    Route::get ('return/list',  [App\Http\Controllers\Buyer\ReturnController::class, 'list'])->name('buyer.return.list');
    Route::post('return/store', [App\Http\Controllers\Buyer\ReturnController::class, 'store'])->name('buyer.return.store');
    Route::post('return/cancel',[App\Http\Controllers\Buyer\ReturnController::class, 'cancel'])->name('buyer.return.cancel');
    Route::post('return/resi',  [App\Http\Controllers\Buyer\ReturnController::class, 'simpanResi'])->name('buyer.return.resi');

});

//admin
Route::middleware('authenticate')->group(function () {

    Route::prefix('dashboard')->group(function () {
      Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index']);
      Route::get('get', [App\Http\Controllers\Admin\DashboardController::class, 'get']);
    });

    Route::prefix('return_goods')->group(function () {
      Route::get('/', [App\Http\Controllers\Admin\ReturnController::class, 'index']);
      Route::get('/data', [App\Http\Controllers\Admin\ReturnController::class, 'data']);
      Route::get('/detail/{id}', [App\Http\Controllers\Admin\ReturnController::class, 'detail']);
      Route::post('/approve/{id}', [App\Http\Controllers\Admin\ReturnController::class, 'approve']);
      Route::post('/reject/{id}', [App\Http\Controllers\Admin\ReturnController::class, 'reject']);
      Route::post('/process/{id}', [App\Http\Controllers\Admin\ReturnController::class, 'process']);
  });

    Route::prefix('users')->group(function () {
      Route::get('/', [App\Http\Controllers\Admin\BuyersController::class, 'index']);
      Route::get('data', [App\Http\Controllers\Admin\BuyersController::class, 'data']);
      Route::post('toggle/{id}', [App\Http\Controllers\Admin\BuyersController::class, 'toggle']);
      Route::get('detail/{id}', [App\Http\Controllers\Admin\BuyersController::class, 'detail'])->name('users.detail');
    });

    Route::prefix('Menu/setting')->group(function () {
      Route::get('courier', [App\Http\Controllers\Admin\CourierController::class, 'index']);
      Route::get('data', [App\Http\Controllers\Admin\CourierController::class, 'data']);
      Route::post('store', [App\Http\Controllers\Admin\CourierController::class, 'store']);
      Route::post('update/{id}', [App\Http\Controllers\Admin\CourierController::class, 'update']);
      Route::delete('delete/{id}', [App\Http\Controllers\Admin\CourierController::class, 'destroy']);
      Route::post('toggle/{id}', [App\Http\Controllers\Admin\CourierController::class, 'toggle']);

      // ── Layanan ──────────────────────────────────────────
      Route::get('services/{courier_id}', [App\Http\Controllers\Admin\CourierController::class, 'services']);
      Route::post('services/store', [App\Http\Controllers\Admin\CourierController::class, 'serviceStore']);
      Route::post('services/update/{id}', [App\Http\Controllers\Admin\CourierController::class, 'serviceUpdate']);
      Route::delete('services/delete/{id}', [App\Http\Controllers\Admin\CourierController::class, 'serviceDestroy']);

      //My shop
      Route::get('my_shop', [App\Http\Controllers\Admin\MyshopController::class, 'index']);
      Route::post('my_shop/update', [App\Http\Controllers\Admin\MyshopController::class, 'update'])->name('myshop.update');
    });

    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/',                 [App\Http\Controllers\Admin\OrdersController::class, 'index'])->name('index');
        Route::get('/data',             [App\Http\Controllers\Admin\OrdersController::class, 'data'])->name('data');
        Route::get('/{id}',             [App\Http\Controllers\Admin\OrdersController::class, 'show'])->name('show');
        Route::patch('/{id}/status',    [App\Http\Controllers\Admin\OrdersController::class, 'updateStatus'])->name('updateStatus');
        Route::get('/{id}/resi',     [App\Http\Controllers\Admin\OrdersController::class, 'cetakResi'])->name('resi');
    });  

    Route::prefix('Menu/product')->group(function () {
    
        // ===== CATEGORY (modal) =====
        Route::get('category',                [App\Http\Controllers\Admin\ProductController::class, 'category']);
        Route::get('category/data',           [App\Http\Controllers\Admin\ProductController::class, 'categoryData']);
        Route::post('category/store',         [App\Http\Controllers\Admin\ProductController::class, 'categoryStore']);
        Route::post('category/update/{id}',   [App\Http\Controllers\Admin\ProductController::class, 'categoryUpdate']);
        Route::delete('category/delete/{id}', [App\Http\Controllers\Admin\ProductController::class, 'categoryDestroy']);
    
        // ===== PRODUCT (halaman terpisah) =====
        Route::get('items',              [App\Http\Controllers\Admin\ProductController::class, 'items'])->name('product.items');
        Route::get('items/data',         [App\Http\Controllers\Admin\ProductController::class, 'productData']);
        Route::get('items/create',       [App\Http\Controllers\Admin\ProductController::class, 'create'])->name('product.create');
        Route::post('items/store',       [App\Http\Controllers\Admin\ProductController::class, 'store'])->name('product.store');
        Route::get('items/{id}/edit',    [App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('product.edit');
        Route::post('items/{id}/update', [App\Http\Controllers\Admin\ProductController::class, 'update'])->name('product.update');
        Route::delete('items/{id}',      [App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('product.destroy');
    
        // ===== PRODUCT IMAGES =====
        Route::post('image/set-primary/{id}',  [App\Http\Controllers\Admin\ProductController::class, 'imageSetPrimary'])->name('product.image.primary');
        Route::delete('image/delete/{id}',     [App\Http\Controllers\Admin\ProductController::class, 'imageDelete'])->name('product.image.delete');
    });

    Route::prefix('Menu/setting')->group(function () {
      Route::get('carousel', [App\Http\Controllers\Admin\SettingController::class, 'carousel']);
      Route::get('carousel/data', [App\Http\Controllers\Admin\SettingController::class, 'carouselData']);
      Route::post('carousel/store', [App\Http\Controllers\Admin\SettingController::class, 'carouselStore']);
      Route::post('carousel/update/{id}', [App\Http\Controllers\Admin\SettingController::class, 'carouselUpdate']);
      Route::delete('carousel/delete/{id}', [App\Http\Controllers\Admin\SettingController::class, 'carouselDestroy']);

      Route::get('campaign', [App\Http\Controllers\Admin\SettingController::class, 'campaign']);
      Route::get('campaign/data', [App\Http\Controllers\Admin\SettingController::class, 'campaignData']);
      Route::post('campaign/store', [App\Http\Controllers\Admin\SettingController::class, 'campaignStore']);
      Route::post('campaign/update/{id}', [App\Http\Controllers\Admin\SettingController::class, 'campaignUpdate']);
      Route::post('campaign/toggle/{id}', [App\Http\Controllers\Admin\SettingController::class, 'campaignToggle']);
      Route::delete('campaign/delete/{id}', [App\Http\Controllers\Admin\SettingController::class, 'campaignDelete']);

      //message
      Route::get('message', [App\Http\Controllers\Admin\SettingController::class, 'message']);
      Route::get('get_message', [App\Http\Controllers\Admin\SettingController::class, 'get_message']);
      Route::post('delete_message', [App\Http\Controllers\Admin\SettingController::class, 'delete_message']);
    });

    Route::prefix('Profile')->group(function () {
      Route::get('/', [App\Http\Controllers\ProfileController::class, 'index']);
      Route::post('/update', [App\Http\Controllers\ProfileController::class, 'update']);
      Route::post('/update-password', [App\Http\Controllers\ProfileController::class, 'updatePassword']);
    });

    // ── Admin Notifications (global, bukan per-user buyer) ──
    Route::prefix('admin/notifications')->name('admin.notifications.')->group(function () {
        Route::get('/',        [App\Http\Controllers\Admin\AdminNotificationController::class, 'index'])->name('index');
        Route::get('/list',    [App\Http\Controllers\Admin\AdminNotificationController::class, 'list'])->name('list');
        Route::get('/unread-count', [App\Http\Controllers\Admin\AdminNotificationController::class, 'unreadCount'])->name('unreadCount');
        Route::post('/mark-read/{id}', [App\Http\Controllers\Admin\AdminNotificationController::class, 'markRead'])->name('markRead');
        Route::post('/mark-all-read',  [App\Http\Controllers\Admin\AdminNotificationController::class, 'markAllRead'])->name('markAllRead');
    });

});

//ex daftar akun
Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'index']);
Route::post('/register_action', [App\Http\Controllers\Auth\RegisterController::class, 'register']);

//ex login akun
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'index']);
Route::post('/login_action', [App\Http\Controllers\Auth\LoginController::class, 'authenticate']);
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout']);

Route::post('/sign_action', [App\Http\Controllers\Auth\SignController::class, 'sign_action']);
Route::post('/sign_out', [App\Http\Controllers\Auth\SignController::class, 'sign_out']);

//ex PDF
Route::get('/pdf', [App\Http\Controllers\PdfController::class, 'generatePDF']);

//ex Excel
Route::get('/excel', [App\Http\Controllers\ExcelController::class, 'export']);
