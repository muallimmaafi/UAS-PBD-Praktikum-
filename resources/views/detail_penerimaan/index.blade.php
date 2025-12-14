<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penerimaan</title>
    <link rel="stylesheet" href="{{ asset('css/penerimaan/detail.css') }}">
</head>
<body>

<div class="container">
    <h2>Detail Penerimaan {{ $penerimaan->idpenerimaan }}</h2>
    <div class="card">
        <p><strong>User:</strong> {{ $penerimaan->nama_user }}</p>
        <p><strong>Pengadaan:</strong> {{ $penerimaan->idpengadaan }} ({{ $penerimaan->tgl_pengadaan }})</p>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Jumlah Diterima</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($detail as $d)
            <tr>
                <td>{{ $d->nama_barang }}</td>
                <td>{{ $d->jumlah_terima }}</td>
                <td>Rp{{ number_format($d->harga_satuan_terima, 0, ',', '.') }}</td>
                <td>Rp{{ number_format($d->sub_total_terima, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="text-align:right;"><strong>Grand Total</strong></td>
                <td>Rp{{ number_format($detail->sum('sub_total_terima'), 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <a href="{{ route('penerimaan.index') }}" class="btn-kembali">Kembali</a>
    </div>
</body>
</html>
