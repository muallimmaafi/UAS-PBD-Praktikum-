<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengadaan</title>
    <link rel="stylesheet" href="{{ asset('css/pengadaan/detail.css') }}">
</head>
<body>

<div class="container">
    <h2>Detail Pengadaan</h2>

    <div class="card">
        <p><strong>ID Pengadaan:</strong> {{ $pengadaan->idpengadaan }}</p>
        <p><strong>Tanggal:</strong> {{ $pengadaan->created_at }}</p>
        <p><strong>User:</strong> {{ $pengadaan->nama_user }}</p>
        <p><strong>Vendor:</strong> {{ $pengadaan->nama_vendor }}</p>
        <p><strong>Subtotal:</strong> Rp{{ number_format($pengadaan->subtotal_nilai, 0, ',', '.') }}</p>
        <p><strong>PPN:</strong> Rp{{ number_format($pengadaan->ppn, 0, ',', '.') }}</p>
        <p><strong>Total:</strong> Rp{{ number_format($pengadaan->total_nilai, 0, ',', '.') }}</p>
    </div>

    <h3>Detail Barang</h3>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Barang</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach($detail as $d)
            <tr>
                <td>{{ $d->nama_barang }}</td>
                <td>{{ $d->qty }}</td>
                <td>Rp{{ number_format($d->harga, 0, ',', '.') }}</td>
                <td>Rp{{ number_format($d->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('pengadaan.index') }}" class="btn-kembali">Kembali</a>
</div>

</body>
</html>
