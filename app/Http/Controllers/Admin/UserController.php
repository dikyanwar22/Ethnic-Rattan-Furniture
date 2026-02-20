<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use App\Models\Modul;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;

class UserController extends Controller {

    // Halaman utama list employee
    public function index()
    {
        $data['title']  = 'Team';
        $data['levels'] = DB::table('level')->where('deleted', 0)->orderBy('nama')->get();
        return view('team.employee', $data);
    }

    // API JSON untuk card + pagination (dipanggil AJAX, tanpa looping di sini)
    public function getData(Request $request)
    {
        $perPage = (int) $request->get('per_page', 8);
        $page    = (int) $request->get('page', 1);
        $search  = trim($request->get('search', ''));
        $filter  = $request->get('filter', 'all'); // all | name | email
        $offset  = ($page - 1) * $perPage;

        $query = DB::table('users as u')
            ->leftJoin('level as l', 'u.level_id', '=', 'l.id')
            ->select('u.id', 'u.name', 'u.email', 'u.avatar', 'u.created_at', 'l.nama as level_name');

        if ($search !== '') {
            $query->where(function ($q) use ($search, $filter) {
                if ($filter === 'name') {
                    $q->where('u.name', 'like', "%{$search}%");
                } elseif ($filter === 'email') {
                    $q->where('u.email', 'like', "%{$search}%");
                } else {
                    $q->where('u.name', 'like', "%{$search}%")
                      ->orWhere('u.email', 'like', "%{$search}%");
                }
            });
        }

        $total     = $query->count();
        $employees = $query->orderBy('u.name')->offset($offset)->limit($perPage)->get();

        return response()->json([
            'status'    => 'success',
            'data'      => $employees,
            'total'     => $total,
            'page'      => $page,
            'per_page'  => $perPage,
            'last_page' => max(1, (int) ceil($total / $perPage)),
        ]);
    }

    // Form tambah user
    public function create()
    {
        $data['title']  = 'Tambah Employee';
        $data['levels'] = DB::table('level')->where('deleted', 0)->orderBy('nama')->get();
        return view('team.add', $data);
    }

    // Simpan user baru
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'level_id' => 'required',
            'password' => 'required|min:6',
            'avatar'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $avatarName = null;
        if ($request->hasFile('avatar')) {
            $file       = $request->file('avatar');
            $avatarName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/avatars'), $avatarName);
        }

        DB::table('users')->insert([
            'name'       => $request->name,
            'email'      => $request->email,
            'level_id'   => $request->level_id,
            'password'   => Hash::make($request->password),
            'avatar'     => $avatarName,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect(url('Menu/team/employee'))->with('success', 'Employee berhasil ditambahkan.');
    }

    // Form edit user
    public function edit($id)
  {
      $employee = DB::table('users as u')
          ->leftJoin('level as l', 'u.level_id', '=', 'l.id')
          ->select('u.id', 'u.name', 'u.email', 'u.level_id', 'u.avatar', 'l.nama as level_name')
          ->where('u.id', $id)
          ->first();

      if (!$employee) abort(404);

      $data['title']    = 'Edit Employee';
      $data['employee'] = $employee;
      $data['levels']   = DB::table('level')
          ->select('id', 'nama')
          ->where('deleted', 0)
          ->orderBy('nama')
          ->get();

      return view('team.edit', $data);
  }

  // Update user — dioptimalkan, cukup 1x hit DB
  public function update(Request $request, $id)
  {
      $request->validate([
          'name'     => 'required|string|max:255',
          'email'    => 'required|email|unique:users,email,' . $id,
          'level_id' => 'required',
          'password' => 'nullable|min:6',
          'avatar'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
      ]);

      $updateData = [
          'name'       => $request->name,
          'email'      => $request->email,
          'level_id'   => $request->level_id,
          'updated_at' => now(),
      ];

      // Password hanya di-hash kalau diisi — bcrypt berat, jangan jalankan sia-sia
      if ($request->filled('password')) {
          $updateData['password'] = Hash::make($request->password);
      }

      // Avatar — hanya fetch lama kalau ada file baru
      if ($request->hasFile('avatar')) {
          $employee = DB::table('users')->select('avatar')->where('id', $id)->first();

          if ($employee && $employee->avatar) {
              $oldPath = public_path('uploads/avatars/' . $employee->avatar);
              if (file_exists($oldPath)) unlink($oldPath);
          }

          $file       = $request->file('avatar');
          $avatarName = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
          $file->move(public_path('uploads/avatars'), $avatarName);
          $updateData['avatar'] = $avatarName;
      }

      // Cek apakah user ada sebelum update
      $affected = DB::table('users')->where('id', $id)->update($updateData);
      if (!$affected && !DB::table('users')->where('id', $id)->exists()) {
          abort(404);
      }

      return redirect(url('Menu/team/employee'))->with('success', 'Employee berhasil diupdate.');
  }
}
