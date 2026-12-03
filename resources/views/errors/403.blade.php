@extends('layouts.app')

@section('title', '403 - Akses Ditolak')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="kotak-konten text-center">
                <h1 class="display-1 fw-bold text-danger">403</h1>
                <h2 class="h4 mb-3">Akses Ditolak</h2>
                <p class="text-muted">
                    {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses.' }}
                </p>
                <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
                <a href="{{ route('home') }}" class="btn btn-success">Ke Beranda</a>
            </div>
        </div>
    </div>
</div>
@endsection