<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use App\Models\Modul;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;

class TaskController extends Controller {

    public function __construct() {
        // $this->model = new Modul();
    }

    public function dashboard() {
        $data['title'] = 'Dashboard';
        return view('proyek/dashboard', $data);
    }

    public function my_task() {
        $data['title'] = 'My Task';
        return view('proyek/my_task', $data);
    }

    public function create_task() {
        $data['title'] = 'Create Task';
        return view('proyek/my_task_add', $data);
    }

    public function all_task() {
        $data['title'] = 'All Task';
        return view('proyek/all_task', $data);
    }

}
