<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class WilayahController extends Controller
{
    public function index()
    {
        $response = Http::get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');

        // Kalau API gagal diakses, pakai daftar kosong supaya halaman tidak error
        $json = $response->successful() ? $response->json() : [];

        $jumlah = count($json);      // data tunggal: jumlah provinsi
        $daftarProvinsi = $json;     // data berupa daftar

        return view('wilayah.index', compact('jumlah', 'daftarProvinsi'));
    }
}
