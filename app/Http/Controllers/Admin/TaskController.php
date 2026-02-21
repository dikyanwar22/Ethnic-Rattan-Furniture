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

    public function dashboard_get() {
    try {
        $user_id = Auth::id();
        $tasks   = DB::table('task')->get();
        $users   = DB::table('users')->select('id', 'name')->get()->keyBy('id');

        // Statistik
        $total       = $tasks->count();
        $selesai     = $tasks->where('task_status', 3)->count();
        $in_progress = $tasks->where('task_status', 2)->count();
        $terlambat   = $tasks->filter(function ($t) {
            return $t->end_at && strtotime($t->end_at) < strtotime(now()) && $t->task_status != 3;
        })->count();

        // Aktivitas terbaru dari task_timeline - 2 bulan terakhir
        $dua_bulan_lalu = now()->subMonths(2)->startOfMonth();

        $aktivitas = DB::table('task_timeline')
            ->join('task', 'task_timeline.task_id', '=', 'task.id')
            ->select(
                'task_timeline.id',
                'task_timeline.timeline',
                'task_timeline.timeline_status',
                'task_timeline.created_at',
                'task_timeline.created_by',
                'task.task_name',
                'task.id as task_id'
            )
            ->where('task_timeline.created_at', '>=', $dua_bulan_lalu) // filter 2 bulan
            ->orderBy('task_timeline.created_at', 'desc')
            ->get()
            ->map(function ($a) use ($users) {
                $status_map = [1 => 'menambahkan aktivitas', 2 => 'memperbarui progress', 3 => 'menyelesaikan'];
                return [
                    'user_name'  => isset($users[$a->created_by]) ? $users[$a->created_by]->name : 'Unknown',
                    'aksi'       => $status_map[$a->timeline_status] ?? 'mengupdate',
                    'task_name'  => $a->task_name,
                    'task_id'    => $a->task_id,
                    'timeline'   => $a->timeline,
                    'created_at' => $a->created_at,
                    'waktu'      => $this->timeAgo($a->created_at),
                ];
            });

        return response()->json([
            'status' => 'success',
            'statistik' => [
                'total'       => $total,
                'selesai'     => $selesai,
                'in_progress' => $in_progress,
                'terlambat'   => $terlambat,
            ],
            'aktivitas' => $aktivitas,
        ]);

    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
}

private function timeAgo($datetime) {
    $diff = time() - strtotime($datetime);
    if ($diff < 60)     return $diff . ' detik yang lalu';
    if ($diff < 3600)   return round($diff / 60) . ' menit yang lalu';
    if ($diff < 86400)  return round($diff / 3600) . ' jam yang lalu';
    return round($diff / 86400) . ' hari yang lalu';
}

    public function my_task() {
        $data['title'] = 'My Task';
        return view('proyek/my_task', $data);
    }

    public function get_task(Request $request) {
        try {
            $user_id = Auth::id();

            $date_from = $request->get('date_from', now()->subMonth()->startOfMonth()->format('Y-m-d'));
            $date_to   = $request->get('date_to',   now()->endOfMonth()->format('Y-m-d'));

            $tasks = DB::table('task')
                ->where(function ($q) use ($user_id) {
                    $q->whereRaw('FIND_IN_SET(?, leader)', [$user_id])
                      ->orWhereRaw('FIND_IN_SET(?, assign_to)', [$user_id]);
                })
                ->whereBetween('created_at', [$date_from . ' 00:00:00', $date_to . ' 23:59:59'])
                ->orderBy('created_at', 'desc')
                ->get();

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

    public function all_task_get(Request $request) {
    try {
        $user_id = Auth::id();

            $date_from = $request->get('date_from', now()->subMonth()->startOfMonth()->format('Y-m-d'));
            $date_to   = $request->get('date_to',   now()->endOfMonth()->format('Y-m-d'));

            $tasks = DB::table('task')
                ->whereBetween('created_at', [$date_from . ' 00:00:00', $date_to . ' 23:59:59'])
                ->get();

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

public function all_task_detail($id) {
    $data['title'] = 'Task Detail';
    $data['task_id'] = $id;
    return view('proyek/all_task_detail', $data);
}

public function task_detail_get($id) {
    try {
        $task = DB::table('task')->where('id', $id)->first();
        if (!$task) return response()->json(['status' => 'error', 'message' => 'Task tidak ditemukan'], 404);

        $users = DB::table('users')
            ->leftJoin('level', 'users.level_id', '=', 'level.id')
            ->select('users.id', 'users.name', 'users.avatar', 'level.nama as level_name')
            ->get()->keyBy('id');

        $timelines = DB::table('task_timeline')
            ->where('task_id', $id)
            ->orderBy('timeline_date', 'asc')
            ->get();

        $total_timeline = $timelines->count();
        $selesai        = $timelines->where('timeline_status', 3)->count();
        $in_progress    = $timelines->where('timeline_status', 2)->count();
        $terlambat      = $timelines->filter(function ($t) {
            return $t->timeline_date && strtotime($t->timeline_date) < strtotime(now()) && $t->timeline_status != 3;
        })->count();

        $progress = $total_timeline > 0 ? round(($selesai / $total_timeline) * 100) : 0;

        $leader_ids   = explode(',', $task->leader);
        $assign_ids   = explode(',', $task->assign_to);

        $leader_names = collect($leader_ids)->map(function ($id) use ($users) {
            return isset($users[$id]) ? $users[$id]->name : 'Unknown';
        })->implode(', ');

        $team = collect($assign_ids)->map(function ($id) use ($users, $timelines) {
            if (!isset($users[$id])) return null;
            $u              = $users[$id];
            $user_timelines = $timelines->where('created_by', (int)$id);
            $total_user     = $user_timelines->count();
            $last_timeline  = $user_timelines->sortByDesc('created_at')->first();
            $last_status    = $last_timeline ? $last_timeline->timeline_status : null;

            return [
                'id'          => $u->id,
                'name'        => $u->name,
                'level'       => $u->level_name ?? '-',
                'avatar'      => $u->avatar,
                'total'       => $total_user,
                'last_status' => $last_status,
            ];
        })->filter()->values();

        $icon_map = [
            'pdf'  => 'far fa-file-pdf text-danger',
            'png'  => 'far fa-file-image text-info',
            'jpg'  => 'far fa-file-image text-info',
            'jpeg' => 'far fa-file-image text-info',
            'docx' => 'far fa-file-word text-primary',
            'doc'  => 'far fa-file-word text-primary',
            'xlsx' => 'far fa-file-excel text-success',
            'xls'  => 'far fa-file-excel text-success',
        ];

        $timeline_data = $timelines->map(function ($t) use ($users, $icon_map) {
            $ext  = strtolower(pathinfo($t->file, PATHINFO_EXTENSION));
            $icon = $icon_map[$ext] ?? 'far fa-file text-secondary';

            return [
                'id'              => $t->id,
                'timeline'        => $t->timeline,
                'timeline_status' => $t->timeline_status,
                'timeline_date'   => $t->timeline_date,
                'file'            => $t->file,
                'file_icon'       => $icon,
                'file_ext'        => $ext,
                'created_by_name' => isset($users[$t->created_by]) ? $users[$t->created_by]->name : 'Unknown',
                'created_at'      => $t->created_at,
            ];
        })->values();

        return response()->json([
            'status'    => 'success',
            'task'      => $task,
            'leader'    => $leader_names,
            'team'      => $team,
            'timelines' => $timeline_data,
            'files'     => $timeline_data->filter(function ($t) { return !empty($t['file']); })->values(),
            'statistik' => [
                'total'       => $total_timeline,
                'selesai'     => $selesai,
                'in_progress' => $in_progress,
                'terlambat'   => $terlambat,
                'progress'    => $progress,
            ],
        ]);

    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
}

public function save_timeline(Request $request) {
    try {
        $request->validate([
            'task_id'         => 'required',
            'timeline'        => 'required',
            'timeline_status' => 'required',
            'timeline_date'   => 'required',
            'file'            => 'nullable|file|max:10240', // nullable
        ]);

        $filename = null;
        if ($request->hasFile('file')) {
            $file     = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/task'), $filename);
        }

        DB::table('task_timeline')->insert([
            'task_id'         => $request->task_id,
            'timeline'        => $request->timeline,
            'timeline_status' => $request->timeline_status,
            'timeline_date'   => $request->timeline_date,
            'file'            => $filename,
            'created_at'      => now(),
            'created_by'      => Auth::id(),
        ]);

        return response()->json(['status' => 'success', 'message' => 'Timeline berhasil disimpan']);

    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
}

}
