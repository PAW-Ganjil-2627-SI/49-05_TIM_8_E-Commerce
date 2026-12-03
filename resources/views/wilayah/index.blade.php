@extends('layouts.app')

@section('title', 'Wilayah Pengiriman')

@section('content')
<div class="container py-4">
    <div class="kotak-konten p-4 border rounded bg-white">
        <h2 class="judul-halaman mb-1">Daftar Wilayah Jangkauan Pengiriman</h2>
        <p class="text-muted">Data provinsi dari API Wilayah Indonesia, dipakai sebagai acuan zona pengiriman ekspedisi.</p>
        <p>Jumlah provinsi: <strong>{{ $jumlah }}</strong></p>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover tabel-tema">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Provinsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarProvinsi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item['id'] }}</td>
                            <td>{{ $item['name'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Data tidak tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection