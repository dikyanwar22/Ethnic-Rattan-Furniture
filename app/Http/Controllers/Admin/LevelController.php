<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class LevelController extends Controller
{
    public function index()
    {
        $data['title'] = 'Role Employee';
        return view('level.role', $data);
    }

    // API JSON — tanpa looping di backend
    public function getData(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $page    = (int) $request->get('page', 1);
        $search  = trim($request->get('search', ''));
        $offset  = ($page - 1) * $perPage;

        $query = DB::table('level as l')
            ->leftJoin('users as u', function ($join) {
                $join->on('u.level_id', '=', 'l.id');
            })
            ->select(
                'l.id',
                'l.nama',
                'l.created_at',
                'l.created_username',
                'l.deleted',
                DB::raw('COUNT(u.id) as total_user')
            )
            ->where('l.deleted', 0)
            ->groupBy('l.id', 'l.nama', 'l.created_at', 'l.created_username', 'l.deleted');

        if ($search !== '') {
            $query->where('l.nama', 'like', "%{$search}%");
        }

        $total  = DB::table('level')->where('deleted', 0)
                    ->when($search, fn($q) => $q->where('nama', 'like', "%{$search}%"))
                    ->count();

        $levels = $query->orderBy('l.nama')->offset($offset)->limit($perPage)->get();

        return response()->json([
            'status'    => 'success',
            'data'      => $levels,
            'total'     => $total,
            'page'      => $page,
            'per_page'  => $perPage,
            'last_page' => max(1, (int) ceil($total / $perPage)),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:level,nama',
        ]);

        $user = Auth::user();

        DB::table('level')->insert([
            'nama'             => $request->nama,
            'deleted'          => 0,
            'created_by'       => $user->id,
            'created_username' => $user->name,
            'created_at'       => now(),
            'updated_at'       => null,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Role berhasil ditambahkan.']);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:level,nama,' . $id,
        ]);

        $user = Auth::user();

        $affected = DB::table('level')->where('id', $id)->where('deleted', 0)->update([
            'nama'             => $request->nama,
            'updated_by'       => $user->id,
            'updated_username' => $user->name,
            'updated_at'       => now(),
        ]);

        if (!$affected) {
            return response()->json(['status' => 'error', 'message' => 'Role tidak ditemukan.'], 404);
        }

        return response()->json(['status' => 'success', 'message' => 'Role berhasil diupdate.']);
    }

    public function destroy($id)
    {
        // Cek apakah level masih dipakai user
        $inUse = DB::table('users')->where('level_id', $id)->exists();
        if ($inUse) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Role tidak bisa dihapus, masih digunakan oleh employee.'
            ], 422);
        }

        DB::table('level')->where('id', $id)->update([
            'deleted'    => 1,
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'success', 'message' => 'Role berhasil dihapus.']);
    }
}
