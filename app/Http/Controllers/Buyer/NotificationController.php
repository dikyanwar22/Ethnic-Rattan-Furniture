<?php

namespace App\Http\Controllers\Buyer;

use Illuminate\Http\Request;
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
        $query = Notification::where('user_id', 1)
                             ->orderBy('created_at', 'desc');

        $filter = $request->get('filter', 'all');

        if ($filter === 'unread') {
            $query->where('is_read', 0);
        } elseif ($filter === 'read') {
            $query->where('is_read', 1);
        }

        $notifications = $query->get();

        $counts = [
            'all'    => Notification::where('user_id', 1)->count(),
            'unread' => Notification::where('user_id', 1)->where('is_read', 0)->count(),
            'read'   => Notification::where('user_id', 1)->where('is_read', 1)->count(),
        ];

        return response()->json([
            'data'   => $notifications,
            'counts' => $counts,
        ]);
    }

    public function markRead($id)
    {
        Notification::where('id', $id)
                    ->where('user_id', 1)
                    ->update(['is_read' => 1]);

        return response()->json(['success' => true]);
    }

    public function markAllRead()
    {
        Notification::where('user_id', 1)
                    ->update(['is_read' => 1]);

        return response()->json(['success' => true]);
    }
}