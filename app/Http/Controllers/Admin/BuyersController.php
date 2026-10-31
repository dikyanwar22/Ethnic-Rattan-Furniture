<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BuyersController extends Controller
{
    public function index() {
        $data['title'] = 'User';
        return view('admin.buyers.index', $data);
    }

    public function data(Request $request) {
        $name = trim((string) $request->input('name', ''));

        // Default filter: hari ini (tanggal user daftar)
        $dateFrom = $request->input('date_from') ?: now()->toDateString();
        $dateTo   = $request->input('date_to') ?: now()->toDateString();

        try {
            $dateFrom = \Carbon\Carbon::parse($dateFrom)->toDateString();
            $dateTo   = \Carbon\Carbon::parse($dateTo)->toDateString();
        } catch (\Exception $e) {
            $dateFrom = now()->toDateString();
            $dateTo   = now()->toDateString();
        }

        // Jika tanggal terbalik, tukar supaya hasil tetap tampil
        if ($dateFrom > $dateTo) {
            [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
        }

        $query = DB::table('users as u')
            ->leftJoin('level as l', 'u.level_id', '=', 'l.id')
            ->select(
                'u.id',
                'u.name',
                'u.email',
                'u.avatar',
                'u.is_active',
                'u.created_at',
                'l.nama as level_name'
            );

        if ($name !== '') {
            // Jika mencari nama, filter tanggal diabaikan
            $query->where('u.name', 'like', '%' . $name . '%');
        } else {
            $query->whereDate('u.created_at', '>=', $dateFrom)
                  ->whereDate('u.created_at', '<=', $dateTo);
        }

        $users = $query->orderByDesc('u.id')->get();

        $result = $users->map(function ($item, $index) {

            $avatar = ($item->avatar && file_exists(public_path('uploads/avatars/' . $item->avatar)))
                ? asset('uploads/avatars/' . $item->avatar)
                : 'https://ui-avatars.com/api/?name=' . urlencode($item->name) . '&background=007bff&color=fff&size=40';

            $avatarHtml = '<img src="' . $avatar . '" width="40" height="40"
                               style="border-radius:50%; object-fit:cover; border:2px solid #dee2e6;">';

            $statusBadge = $item->is_active
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Off</span>';

            $detailBtn = '<a href="' . route('users.detail', $item->id) . '" class="btn btn-sm btn-info" title="Lihat Detail">
                            <i class="fas fa-eye"></i>
                          </a>';

            $toggleBtn = $item->is_active
                ? '<button class="btn btn-sm btn-warning btn-toggle" data-id="' . $item->id . '" title="Nonaktifkan">
                       <i class="fas fa-toggle-on"></i>
                   </button>'
                : '<button class="btn btn-sm btn-success btn-toggle" data-id="' . $item->id . '" title="Aktifkan">
                       <i class="fas fa-toggle-off"></i>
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
                'action'     => '<div class="btn-group">' . $detailBtn . ' ' . $toggleBtn . '</div>',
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

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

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

    public function detail($id) {
        $user = DB::table('users as u')
            ->leftJoin('level as l', 'u.level_id', '=', 'l.id')
            ->select(
                'u.*',
                'l.nama as level_name'
            )
            ->where('u.id', $id)
            ->first();
    
        if (!$user) {
            abort(404, 'User tidak ditemukan');
        }
    
        $provinceData = $this->getLocationName('/api/provinces', $user->province);
        $cityData = $user->city ? $this->getLocationName('/api/cities/' . $user->province, $user->city) : null;
        $districtData = $user->district ? $this->getLocationName('/api/districts/' . $user->city, $user->district) : null;
        $villageData = $user->village ? $this->getLocationName('/api/villages/' . $user->district, $user->village) : null;
    
        $data['title'] = 'Detail User';
        $data['user'] = $user;
        $data['province_name'] = $provinceData;
        $data['city_name'] = $cityData;
        $data['district_name'] = $districtData;
        $data['village_name'] = $villageData;
    
        return view('admin.buyers.detail', $data);
    }

    private function getLocationName($endpoint, $id) {
        if (!$id) return null;
    
        try {
            $baseUrl = url('/');
            $url = $baseUrl . $endpoint;
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
                   
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode !== 200 || !$response) {
                return null;
            }
    
            $data = json_decode($response, true);
            
            if (!$data) {
                return null;
            }
    
            foreach ($data as $item) {
                if (isset($item['id']) && $item['id'] == $id) {
                    return $item['name'] ?? null;
                }
            }
    
            return null;
            
        } catch (\Exception $e) {
            return null;
        }
    }

}