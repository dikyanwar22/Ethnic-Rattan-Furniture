<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $data['title'] = 'Admin';
        $data['users'] = User::orderBy('name')->get();
        $data['levels'] = DB::table('level')->where('deleted', 0)->orderBy('id')->get();

        return view('admin.user.index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Admin';
        $data['user'] = new User();
        $data['levels'] = DB::table('level')->where('deleted', 0)->orderBy('id')->get();

        return view('admin.user.form', $data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'level_id' => 'required|integer|exists:level,id',
            'password' => 'required|min:3',
            'is_active' => 'nullable',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        $validated['is_active'] = $request->boolean('is_active');

        User::create($validated);

        return redirect()->route('admin.users.index')->with('success', 'Admin berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $data['title'] = 'Edit Admin';
        $data['user'] = $user;
        $data['levels'] = DB::table('level')->where('deleted', 0)->orderBy('id')->get();

        return view('admin.user.form', $data);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => 'nullable|string|max:30',
            'level_id' => 'required|integer|exists:level,id',
            'password' => 'nullable|min:3',
            'is_active' => 'nullable',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_active'] = $request->boolean('is_active');

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'Admin berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Admin berhasil dihapus.');
    }
}
