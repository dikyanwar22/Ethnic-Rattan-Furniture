<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\AdminNotification;

class AdminNotificationController extends Controller
{
    public function list(Request $request)
    {
        $filter  = $request->get('filter', 'all'); // all|unread|read
        $page    = max(1, (int) $request->get('page', 1));
        $perPage = min(50, max(1, (int) $request->get('per_page', 20))); // dropdown default 20, full page 30
        // support explicit per_page from frontend

        $query = AdminNotification::orderByDesc('created_at');

        if ($filter === 'unread') $query->where('is_read', 0);
        if ($filter === 'read') $query->where('is_read', 1);

        $total = (clone $query)->count();
        $lastPage = (int) ceil($total / $perPage);
        $data = $query->skip(($page - 1) * $perPage)->take($perPage)->get();

        $counts = [
            'all'    => AdminNotification::count(),
            'unread' => AdminNotification::where('is_read', 0)->count(),
            'read'   => AdminNotification::where('is_read', 1)->count(),
        ];

        return response()->json([
            'data' => $data,
            'counts' => $counts,
            'pagination' => [
                'current_page' => $page,
                'per_page'     => $perPage,
                'total'        => $total,
                'last_page'    => $lastPage,
            ],
        ]);
    }

    public function unreadCount()
    {
        return response()->json(['count' => AdminNotification::where('is_read', 0)->count()]);
    }

    public function markRead($id)
    {
        AdminNotification::where('id', $id)->update(['is_read' => 1]);
        return response()->json(['success' => true]);
    }

    public function markAllRead()
    {
        AdminNotification::where('is_read', 0)->update(['is_read' => 1]);
        return response()->json(['success' => true]);
    }

    // Halaman khusus (opsional) — bisa diakses /admin/notifications
    public function index()
    {
        $data['title'] = 'Notifikasi Admin';
        return view('admin.notifications.index', $data);
    }
}
