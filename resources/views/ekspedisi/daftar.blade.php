@extends('layouts.app')

@section('title', 'Daftar Ekspedisi')

@section('content')
<div class="container py-4">
    <div class="kotak-konten p-4 border rounded bg-white">
        <h2 class="judul-halaman mb-4">Daftar Ekspedisi Kirim</h2>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover tabel-tema">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Ekspedisi</th>
                        <th>Layanan</th>
                        <th>Zona</th>
                        <th>Estimasi (hari)</th>
                        <th>Biaya Kirim</th>
                        <th class="text-center">Status</th>
                        @auth
                            <th class="text-center" style="width: 15%;">Aksi</th>
                        @endauth
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ekspedisi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->kode }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->layanan }}</td>
                            <td>{{ $item->zona }}</td>
                            <td>{{ $item->estimasi }}</td>
                            <td>Rp {{ number_format($item->biaya, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if ($item->status == 'Aktif')
                                    <span class="badge bg-success px-2 py-1">Aktif</span>
                                @else
                                    <span class="badge bg-danger px-2 py-1">Nonaktif</span>
                                @endif
                            </td>
                            @auth
                                <td class="text-center">
                                    @can('update', $item)
                                        <a href="{{ route('ekspedisi.edit', $item) }}" class="btn btn-success btn-sm me-1">Edit</a>
                                    @endcan

                                    @can('delete', $item)
                                        <form action="{{ route('ekspedisi.destroy', $item) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    @endcan
                                </td>
                            @endauth
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-3 text-muted">Belum ada data ekspedisi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @can('create', \App\Models\Ekspedisi::class)
                <a href="{{ route('home') }}#form-ekspedisi" class="btn btn-success">Tambah Ekspedisi</a>
            @endcan
        </div>
    </div>
</div>
@endsection