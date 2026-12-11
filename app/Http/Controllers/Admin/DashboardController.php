<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $data['title'] = 'Dashboard';
        $data['totalProducts'] = Product::count();
        $data['totalCategories'] = Category::count();
        $data['totalFeatured'] = Product::where('unggulan', 1)->count();
        $data['totalAdmins'] = User::count();
        $data['latestProducts'] = Product::with('category')->orderByDesc('id')->limit(6)->get();

        return view('admin.dashboard', $data);
    }
}
