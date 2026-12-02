<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class KursController extends Controller
{
    public function index()
    {
        try {
            // Langkah 3: ambil data dari API publik Frankfurter.
            // - connectTimeout/timeout: jangan menunggu tanpa batas (halaman tidak "loading terus")
            // - force_ip_resolve v4: menghindari masalah DNS IPv6 yang sering terjadi di Windows/XAMPP
            $response = Http::connectTimeout(20)
                ->timeout(30)
                ->withOptions(['force_ip_resolve' => 'v4'])
                ->get('https://api.frankfurter.dev/v1/latest', [
                    'base'    => 'USD',
                    'symbols' => 'IDR,EUR,SGD,MYR,JPY',
                ]);
        } catch (ConnectionException $e) {
            // Tidak ada internet / sertifikat SSL bermasalah / API tidak merespons
            return view('kurs', [
                'error' => 'Tidak dapat terhubung ke layanan kurs. Detail: ' . $e->getMessage(),
            ]);
        }

        if ($response->failed()) {
            return view('kurs', [
                'error' => 'Layanan kurs mengembalikan error (status ' . $response->status() . ').',
            ]);
        }

        $json = $response->json();
        // dd($json); // <- dipakai sementara untuk screenshot Langkah 3

        // Langkah 4: pisahkan data tunggal dan data daftar
        $tanggal = $json['date'];           // data tunggal
        $kursIdr = $json['rates']['IDR'];   // data tunggal
        $daftar  = $json['rates'];          // data berupa daftar (key => nilai)

        return view('kurs', compact('tanggal', 'kursIdr', 'daftar'));
    }
}