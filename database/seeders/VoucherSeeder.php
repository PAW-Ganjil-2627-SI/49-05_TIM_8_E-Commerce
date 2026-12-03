<?php

namespace Database\Seeders;

use App\Models\VoucherDiskon;
use Illuminate\Database\Seeder;

class VoucherSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode' => 'DISKONNEW',    'jenis' => 'persen',  'nilai_diskon' => 30,    'minimum_spend' => 250000, 'berlaku' => '2026-11-30', 'status' => 'nonaktif'],
            ['kode' => 'GAJIAN',       'jenis' => 'nominal', 'nilai_diskon' => 50000, 'minimum_spend' => 300000, 'berlaku' => '2026-12-31', 'status' => 'aktif'],
            ['kode' => 'ONGKIR',       'jenis' => 'nominal', 'nilai_diskon' => 15000, 'minimum_spend' => 75000,  'berlaku' => '2026-12-15', 'status' => 'aktif'],
            ['kode' => 'PENGGUNABARU', 'jenis' => 'persen',  'nilai_diskon' => 30,    'minimum_spend' => 150000, 'berlaku' => '2026-09-30', 'status' => 'nonaktif'],
            ['kode' => 'MANTAP',       'jenis' => 'persen',  'nilai_diskon' => 50,    'minimum_spend' => 0,      'berlaku' => '2027-12-20', 'status' => 'aktif'],
        ];

        foreach ($data as $row) {
            VoucherDiskon::updateOrCreate(['kode' => $row['kode']], $row);
        }
    }
}