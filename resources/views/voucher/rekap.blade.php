@extends('layouts.app')

@section('title', 'Tambah Voucher')

@section('content')
    <div class="kotak-konten">
        <h2 class="judul-halaman">Tambah Voucher</h2>

        @include('partials.alert')

        <form method="POST" action="{{ route('voucher.store') }}">
            @csrf

            @include('voucher._form', ['semua' => true])

            <button type="submit" class="btn btn-success">Simpan Voucher</button>
            <a href="{{ route('voucher.daftar') }}" class="btn btn-outline-secondary">Kembali ke Daftar</a>
        </form>
    </div>
@endsection