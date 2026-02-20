<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Exports\TaskExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller {

    public function index() {
        $data['title'] = 'Report';
        return view('proyek/report', $data);
    }

    // Helper: ambil dan format data task
    private function getTaskData(Request $request) {
        $users = DB::table('users')->select('id', 'name')->get()->keyBy('id');

        $query = DB::table('task');

        // Filter status
        if ($request->status != '') {
            $query->where('task_status', $request->status);
        }

        // Filter tanggal
        if ($request->dari) {
            $query->whereDate('start_at', '>=', $request->dari);
        }
        if ($request->sampai) {
            $query->whereDate('end_at', '<=', $request->sampai);
        }

        $tasks = $query->orderBy('created_at', 'desc')->get();

        $status_map = [1 => 'To Do', 2 => 'In Progress', 3 => 'Done'];

        $result = $tasks->filter(function ($t) use ($request, $users) {
            // Filter atasan
            if ($request->atasan) {
                $leader_ids = explode(',', $t->leader);
                if (!in_array($request->atasan, $leader_ids)) return false;
            }
            // Filter anggota
            if ($request->anggota) {
                $assign_ids = explode(',', $t->assign_to);
                if (!in_array($request->anggota, $assign_ids)) return false;
            }
            return true;
        })->map(function ($t) use ($users, $status_map) {
            $leader_ids  = explode(',', $t->leader);
            $assign_ids  = explode(',', $t->assign_to);

            $leader_names = collect($leader_ids)->map(function ($id) use ($users) {
                return isset($users[$id]) ? $users[$id]->name : 'Unknown';
            })->implode(', ');

            $assign_names = collect($assign_ids)->map(function ($id) use ($users) {
                return isset($users[$id]) ? $users[$id]->name : 'Unknown';
            })->implode(', ');

            $is_overdue  = $t->end_at && strtotime($t->end_at) < strtotime(now()) && $t->task_status != 3;
            $keterangan  = $is_overdue ? 'Overdue' : ($t->task_status == 3 ? 'Selesai' : 'Berjalan');

            return [
                'task_name'   => $t->task_name,
                'leader'      => $leader_names,
                'assign_to'   => $assign_names,
                'task_status' => $t->task_status,
                'status_label'=> $status_map[$t->task_status] ?? '-',
                'start_at'    => $t->start_at ? date('d M Y', strtotime($t->start_at)) : '-',
                'end_at'      => $t->end_at   ? date('d M Y', strtotime($t->end_at))   : '-',
                'keterangan'  => $keterangan,
            ];
        })->values();

        return $result;
    }

    private function getStatistik($tasks) {
        return [
            'total'       => $tasks->count(),
            'done'        => $tasks->where('task_status', 3)->count(),
            'in_progress' => $tasks->where('task_status', 2)->count(),
            'overdue'     => $tasks->filter(fn($t) => $t['keterangan'] === 'Overdue')->count(),
        ];
    }

    // AJAX get data
    public function get_data(Request $request) {
        try {
            $tasks      = $this->getTaskData($request);
            $statistik  = $this->getStatistik($tasks);

            return response()->json([
                'status'    => 'success',
                'tasks'     => $tasks,
                'statistik' => $statistik,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    // AJAX get filter dropdown
    public function get_filter() {
        try {
            // Hanya atasan yang punya task
            $all_tasks = DB::table('task')->get();
            $users     = DB::table('users')->select('id', 'name')->get()->keyBy('id');

            $atasan_ids = $all_tasks->flatMap(function ($t) {
                return explode(',', $t->leader);
            })->unique()->values();

            $anggota_ids = $all_tasks->flatMap(function ($t) {
                return explode(',', $t->assign_to);
            })->unique()->values();

            $atasan  = $atasan_ids->map(fn($id) => isset($users[$id]) ? ['id' => $id, 'name' => $users[$id]->name] : null)->filter()->values();
            $anggota = $anggota_ids->map(fn($id) => isset($users[$id]) ? ['id' => $id, 'name' => $users[$id]->name] : null)->filter()->values();

            return response()->json([
                'status'  => 'success',
                'atasan'  => $atasan,
                'anggota' => $anggota,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    // Export Excel
    public function export_excel(Request $request) {
        $tasks = $this->getTaskData($request);

        $export_data = $tasks->map(function ($t) {
            return [
                $t['leader'],
                $t['task_name'],
                $t['assign_to'],
                $t['status_label'],
                $t['start_at'],
                $t['end_at'],
                $t['keterangan'],
            ];
        })->toArray();

        return Excel::download(new TaskExport($export_data), 'laporan_task_' . date('Ymd_His') . '.xlsx');
    }

    // Export PDF
    public function export_pdf(Request $request) {
        $tasks     = $this->getTaskData($request);
        $statistik = $this->getStatistik($tasks);

        $pdf = Pdf::loadView('proyek/report_pdf', [
            'tasks'     => $tasks,
            'statistik' => $statistik,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan_task_' . date('Ymd_His') . '.pdf');
    }
}
