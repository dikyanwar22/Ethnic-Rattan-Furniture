<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('site.groups', []) as $group) {
            foreach (($group['fields'] ?? []) as $key => $field) {
                DB::table('settings')->updateOrInsert(
                    ['key' => $key],
                    [
                        'value' => $field['default'] ?? '',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}
