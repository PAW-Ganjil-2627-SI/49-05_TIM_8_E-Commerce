@extends('layouts.app')

@section('title', 'Wilayah Pengiriman')

@section('content')
<main class="container py-4">
    <h1 class="h3 fw-bold mb-1">Wilayah Jangkauan Pengiriman</h1>
    <p class="text-muted">Data provinsi diambil dari API publik Wilayah Indonesia.</p>

    <p>Jumlah provinsi: <strong>{{ $jumlah }}</strong></p>

    <div class="table-responsive bg-white p-3 border rounded-1">
        <table class="table table-bordered table-striped mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center">No</th>
                    <th>Kode Provinsi</th>
                    <th>Nama Provinsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($daftarProvinsi as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item['id'] }}</td>
                        <td>{{ $item['name'] }}</td>
                    </tr>
                @endforeach

                @if ($jumlah == 0)
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            Data wilayah tidak dapat dimuat saat ini.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</main>
@endsection