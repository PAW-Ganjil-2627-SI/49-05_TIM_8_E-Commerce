@extends('layouts.app')

@section('title', 'Daftar Ekspedisi')

@section('content')
<main class="container py-4">
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Daftar Ekspedisi Kirim</h1>
        <p class="text-muted">Data kurir, jenis layanan, dan zona pengiriman yang tersedia.</p>
    </div>

    <div class="table-responsive bg-white p-3 border rounded-1">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col" class="text-center">No</th>
                    <th scope="col">Kode</th>
                    <th scope="col">Nama Ekspedisi</th>
                    <th scope="col">Layanan</th>
                    <th scope="col">Zona</th>
                    <th scope="col">Estimasi (hari)</th>
                    <th scope="col">Biaya Kirim</th>
                    <th scope="col" class="text-center">Status</th>
                    @auth
                        <th scope="col" class="text-center">Aksi</th>
                    @endauth
                </tr>
            </thead>
            <tbody>
                @foreach ($ekspedisi as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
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
                                    <a href="{{ route('ekspedisi.edit', $item) }}"
                                        class="btn btn-sm btn-warning me-1">Edit</a>
                                @endcan

                                @can('delete', $item)
                                    <form action="{{ route('ekspedisi.destroy', $item) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                @endcan
                            </td>
                        @endauth
                    </tr>
                @endforeach

                @if ($ekspedisi->isEmpty())
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Belum ada data ekspedisi.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</main>
@endsection