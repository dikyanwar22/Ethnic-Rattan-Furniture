<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use App\Models\Modul;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;

class ProductController extends Controller {
    public function __construct() {
        // $this->model = new Modul();
    }

    public function dashboard() {
        $data['title'] = 'Dashboard';
        return view('proyek/dashboard', $data);
    }
}
