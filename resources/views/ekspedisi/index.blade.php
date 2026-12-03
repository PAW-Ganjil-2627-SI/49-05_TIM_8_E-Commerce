@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="container">
        <h1 class="h2 fw-bold mb-1">Modul Ekspedisi Kirim</h1>
        <p class="text-muted mb-3">Sistem E-Commerce Toko Online UMKM Lokal</p>
        <p class="mb-4">
            Modul ini mengelola data master kurir atau ekspedisi pengiriman, jenis layanan
            (Reguler dan Express), serta zona pengiriman beserta estimasi waktu dan biayanya.
        </p>

        @can('create', \App\Models\Ekspedisi::class)
            <a href="#form-ekspedisi" class="btn btn-success px-4 py-2">Tambah Ekspedisi</a>
        @endcan
        <a href="{{ route('ekspedisi.daftar') }}" class="btn btn-outline-success px-4 py-2">Lihat Daftar</a>
        <a href="{{ route('pelanggan.index') }}">Daftar Pelanggan</a>S
    </div>
</section>

@can('create', \App\Models\Ekspedisi::class)
    @include('ekspedisi.form')
@else
    <div class="container">
        <div class="alert alert-info mt-4">
            Hanya admin dan staf yang dapat menambah data ekspedisi.
            @guest
                Silakan <a href="{{ route('login') }}">login</a> terlebih dahulu.
            @endguest
        </div>
    </div>
@endcan
@endsection