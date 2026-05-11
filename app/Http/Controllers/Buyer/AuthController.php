<?php

namespace App\Http\Controllers\Buyer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Exports\TaskExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class AuthController extends Controller {

    public function index() {
        return view('marketplace.buyer.index');
    }

    
    public function akun() {
        return view('marketplace.buyer.akun');
    }

    public function notifikasi() {
        return view('marketplace.buyer.notification');
    }

    public function about_us() {
        return view('marketplace.buyer.about_us');
    }

    public function refund() {
        return view('marketplace.buyer.refund');
    }

    public function syarat_ketentuan() {
        return view('marketplace.buyer.syarat_ketentuan');
    }
    
    public function kebijakan_privasi() {
        return view('marketplace.buyer.kebijakan_privasi');
    }

    public function login() {
        return view('marketplace.auth.login');
    }

    public function register() {
        return view('marketplace.auth.register');
    }
}
