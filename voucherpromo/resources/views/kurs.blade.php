@extends('layouts.app')

@section('content')
    <h1 class="h3 text-center mb-4">Kurs Mata Uang (USD)</h1>

    @isset($error)
        <div class="alert alert-danger">{{ $error }}</div>
    @else
        {{-- Langkah 5: tampilkan data tunggal --}}
        <p class="text-center text-muted">
            Data per tanggal {{ \Carbon\Carbon::parse($tanggal)->format('d-m-Y') }}
            &middot; 1 USD = Rp {{ number_format($kursIdr, 2, ',', '.') }}
        </p>

        {{-- Langkah 5: tampilkan data daftar --}}
        <div class="table-responsive" style="max-width: 560px; margin: 0 auto;">
            <table class="table table-bordered align-middle bg-white">
                <thead class="table-primary">
                    <tr>
                        <th>Kode</th>
                        <th>Mata Uang</th>
                        <th class="text-end">Nilai 1 USD</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $nama = [
                            'IDR' => 'Rupiah Indonesia',
                            'EUR' => 'Euro',
                            'SGD' => 'Dolar Singapura',
                            'MYR' => 'Ringgit Malaysia',
                            'JPY' => 'Yen Jepang',
                        ];
                    @endphp
                    @foreach ($daftar as $kode => $nilai)
                        <tr>
                            <th>{{ $kode }}</th>
                            <td>{{ $nama[$kode] ?? $kode }}</td>
                            <td class="text-end">{{ number_format($nilai, 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p class="text-center text-muted small mt-3">Sumber data: api.frankfurter.dev</p>
    @endisset
@endsection