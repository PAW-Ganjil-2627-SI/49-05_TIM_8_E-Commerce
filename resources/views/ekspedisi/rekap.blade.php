@extends('layouts.app')

@section('title', 'Rekap Ekspedisi')

@section('content')
<main class="container py-4">
    <h1 class="h3 fw-bold mb-4">Rekap Ekspedisi Kirim</h1>

    <div class="row g-3">
        <div class="col-md-3">
            <div class="kotak-konten text-center my-0">
                <div class="text-muted">Total Ekspedisi</div>
                <div class="display-6 fw-bold">{{ $total }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kotak-konten text-center my-0">
                <div class="text-muted">Aktif</div>
                <div class="display-6 fw-bold text-success">{{ $aktif }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kotak-konten text-center my-0">
                <div class="text-muted">Nonaktif</div>
                <div class="display-6 fw-bold text-danger">{{ $nonaktif }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kotak-konten text-center my-0">
                <div class="text-muted">Rata-rata Biaya</div>
                <div class="h3 fw-bold">Rp {{ number_format($rataBiaya, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-1">
        <div class="col-md-6">
            <div class="kotak-konten text-center my-0">
                <div class="text-muted">Layanan Reguler</div>
                <div class="display-6 fw-bold">{{ $reguler }}</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="kotak-konten text-center my-0">
                <div class="text-muted">Layanan Express</div>
                <div class="display-6 fw-bold">{{ $express }}</div>
            </div>
        </div>
    </div>
</main>
@endsection
