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


//Marketplace
Route::prefix('marketplace')->group(function () {
  Route::get('detail/{item1}/{item2}', [App\Http\Controllers\Buyer\MarketplaceController::class, 'detail']);
});

Route::prefix('endpoint')->group(function () {
  Route::get('/', [App\Http\Controllers\Buyer\MarketplaceController::class, 'home']);
  Route::get('detail_product', [App\Http\Controllers\Buyer\MarketplaceController::class, 'detail_product']);
});

Route::middleware('authenticate')->group(function () {

    Route::prefix('dashboard')->group(function () {
      Route::get('/', [App\Http\Controllers\Admin\TaskController::class, 'dashboard']);
      Route::get('/get',  [App\Http\Controllers\Admin\TaskController::class, 'dashboard_get']);
    });

    Route::prefix('Menu/task')->group(function () {
      Route::get('/create_task', [App\Http\Controllers\Admin\TaskController::class, 'create_task']);
      Route::get('/get_task', [App\Http\Controllers\Admin\TaskController::class, 'get_task']);
      Route::post('/save_task', [App\Http\Controllers\Admin\TaskController::class, 'save_task']);
      Route::get('/edit_task/{id}', [App\Http\Controllers\Admin\TaskController::class, 'edit_task']);
      Route::post('/update_task', [App\Http\Controllers\Admin\TaskController::class, 'update_task']);
      Route::get('/my_task', [App\Http\Controllers\Admin\TaskController::class, 'my_task']);
      Route::get('/all_task', [App\Http\Controllers\Admin\TaskController::class, 'all_task']);
      Route::get('/all_task_get', [App\Http\Controllers\Admin\TaskController::class, 'all_task_get']);
      Route::get('/all_task_detail/{id}', [App\Http\Controllers\Admin\TaskController::class, 'all_task_detail']);
      Route::get('/task_detail_get/{id}', [App\Http\Controllers\Admin\TaskController::class, 'task_detail_get']);
      Route::post('/save_timeline', [App\Http\Controllers\Admin\TaskController::class, 'save_timeline']);
      Route::post('/upload_file', [App\Http\Controllers\Admin\TaskController::class, 'upload_file']);
    });

    Route::prefix('report')->group(function () {
      Route::get('/', [App\Http\Controllers\Admin\ReportController::class, 'index']);
      Route::get('/get_data', [App\Http\Controllers\Admin\ReportController::class, 'get_data']);
      Route::get('/get_filter', [App\Http\Controllers\Admin\ReportController::class, 'get_filter']);
      Route::get('/export_excel', [App\Http\Controllers\Admin\ReportController::class, 'export_excel']);
      Route::get('/export_pdf', [App\Http\Controllers\Admin\ReportController::class, 'export_pdf']);
    });

    Route::prefix('Menu/calendar')->group(function () {
      Route::get('/my_schedule', [App\Http\Controllers\Admin\CalendarController::class, 'index']);
      Route::get('/create_schedule', [App\Http\Controllers\Admin\CalendarController::class, 'create_schedule']);
      Route::post('/save_schedule', [App\Http\Controllers\Admin\CalendarController::class, 'save_schedule']);
    });

    Route::prefix('Menu/team')->group(function () {
      Route::get('/employee', [App\Http\Controllers\Admin\UserController::class, 'index']);
      Route::get('/employee/data', [App\Http\Controllers\Admin\UserController::class, 'getData']);
      Route::get('/store', [App\Http\Controllers\Admin\UserController::class, 'create']);
      Route::post('/store', [App\Http\Controllers\Admin\UserController::class, 'store']);
      Route::get('/edit/{id}', [App\Http\Controllers\Admin\UserController::class, 'edit']);
      Route::post('/update/{id}', [App\Http\Controllers\Admin\UserController::class, 'update']);
    });

    Route::prefix('Menu/team')->group(function () {
      Route::get('/role',          [App\Http\Controllers\Admin\LevelController::class, 'index']);
      Route::get('/role/data',     [App\Http\Controllers\Admin\LevelController::class, 'getData']);
      Route::post('/role/store',   [App\Http\Controllers\Admin\LevelController::class, 'store']);
      Route::post('/role/update/{id}', [App\Http\Controllers\Admin\LevelController::class, 'update']);
      Route::post('/role/delete/{id}', [App\Http\Controllers\Admin\LevelController::class, 'destroy']);
    });

    Route::prefix('Profile')->group(function () {
      Route::get('/', [App\Http\Controllers\ProfileController::class, 'index']);
      Route::post('/update', [App\Http\Controllers\ProfileController::class, 'update']);
      Route::post('/update-password', [App\Http\Controllers\ProfileController::class, 'updatePassword']);
    });

});

//ex daftar akun
Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'index']);
Route::post('/register_action', [App\Http\Controllers\Auth\RegisterController::class, 'register']);

//ex login akun
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'index']);
Route::post('/login_action', [App\Http\Controllers\Auth\LoginController::class, 'authenticate']);
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout']);

//ex PDF
Route::get('/pdf', [App\Http\Controllers\PdfController::class, 'generatePDF']);

//ex Excel
Route::get('/excel', [App\Http\Controllers\ExcelController::class, 'export']);
