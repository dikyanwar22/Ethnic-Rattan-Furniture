<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class StoreController extends Controller {
    
    public function about_us() {
        return view('marketplace.store.about_us');
    }

    public function syarat_ketentuan() {
        return view('marketplace.store.syarat_ketentuan');
    }
    
    public function kebijakan_privasi() {
        return view('marketplace.store.kebijakan_privasi');
    }

    public function contact_us() {
        return view('marketplace.store.contact_us');
    }

}
