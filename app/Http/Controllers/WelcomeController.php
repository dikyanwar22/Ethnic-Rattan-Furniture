<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class WelcomeController extends Controller
{

  public function __construct() {
      // $this->model = new Modul();
  }

  public function index()
  {
      $data['title'] = 'Welcome';
      return view('first_page', $data);
  }
}
