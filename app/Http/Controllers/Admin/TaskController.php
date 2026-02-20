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

    public function get_task(Request $request) {
      try {
        $tasks = DB::table('task')->orderBy('created_at', 'desc')->get();
        $users = DB::table('users')->select('id', 'name')->get();

        return response()->json([
          'status' => 'success',
          'tasks'  => $tasks,
          'users'  => $users,
        ]);

      } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
      }
    }

    public function create_task() {
        $data['title'] = 'Create Task';
        $data['users'] = DB::table('users')->select('id', 'name')->get();
        return view('proyek/my_task_add', $data);
    }

    public function save_task(Request $request) {
        try {
            $request->validate([
                'task_name'   => 'required',
                'leader'      => 'required|array',
                'assign_to'   => 'required|array',
                'task_status' => 'required',
                'start_at'    => 'required',
                'end_at'      => 'required',
            ]);

            DB::table('task')->insert([
                'task_name'   => $request->task_name,
                'leader'      => implode(',', $request->leader),
                'assign_to'   => implode(',', $request->assign_to),
                'task_status' => $request->task_status,
                'start_at'    => $request->start_at,
                'end_at'      => $request->end_at,
                'description' => $request->description,
                'created_at'  => now(),
                'created_by'  => Auth::id(),
            ]);

            return response()->json(['status' => 'success', 'message' => 'Task berhasil disimpan']);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function edit_task($id) {
        $data['title'] = 'Edit Task';
        $data['users'] = DB::table('users')->select('id', 'name')->get();
        $data['task']  = DB::table('task')->where('id', $id)->first();
        return view('proyek/my_task_edit', $data);
    }

    public function update_task(Request $request) {
        try {
            $request->validate([
                'task_id'     => 'required',
                'task_name'   => 'required',
                'leader'      => 'required|array',
                'assign_to'   => 'required|array',
                'task_status' => 'required',
                'start_at'    => 'required',
                'end_at'      => 'required',
            ]);

            DB::table('task')->where('id', $request->task_id)->update([
                'task_name'   => $request->task_name,
                'leader'      => implode(',', $request->leader),
                'assign_to'   => implode(',', $request->assign_to),
                'task_status' => $request->task_status,
                'start_at'    => $request->start_at,
                'end_at'      => $request->end_at,
                'description' => $request->description,
                'updated_at'  => now(),
                'updated_by'  => Auth::id(),
            ]);

            return response()->json(['status' => 'success', 'message' => 'Task berhasil diupdate']);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function all_task() {
        $data['title'] = 'All Task';
        return view('proyek/all_task', $data);
    }

    public function get_dashboard_data(Request $request) {
        try {
            $user_id = Auth::id();

            $tasks = DB::table('task')->get();
            $users = DB::table('users')->select('id', 'name')->get()->keyBy('id');

            // Statistik
            $total        = $tasks->count();
            $selesai      = $tasks->where('task_status', 3)->count();
            $in_progress  = $tasks->where('task_status', 2)->count();
            $terlambat    = $tasks->filter(function ($t) {
                return $t->end_at && strtotime($t->end_at) < strtotime(now()) && $t->task_status != 3;
            })->count();

            // Tugas Aktif (status 1 dan 2)
            $tugas_aktif = $tasks->whereIn('task_status', [1, 2])->values();

            // Tugas Saya (assign_to mengandung user_id login)
            $tugas_saya = $tasks->filter(function ($t) use ($user_id) {
                $assign_ids = explode(',', $t->assign_to);
                return in_array($user_id, $assign_ids);
            })->values();

            return response()->json([
                'status' => 'success',
                'statistik' => [
                    'total'       => $total,
                    'selesai'     => $selesai,
                    'in_progress' => $in_progress,
                    'terlambat'   => $terlambat,
                ],
                'tugas_aktif' => $tugas_aktif,
                'tugas_saya'  => $tugas_saya,
                'users'       => $users,
            ]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

}
