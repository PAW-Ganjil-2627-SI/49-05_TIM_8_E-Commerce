<?php

namespace Database\Seeders;

use App\Models\Ekspedisi;
use Illuminate\Database\Seeder;

class EkspedisiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode' => 'EXP001', 'nama' => 'JNE',             'layanan' => 'Reguler', 'zona' => 'Zona 1', 'estimasi' => 2, 'biaya' => 15000, 'status' => 'Aktif'],
            ['kode' => 'EXP002', 'nama' => 'J&T Express',     'layanan' => 'Express', 'zona' => 'Zona 2', 'estimasi' => 1, 'biaya' => 25000, 'status' => 'Aktif'],
            ['kode' => 'EXP003', 'nama' => 'Anteraja Packet', 'layanan' => 'Reguler', 'zona' => 'Zona 3', 'estimasi' => 3, 'biaya' => 15000, 'status' => 'Nonaktif'],
            ['kode' => 'EXP004', 'nama' => 'Wahana',          'layanan' => 'Reguler', 'zona' => 'Zona 2', 'estimasi' => 3, 'biaya' => 13000, 'status' => 'Aktif'],
            ['kode' => 'EXP005', 'nama' => 'Anteraja',        'layanan' => 'Reguler', 'zona' => 'Zona 2', 'estimasi' => 3, 'biaya' => 11500, 'status' => 'Aktif'],
        ];

        foreach ($data as $item) {
            Ekspedisi::updateOrCreate(['kode' => $item['kode']], $item);
        }
    }
}