<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LevelSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('level')->updateOrInsert(
            ['id' => 1],
            ['nama' => 'Administrator', 'deleted' => 0, 'created_by' => 1, 'created_at' => $now, 'updated_at' => $now]
        );

        DB::table('level')->updateOrInsert(
            ['id' => 2],
            ['nama' => 'Staff', 'deleted' => 0, 'created_by' => 1, 'created_at' => $now, 'updated_at' => $now]
        );
    }
}
