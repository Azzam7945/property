<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = [[
            'name' => 'bilal',
            'email' => 'bilal.dev@rbs.com',
            'phone' => '0969616331',
            'password' => Hash::make('developer123'),
            'verified_at' => Carbon::now(),
            'image' => null,
            'role' => 'admin'
        ],
        [
            'name' => 'test',
            'email' => 'test.dev@rbs.com',
            'phone' => '1234567890',
         'password' => Hash::make('developer123'),
            'verified_at' => Carbon::now(),
            'image' => null,
            'role' => 'admin'
        ]];
        User::insert($users);
    }
}
