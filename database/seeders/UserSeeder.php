<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'user_access' => 'admin',
                'email'       => 'admin@koperasi.com',
                'password'    => bcrypt('Admin@123456!'),
            ]
        );

        User::updateOrCreate(
            ['username' => 'anggota1'],
            [
                'user_access' => 'anggota',
                'email'       => 'anggota1@koperasi.com',
                'password'    => bcrypt('Anggota@12345'),
            ]
        );

        User::updateOrCreate(
            ['username' => 'anggota2'],
            [
                'user_access' => 'anggota',
                'email'       => 'anggota2@koperasi.com',
                'password'    => bcrypt('Anggota@12345'),
            ]
        );

        User::updateOrCreate(
            ['username' => 'kasir_dummy'],
            [
                'user_access' => 'admin',
                'email'       => 'kasir@dummy.com',
                'password'    => bcrypt('Kasir123!'),
            ]
        );
    }
}
