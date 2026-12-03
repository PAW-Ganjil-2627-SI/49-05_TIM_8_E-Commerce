<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['username' => 'admin'], [
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::updateOrCreate(['username' => 'staf'], [
            'password' => Hash::make('staf123'),
            'role' => 'staf',
        ]);

         $this->call([
            EkspedisiSeeder::class,
            PelangganSeeder::class,
         ]);
<<<<<<< HEAD
        
=======

>>>>>>> fccc62acb52fc4222788aa8be80be3d196a117d8
    }
}