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
        $query = Notification::where('user_id', $userId)
                             ->orderBy('created_at', 'desc');

        $filter = $request->get('filter', 'all');

        if ($filter === 'unread') {
            $query->where('is_read', 0);
        } elseif ($filter === 'read') {
            $query->where('is_read', 1);
        }

        $notifications = $query->get();

        $counts = [
            'all'    => Notification::where('user_id', $userId)->count(),
            'unread' => Notification::where('user_id', $userId)->where('is_read', 0)->count(),
            'read'   => Notification::where('user_id', $userId)->where('is_read', 1)->count(),
        ];

        return response()->json([
            'data'   => $notifications,
            'counts' => $counts,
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