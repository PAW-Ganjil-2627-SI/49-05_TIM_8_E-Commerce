@extends('layouts.app')

@section('title', 'Kurs Mata Uang')

@section('content')
    <div class="kotak-konten p-4 border rounded bg-white">
        <h2 class="judul-halaman mb-3">Kurs Mata Uang (USD)</h2>

        @isset($error)
            <div class="alert alert-danger">{{ $error }}</div>
        @else
            <p class="text-muted">
                Data dari API publik Frankfurter per tanggal {{ \Carbon\Carbon::parse($tanggal)->format('d-m-Y') }}
                &middot; 1 USD = Rp {{ number_format($kursIdr, 2, ',', '.') }}
            </p>

            @php
                $nama = [
                    'IDR' => 'Rupiah Indonesia',
                    'EUR' => 'Euro',
                    'SGD' => 'Dolar Singapura',
                    'MYR' => 'Ringgit Malaysia',
                    'JPY' => 'Yen Jepang',
                ];
            @endphp

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover tabel-pelanggan">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Mata Uang</th>
                            <th class="text-end">Nilai 1 USD</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftar as $kode => $nilai)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $kode }}</td>
                                <td>{{ $nama[$kode] ?? $kode }}</td>
                                <td class="text-end">{{ number_format($nilai, 2, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endisset
    </div>
@endsection