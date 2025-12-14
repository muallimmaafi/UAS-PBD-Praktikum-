<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penjualan</title>
    <link rel="stylesheet" href="{{ asset('css/penjualan/detail.css') }}">
</head>
<body>
    <div class="container">
        <h2>Detail Penjualan</h2>

        <div>
            <strong>No Penjualan:</strong> {{ $penjualan->idpenjualan }} <br>
            <strong>Tanggal:</strong> {{ $penjualan->created_at }}
        </div>

        <br>

        <h3>Daftar Detail Penjualan</h3>

        <table class="table">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($detail as $d)
                    <tr>
                        <td>{{ $d->nama }}</td>
                        <td>{{ $d->jumlah }}</td>
                        <td>Rp{{ number_format($d->subtotal,0,',','.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

<script>
let i = 1;

document.getElementById('addRow').onclick = function() {
    let row = `
    <tr>
        <td>
            <select name="barang[${i}][idbarang]" class="form-control barang">
                <option value="">- pilih barang -</option>
                @foreach ($barang as $b)
                    <option value="{{ $b->idbarang }}" data-harga="{{ $b->harga }}">
                        {{ $b->nama }}
                    </option>
                @endforeach
            </select>
        </td>
        <td><input type="number" name="barang[${i}][jumlah]" class="form-control jumlah"></td>
        <td><input type="text" name="barang[${i}][subtotal]" class="form-control subtotal" readonly></td>
    </tr>
    `;
    document.getElementById('rows').insertAdjacentHTML('beforeend', row);
    i++;
};

document.addEventListener('input', function(e) {
    if (e.target.classList.contains('jumlah') || e.target.classList.contains('barang')) {
        let row = e.target.closest('tr');
        let harga = row.querySelector('.barang').selectedOptions[0].dataset.harga || 0;
        let jumlah = row.querySelector('.jumlah').value || 0;
        row.querySelector('.subtotal').value = (harga * jumlah);
    }
});
</script>

</body>