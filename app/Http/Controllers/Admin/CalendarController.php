<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class CalendarController extends Controller {

    public function __construct() {
        // $this->model = new Modul();
    }

    public function index() {
        $data['title'] = 'My Task Calendar';
        return view('proyek/calendar', $data);
    }

    public function create_schedule() {
        $data['title'] = 'Create Schedule';
        return view('proyek/calendar_add', $data);
    }

    public function get_events() {
        try {
            $user_id = Auth::id();
            $events  = [];
            $now     = now();

            // TASK
            $tasks = DB::table('task')->get();

            foreach ($tasks as $task) {
                $assign_ids = explode(',', $task->assign_to);
                $leader_ids = explode(',', $task->leader);

                // Hanya task yang melibatkan user login
                if (!in_array($user_id, $assign_ids) && !in_array($user_id, $leader_ids) && $task->created_by != $user_id) {
                    continue;
                }

                $is_overdue = $task->end_at && strtotime($task->end_at) < strtotime($now) && $task->task_status != 3;

                $color = '#6c757d';
                if ($task->task_status == 2) $color = '#ffc107';
                if ($task->task_status == 3) $color = '#28a745';
                if ($is_overdue)             $color = '#dc3545';

                $status_map = [1 => 'To Do', 2 => 'In Progress', 3 => 'Done'];

                $events[] = [
                    'id'    => 'task_' . $task->id,
                    'title' => $task->task_name,
                    'start' => $task->start_at ? date('Y-m-d', strtotime($task->start_at)) : null,
                    'end'   => $task->end_at   ? date('Y-m-d', strtotime('+1 day', strtotime($task->end_at))) : null,
                    'color' => $color,
                    'extendedProps' => [
                        'type'        => 'task',
                        'status'      => $status_map[$task->task_status] ?? '-',
                        'description' => $task->description,
                        'start_at'    => $task->start_at ? date('d M Y', strtotime($task->start_at)) : '-',
                        'end_at'      => $task->end_at   ? date('d M Y', strtotime($task->end_at))   : '-',
                        'is_overdue'  => $is_overdue,
                        'task_id'     => $task->id,
                    ],
                ];
            }

            // JADWAL PRIBADI
            $schedules = DB::table('schedule')
                ->where('created_by', $user_id)
                ->get();

            foreach ($schedules as $s) {
                $events[] = [
                    'id'    => 'schedule_' . $s->id,
                    'title' => $s->title,
                    'start' => $s->start_date,
                    'end'   => $s->end_date ? date('Y-m-d', strtotime('+1 day', strtotime($s->end_date))) : null,
                    'color' => '#007bff',
                    'extendedProps' => [
                        'type'        => 'schedule',
                        'schedule_id' => $s->id,
                        'description' => $s->description,
                        'jenis'       => $s->type,
                        'start_at'    => $s->start_date ? date('d M Y', strtotime($s->start_date)) : '-',
                        'end_at'      => $s->end_date   ? date('d M Y', strtotime($s->end_date))   : '-',
                    ],
                ];
            }

            return response()->json(['status' => 'success', 'events' => $events]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function save_schedule(Request $request) {
        try {
            $request->validate([
                'title'      => 'required',
                'start_date' => 'required',
                'end_date'   => 'required',
                'type'       => 'required',
            ]);

            DB::table('schedule')->insert([
                'title'       => $request->title,
                'description' => $request->description,
                'start_date'  => $request->start_date,
                'end_date'    => $request->end_date,
                'type'        => $request->type,
                'created_by'  => Auth::id(),
                'created_at'  => now(),
            ]);

            return response()->json(['status' => 'success', 'message' => 'Jadwal berhasil disimpan']);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function delete_schedule(Request $request) {
        try {
            DB::table('schedule')
                ->where('id', $request->id)
                ->where('created_by', Auth::id())
                ->delete();

            return response()->json(['status' => 'success', 'message' => 'Jadwal berhasil dihapus']);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
