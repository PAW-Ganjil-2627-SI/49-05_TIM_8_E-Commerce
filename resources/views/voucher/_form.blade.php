{{--
    Variabel yang dibaca form ini:
      $voucher -> data voucher (tidak ada saat tambah)
      $semua   -> true: tampilkan semua kolom (tambah / admin), false: kolom terbatas (kasir)
--}}
@php($semua = $semua ?? true)

<div class="row g-3 mb-3">

    @if ($semua)
        <div class="col-md-6">
            <label for="kode" class="form-label">Kode Voucher</label>
            <input type="text" class="form-control @error('kode') is-invalid @enderror" id="kode" name="kode"
                   maxlength="30" value="{{ old('kode', $voucher->kode ?? '') }}" required>
        </div>

        <div class="col-md-6">
            <label for="jenis" class="form-label">Jenis Diskon</label>
            <select class="form-select @error('jenis') is-invalid @enderror" id="jenis" name="jenis" required>
                <option value="persen"  @selected(old('jenis', $voucher->jenis ?? 'persen') == 'persen')>Persen</option>
                <option value="nominal" @selected(old('jenis', $voucher->jenis ?? 'persen') == 'nominal')>Nominal</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="nilai_diskon" class="form-label">Nilai Diskon</label>
            <input type="number" class="form-control @error('nilai_diskon') is-invalid @enderror" id="nilai_diskon"
                   name="nilai_diskon" min="0" value="{{ old('nilai_diskon', $voucher->nilai_diskon ?? '') }}" required>
        </div>
    @else
        <div class="col-12">
            <div class="alert alert-secondary mb-0">
                Voucher <strong>{{ $voucher->kode }}</strong>
                ({{ ucfirst($voucher->jenis) }}, nilai {{ number_format($voucher->nilai_diskon, 0, ',', '.') }}).
                Kode, jenis, dan nilai diskon hanya bisa diubah oleh admin.
            </div>
        </div>
    @endif

    <div class="col-md-6">
        <label for="minimum_spend" class="form-label">Minimum Spend</label>
        <input type="number" class="form-control @error('minimum_spend') is-invalid @enderror" id="minimum_spend"
               name="minimum_spend" min="0" value="{{ old('minimum_spend', $voucher->minimum_spend ?? 0) }}" required>
    </div>

    <div class="col-md-6">
        <label for="berlaku" class="form-label">Berlaku sampai</label>
        <input type="date" class="form-control @error('berlaku') is-invalid @enderror" id="berlaku" name="berlaku"
               value="{{ old('berlaku', isset($voucher) ? \Carbon\Carbon::parse($voucher->berlaku)->format('Y-m-d') : '') }}" required>
    </div>

    <div class="col-md-6">
        <span class="form-label d-block">Status</span>
        <div class="form-check form-check-inline mt-2">
            <input class="form-check-input" type="radio" name="status" id="status_aktif" value="aktif"
                   @checked(old('status', $voucher->status ?? 'aktif') == 'aktif')>
            <label class="form-check-label" for="status_aktif">Aktif</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="status" id="status_nonaktif" value="nonaktif"
                   @checked(old('status', $voucher->status ?? 'aktif') == 'nonaktif')>
            <label class="form-check-label" for="status_nonaktif">Nonaktif</label>
        </div>
    </div>

</div>