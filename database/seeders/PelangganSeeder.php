<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Nabilah Zahrani Ramadhanty',
                'email' => 'nabilahzahrani25@gmail.com',
                'no_hp' => '085721217171',
                'jenis_kelamin' => 'Perempuan',
                'alamat_pengiriman' => 'Rumah : Jl. Anggrek 26, Bandung, Jawa Barat, 45454',
            ],
            [
                'nama' => 'Sarah Salsabila',
                'email' => 'sarahsalsabila@gmail.com',
                'no_hp' => '088976578654',
                'jenis_kelamin' => 'Perempuan',
                'alamat_pengiriman' => 'Rumah (Utama) : Jl. Mawar No.12, Malang, Jawa Timur, 40111',
            ],
            [
                'nama' => 'Alifa Nur Alia',
                'email' => 'alifanur@gmail.com',
                'no_hp' => '089765473243',
                'jenis_kelamin' => 'Perempuan',
                'alamat_pengiriman' => 'Rumah : Jl. Anggrek No. 26, Padang, Sumatera Barat, 44566',
            ],
        ];

        foreach ($data as $row) {
            Pelanggan::updateOrCreate(['email' => $row['email']], $row);
        }
    }
}