<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $existing = DB::table('users')->where('email', 'dikyanwar22@gmail.com')->first();

        if ($existing) {
            DB::table('users')->where('id', $existing->id)->update([
                'name' => 'Diky Anwar',
                'level_id' => 1,
                'is_active' => '1',
                'updated_at' => now(),
            ]);

            return;
        }

        DB::table('users')->insert([
            'name' => 'Diky Anwar',
            'email' => 'dikyanwar22@gmail.com',
            'gender' => '1',
            'phone' => '089514760700',
            'password' => Hash::make('123'),
            'level_id' => 1,
            'is_active' => '1',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
