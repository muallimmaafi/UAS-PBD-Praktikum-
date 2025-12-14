<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Retur</title>
    <link rel="stylesheet" href="{{ asset('css/retur/detail.css') }}">
</head>
<body>
    <div class="container">
        <h2>Detail Retur {{ $retur->idretur }}</h2>

        <div class="info-box">
            <p><strong>ID Retur:</strong> {{ $retur->idretur }}</p>
            <p><strong>ID Penerimaan:</strong> {{ $retur->idpenerimaan }}</p>
            <p><strong>Tanggal Retur:</strong> {{ $retur->created_at }}</p>
            <p><strong>Tanggal Penerimaan:</strong> {{ $retur->tgl_penerimaan }}</p>
        </div>

        <h3>Detail Barang Retur</h3>

        <table class="table">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Qty Diterima</th>
                    <th>Qty Retur</th>
                    <th>Alasan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($detail as $d)
                <tr>
                    <td>{{ $d->nama_barang }}</td>
                    <td>{{ $d->jumlah_terima }}</td>
                    <td>{{ $d->jumlah_retur }}</td>
                    <td>{{ $d->alasan }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('retur.index') }}" class="btn-back">Kembali</a>
    </div>
</body>
</html>
