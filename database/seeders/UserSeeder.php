<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => 'Diky Anwar',
            'email' => 'dikyanwar22@gmail.com',
            'password' => Hash::make('123'),
            'level_id' => '1'
        ]);
    }
}

//php artisan db:seed --class=UserSeeder
