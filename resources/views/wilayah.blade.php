<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Wilayah Alamat Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: whitesmoke">
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: darkslategray">
        <div class="container">
            <a class="navbar-brand" href="/">Toko Online UMKM</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="p-4 border rounded bg-white">
            <h2 style="color: darkslategray">Daftar Wilayah Alamat Pelanggan</h2>
            <p class="text-muted">Data provinsi dari API Wilayah Indonesia, dipakai untuk alamat pengiriman pelanggan.</p>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead style="background-color: darkslategray; color: white">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Provinsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($provinsi as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item['id'] }}</td>
                                <td>{{ $item['name'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Data tidak tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
