<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;



class UserSeeder extends Seeder
{
    public function run()
    {
        $user = User::create([
            'name' => 'User Demo',
            'email' => 'user@test.com',
            'password' => bcrypt('password')
        ]);
        $user->assignRole('user');

        $admin = User::create([
            'name' => 'Admin Demo',
            'email' => 'admin@test.com',
            'password' => bcrypt('password')
        ]);
        $admin->assignRole('admin');

        $master = User::create([
            'name' => 'Master Demo',
            'email' => 'master@test.com',
            'password' => bcrypt('password')
        ]);
        $master->assignRole('superadmin');
    }
}
