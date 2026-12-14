@extends('layouts.app')

@section('title', 'Daftar Pelanggan & Alamat')

@section('content')
    @php
        $isAdmin = auth()->check() && auth()->user()->hasRole('admin');
    @endphp

    <div class="container py-4">
        <div class="kotak-konten p-4 border rounded bg-white">
            <h2 class="judul-halaman mb-4">Daftar Pelanggan & Alamat</h2>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead style="--bs-table-bg: darkslategray; --bs-table-color: white;">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No Hp</th>
                            <th>Jenis Kelamin</th>
                            <th>Alamat Pengiriman</th>
                            @if($isAdmin)
                                <th class="text-center" style="width: 15%;">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pelanggan as $index => $row)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $row->nama }}</td>
                                <td>{{ $row->email }}</td>
                                <td>{{ $row->no_hp }}</td>
                                <td>{{ $row->jenis_kelamin }}</td>
                                <td>{{ $row->alamat_pengiriman }}</td>
                                @if($isAdmin)
                                    <td class="text-center">
                                        <a href="{{ route('pelanggan.edit', $row->id) }}" class="btn btn-success btn-sm me-1">Edit</a>
                                        <form action="{{ route('pelanggan.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isAdmin ? 7 : 6 }}" class="text-center py-3 text-muted">Belum ada data pelanggan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($isAdmin)
                <a href="{{ route('pelanggan.create') }}" class="btn btn-success">Tambah Pelanggan</a>
            @endif
        </div>
    </div>
@endsection