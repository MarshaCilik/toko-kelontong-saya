<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'role_id' => 2,
            'name'        => 'Tejo Maulana',
            'username'       => 'tejo',
            'password'       => '123',
        ]);
        User::create([
            'role_id' => 1,
            'name'        => 'Marsha Hafiz',
            'username'       => 'marshaadmin',
            'password'       => 'adminadmin',
        ]);

    }
}
