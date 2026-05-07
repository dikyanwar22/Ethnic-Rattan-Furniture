<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BuyersController extends Controller
{
    public function index() {
        $data['title'] = 'User';
        return view('admin.buyers.index', $data);
    }

    public function data() {
        $users = DB::table('users as u')
            ->leftJoin('level as l', 'u.level_id', '=', 'l.id')
            ->select(
                'u.id',
                'u.name',
                'u.email',
                'u.avatar',
                'u.is_active',
                'u.created_at',
                'l.nama as level_name'
            )
            ->orderByDesc('u.id')
            ->get();

        $result = $users->map(function ($item, $index) {

            // Avatar
            $avatar = ($item->avatar && file_exists(public_path('uploads/avatars/' . $item->avatar)))
                ? asset('uploads/avatars/' . $item->avatar)
                : 'https://ui-avatars.com/api/?name=' . urlencode($item->name) . '&background=007bff&color=fff&size=40';

            $avatarHtml = '<img src="' . $avatar . '" width="40" height="40"
                               style="border-radius:50%; object-fit:cover; border:2px solid #dee2e6;">';

            // Status badge
            $statusBadge = $item->is_active
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Nonaktif</span>';

            // Toggle button
            $toggleBtn = $item->is_active
                ? '<button class="btn btn-sm btn-warning btn-toggle" data-id="' . $item->id . '" title="Nonaktifkan">
                       <i class="fas fa-toggle-on mr-1"></i> Nonaktifkan
                   </button>'
                : '<button class="btn btn-sm btn-success btn-toggle" data-id="' . $item->id . '" title="Aktifkan">
                       <i class="fas fa-toggle-off mr-1"></i> Aktifkan
                   </button>';

            return [
                'no'         => $index + 1,
                'avatar'     => $avatarHtml,
                'name'       => '
                    <div>
                        <strong>' . e($item->name) . '</strong><br>
                        <small class="text-muted">' . e($item->email) . '</small>
                    </div>
                ',
                'level'      => $item->level_name
                    ? '<span class="badge badge-info">' . e($item->level_name) . '</span>'
                    : '<span class="badge badge-secondary">-</span>',
                'status'     => $statusBadge,
                'joined'     => date('d M Y', strtotime($item->created_at)),
                'action'     => $toggleBtn,
            ];
        });

        return response()->json(['data' => $result]);
    }

    public function toggle($id) {
        
    if (auth()->id() == $id) {
        return response()->json([
            'success' => false,
            'message' => 'Tidak bisa mengubah status akun sendiri'
        ], 403);
    }

    $user = DB::table('users')->where('id', $id)->first();

    $newStatus = $user->is_active === '1' ? '0' : '1';

    DB::table('users')->where('id', $id)->update([
        'is_active'  => $newStatus,
        'updated_at' => now(),
    ]);

    $msg = $newStatus === '1'
        ? 'User berhasil diaktifkan'
        : 'User berhasil dinonaktifkan';

    return response()->json([
        'success' => true,
        'message' => $msg,
        'status'  => $newStatus
    ]);
}

}