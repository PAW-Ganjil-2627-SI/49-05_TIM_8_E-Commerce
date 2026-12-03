@extends('layouts.app')

@section('title', 'Edit Ekspedisi')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="kotak-konten">
                <h2 class="h4 fw-bold judul-halaman border-bottom pb-2">Edit Data Ekspedisi</h2>

                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                @cannot('ubahTarif', $ekspedisi)
                    <div class="alert alert-info">
                        Sebagai staf, Anda tidak dapat mengubah Kode dan Biaya Kirim.
                    </div>
                @endcannot

                <form action="{{ route('ekspedisi.update', $ekspedisi) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kode Ekspedisi</label>
                            <input type="text" class="form-control" name="kode"
                                value="{{ old('kode', $ekspedisi->kode) }}" required
                                @cannot('ubahTarif', $ekspedisi) readonly @endcannot>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Ekspedisi</label>
                            <input type="text" class="form-control" name="nama"
                                value="{{ old('nama', $ekspedisi->nama) }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Jenis Layanan</label>
                            <select class="form-select" name="layanan" required>
                                @foreach (['Reguler', 'Express'] as $pilihan)
                                    <option value="{{ $pilihan }}" @selected($ekspedisi->layanan == $pilihan)>{{ $pilihan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Zona Pengiriman</label>
                            <select class="form-select" name="zona" required>
                                @foreach (['Zona 1', 'Zona 2', 'Zona 3'] as $pilihan)
                                    <option value="{{ $pilihan }}" @selected($ekspedisi->zona == $pilihan)>{{ $pilihan }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Estimasi Pengiriman (hari)</label>
                            <input type="number" class="form-control" name="estimasi" min="1"
                                value="{{ old('estimasi', $ekspedisi->estimasi) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Biaya Kirim (Rp)</label>
                            <input type="number" class="form-control" name="biaya" min="0"
                                value="{{ old('biaya', $ekspedisi->biaya) }}" required
                                @cannot('ubahTarif', $ekspedisi) readonly @endcannot>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select class="form-select" name="status" required>
                            @foreach (['Aktif', 'Nonaktif'] as $pilihan)
                                <option value="{{ $pilihan }}" @selected($ekspedisi->status == $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('ekspedisi.daftar') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection