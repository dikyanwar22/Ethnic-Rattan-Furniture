<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BuyersController extends Controller {
    
    public function index() {
        $data['title'] = 'Dashboard';
        return view('admin.buyers.index', $data);
    }

}
