<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $data['title'] = 'Pengaturan Website';
        $data['groups'] = config('site.groups', []);
        $data['settings'] = site_settings();

        return view('admin.setting.index', $data);
    }

    public function update(Request $request)
    {
        $groups = config('site.groups', []);

        foreach ($groups as $group) {
            foreach (($group['fields'] ?? []) as $key => $field) {
                if (($field['type'] ?? 'text') === 'image') {
                    if ($request->hasFile($key)) {
                        $request->validate([
                            $key => 'image|mimes:jpg,jpeg,png,webp,svg|max:4096',
                        ]);

                        $this->deleteImage(setting($key));
                        $path = $this->uploadImage($request->file($key), $key);
                        $this->saveSetting($key, $path);
                    }

                    continue;
                }

                if ($request->has($key)) {
                    $this->saveSetting($key, $request->input($key, ''));
                }
            }
        }

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan website berhasil disimpan.');
    }

    private function saveSetting(string $key, $value): void
    {
        Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    private function uploadImage($file, string $key): string
    {
        $directory = public_path('uploads/settings');

        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = time() . '_' . preg_replace('/[^a-z0-9_\-]/i', '_', $key) . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return 'uploads/settings/' . $filename;
    }

    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/settings/') && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
