<section id="form-ekspedisi" class="py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="kotak-konten">
                    <h2 class="h4 fw-bold judul-halaman border-bottom pb-2">Formulir Tambah Ekspedisi</h2>

                    @if ($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif

                    <form action="{{ route('ekspedisi.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kode" class="form-label fw-semibold">Kode Ekspedisi</label>
                                <input type="text" class="form-control" id="kode" name="kode"
                                    value="{{ old('kode') }}" placeholder="Contoh: EXP004" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nama" class="form-label fw-semibold">Nama Ekspedisi</label>
                                <input type="text" class="form-control" id="nama" name="nama"
                                    value="{{ old('nama') }}" placeholder="Contoh: Anteraja" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="layanan" class="form-label fw-semibold">Jenis Layanan</label>
                                <select class="form-select" id="layanan" name="layanan" required>
                                    <option value="" selected disabled>-- Pilih Layanan --</option>
                                    @foreach (['Reguler', 'Express'] as $pilihan)
                                        <option value="{{ $pilihan }}" @selected(old('layanan') == $pilihan)>{{ $pilihan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="zona" class="form-label fw-semibold">Zona Pengiriman</label>
                                <select class="form-select" id="zona" name="zona" required>
                                    <option value="" selected disabled>-- Pilih Zona --</option>
                                    @foreach (['Zona 1', 'Zona 2', 'Zona 3'] as $pilihan)
                                        <option value="{{ $pilihan }}" @selected(old('zona') == $pilihan)>{{ $pilihan }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="estimasi" class="form-label fw-semibold">Estimasi Pengiriman (hari)</label>
                                <input type="number" class="form-control" id="estimasi" name="estimasi"
                                    value="{{ old('estimasi') }}" min="1" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="biaya" class="form-label fw-semibold">Biaya Kirim (Rp)</label>
                                <input type="number" class="form-control" id="biaya" name="biaya"
                                    value="{{ old('biaya') }}" min="0" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2">Simpan Ekspedisi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>