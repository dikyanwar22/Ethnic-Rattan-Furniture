<?php

namespace App\Http\Controllers\Buyer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        return view('marketplace.buyer.notification');
    }

    public function list(Request $request)
    {
        $userId = Auth::id();
        $filter = $request->get('filter', 'all');
        $page    = max(1, (int) $request->get('page', 1));
        $perPage = min(50, max(1, (int) $request->get('per_page', 30))); // JSON pagination, max 50

        $query = Notification::where('user_id', $userId)
                             ->orderBy('created_at', 'desc');

        if ($filter === 'unread') {
            $query->where('is_read', 0);
        } elseif ($filter === 'read') {
            $query->where('is_read', 1);
        }

        // total filtered untuk pagination
        $total = (clone $query)->count();
        $lastPage = (int) ceil($total / $perPage);
        $notifications = $query->skip(($page - 1) * $perPage)->take($perPage)->get();

        $counts = [
            'all'    => Notification::where('user_id', $userId)->count(),
            'unread' => Notification::where('user_id', $userId)->where('is_read', 0)->count(),
            'read'   => Notification::where('user_id', $userId)->where('is_read', 1)->count(),
        ];

        return response()->json([
            'data'       => $notifications,
            'counts'     => $counts,
            'pagination' => [
                'current_page' => $page,
                'per_page'     => $perPage,
                'total'        => $total,
                'last_page'    => $lastPage,
            ],
        ]);
    }

    public function markRead($id)
    {
        Notification::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->update(['is_read' => 1]);

        return response()->json(['success' => true]);
    }

    public function markAllRead()
    {
        Notification::where('user_id', Auth::id())
                    ->update(['is_read' => 1]);

        return response()->json(['success' => true]);
    }

    public function unreadCount()
    {
        $count = Notification::where('user_id', Auth::id())
                    ->where('is_read', 0)
                    ->count();

        return response()->json(['count' => $count]);
    }
}