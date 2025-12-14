<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengadaan</title>
    <link rel="stylesheet" href="{{ asset('css/pengadaan/create.css') }}">
</head>

<body>
<div class="container">
    <h2>Tambah Pengadaan</h2>

    <form action="{{ route('pengadaan.store') }}" method="POST">
        @csrf

        <label>User:</label>
        <select name="user_iduser" required>
            <option value="">-- Pilih User --</option>
            @foreach($user as $u)
                <option value="{{ $u->iduser }}">{{ $u->username }}</option>
            @endforeach
        </select>

        <label>Vendor:</label>
        <select name="vendor_idvendor" required>
            <option value="">-- Pilih Vendor --</option>
            @foreach($vendor as $v)
                <option value="{{ $v->idvendor }}">{{ $v->nama_vendor }}</option>
            @endforeach
        </select>

        <h3>Detail Barang</h3>

        <br>

        <table id="barangTable" class="table-barang">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="barangBody">
                <tr>
                    <td>
                        <select name="detail[0][idbarang]" class="barang-select" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barang as $b)
                                <option value="{{ $b->idbarang }}" data-harga="{{ $b->harga }}">
                                    {{ $b->nama }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="number" name="detail[0][jumlah]" class="qty" min="1" value="1"></td>
                    <td><input type="number" name="detail[0][harga_satuan]" class="harga" readonly></td>
                    <td><input type="number" name="detail[0][sub_total]" class="subtotal" readonly></td>
                    <td><button type="button" class="hapus-row">X</button></td>
                </tr>
            </tbody>
        </table>

        <button type="button" id="addRow">+ Tambah Barang</button>

        <label>Subtotal Pengadaan:</label>
        <input type="number" id="subtotal_nilai" name="subtotal_nilai" readonly>

        <label>PPN (11%):</label>
        <input type="number" id="ppn" name="ppn" readonly>

        <label>Total Nilai:</label>
        <input type="number" id="total_nilai" name="total_nilai" readonly>

        <button type="submit" class="btn-submit">Simpan</button>
        <a href="{{ route('pengadaan.index') }}" class="btn-cancel">Batal</a>
    </form>
</div>

<script>
let index = 1;

document.getElementById('addRow').addEventListener('click', function () {
    let row = `
        <tr>
            <td>
                <select name="detail[${index}][idbarang]" class="barang-select" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach($barang as $b)
                        <option value="{{ $b->idbarang }}" data-harga="{{ $b->harga }}">
                            {{ $b->nama }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td><input type="number" name="detail[${index}][jumlah]" class="qty" min="1" value="1"></td>
            <td><input type="number" name="detail[${index}][harga_satuan]" class="harga" readonly></td>
            <td><input type="number" name="detail[${index}][sub_total]" class="subtotal" readonly></td>
            <td><button type="button" class="hapus-row">X</button></td>
        </tr>
    `;
    document.getElementById('barangBody').insertAdjacentHTML('beforeend', row);
    index++;
});

document.addEventListener('input', function (e) {
    if (e.target.classList.contains('barang-select')) {
        let harga = e.target.selectedOptions[0].dataset.harga;
        let row = e.target.closest('tr');
        row.querySelector('.harga').value = harga;

        let qty = row.querySelector('.qty').value;
        row.querySelector('.subtotal').value = qty * harga;

        hitungTotal();
    }

    if (e.target.classList.contains('qty')) {
        let row = e.target.closest('tr');
        let harga = row.querySelector('.harga').value;
        row.querySelector('.subtotal').value = e.target.value * harga;

        hitungTotal();
    }
});

document.addEventListener('click', function (e) {
    if (e.target.classList.contains('hapus-row')) {
        e.target.closest('tr').remove();
        hitungTotal();
    }
});

function hitungTotal() {
    let subtotals = document.querySelectorAll('.subtotal');
    let subtotal = 0;
    subtotals.forEach(s => subtotal += Number(s.value));

    document.getElementById('subtotal_nilai').value = subtotal;

    let ppn = Math.round(subtotal * 0.11);
    document.getElementById('ppn').value = ppn;

    document.getElementById('total_nilai').value = subtotal + ppn;
}
</script>

</body>
</html>
