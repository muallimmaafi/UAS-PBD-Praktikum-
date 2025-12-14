<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengadaan</title>
    <link rel="stylesheet" href="{{ asset('css/pengadaan/edit.css') }}">
</head>

<body>
<div class="container">
    <h2>Edit Pengadaan</h2>

    <form action="{{ route('pengadaan.update', $pengadaan->idpengadaan) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Tanggal:</label>
        <input type="datetime-local" name="created_at"
               value="{{ date('Y-m-d\TH:i', strtotime($pengadaan->created_at)) }}" required>

        <label>User Input:</label>
        <select name="user_iduser" required>
            @foreach($user as $u)
                <option value="{{ $u->iduser }}" {{ $pengadaan->user_iduser == $u->iduser ? 'selected' : '' }}>
                    {{ $u->username }}
                </option>
            @endforeach
        </select>

        <label>Vendor:</label>
        <select name="vendor_idvendor" required>
            @foreach($vendor as $v)
                <option value="{{ $v->idvendor }}" {{ $pengadaan->vendor_idvendor == $v->idvendor ? 'selected' : '' }}>
                    {{ $v->nama_vendor }}
                </option>
            @endforeach
        </select>

        <label>Subtotal Nilai:</label>
        <input type="number" id="subtotal" name="subtotal_nilai" value="{{ $pengadaan->subtotal_nilai }}" readonly>

        <label>PPN (11%):</label>
        <input type="number" id="ppn" name="ppn" value="{{ $pengadaan->ppn }}" readonly>

        <label>Total Nilai:</label>
        <input type="number" id="total" name="total_nilai" value="{{ $pengadaan->total_nilai }}" readonly>

        <label>Status:</label>
        <select name="status">
            <option value="1" {{ $pengadaan->status == 1 ? 'selected' : '' }}>Aktif</option>
            <option value="0" {{ $pengadaan->status == 0 ? 'selected' : '' }}>Tidak Aktif</option>
        </select>

        <button type="submit" class="btn-save">Simpan Perubahan</button>
    </form>

    <br>
    
    <h3>Detail Barang dalam Pengadaan</h3>

    <table class="table" id="detailTable">
        <thead>
            <tr>
                <th>Barang</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody id="detailBody">
            @foreach($detail as $i => $d)
            <tr>
                <form action="{{ route('detail_pengadaan.update', $d->iddetail_pengadaan) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <td>
                        <select name="idbarang" class="barang-select" required>
                            @foreach($barang as $b)
                                <option 
                                    value="{{ $b->idbarang }}"
                                    data-harga="{{ $b->harga }}"
                                    {{ $d->idbarang == $b->idbarang ? 'selected' : '' }}>
                                    {{ $b->nama }}
                                </option>
                            @endforeach
                        </select>
                    </td>

                    <td><input type="number" name="jumlah" class="qty" value="{{ $d->jumlah }}" required></td>

                    <td><input type="number" name="harga_satuan" class="harga" value="{{ $d->harga_satuan }}" readonly></td>

                    <td><input type="number" name="sub_total" class="subtotal" value="{{ $d->sub_total }}" readonly></td>

                    <td>
                        <div class="aksi-btn">
                            <button type="submit" class="btn-update">Update</button>

                            <a href="{{ route('detail_pengadaan.destroy', $d->iddetail_pengadaan) }}"
                            onclick="return confirm('Hapus item ini?')"
                            class="btn-delete">
                            Hapus
                            </a>
                        </div>
                    </td>

                </form>
            </tr>
            @endforeach
        </tbody>
    </table>

    <br>
    
    <h3>Tambah Detail Barang</h3>

    <button type="button" id="addRow">+ Tambah Barang</button>

    <form action="{{ route('detail_pengadaan.store') }}" method="POST" id="formTambah">
        @csrf
        <input type="hidden" name="idpengadaan" value="{{ $pengadaan->idpengadaan }}">

        <table class="table" id="tambahTable">
            <tbody id="tambahBody"></tbody>
        </table>

        <button type="submit">Simpan Barang Baru</button>
    </form>

    <br>

    <div class="form-group mb-3">
        <label for="status">Status</label>
        <select name="status" id="status" class="form-control" required>
            <option value="1" {{ $pengadaan->status == 1 ? 'selected' : '' }}>Aktif</option>
            <option value="0" {{ $pengadaan->status == 0 ? 'selected' : '' }}>Tidak Aktif</option>
        </select>
    </div>

</div>

<script>
let index = 0;

document.getElementById('addRow').addEventListener('click', function () {
    let row = `
    <tr>
        <td>
            <select name="detail[${index}][idbarang]" class="barang-select-baru" required>
                <option value="">-- Pilih Barang --</option>
                @foreach($barang as $b)
                    <option value="{{ $b->idbarang }}" data-harga="{{ $b->harga }}">
                        {{ $b->nama }}
                    </option>
                @endforeach
            </select>
        </td>

        <td><input type="number" name="detail[${index}][jumlah]" class="qty-baru" min="1" value="1"></td>

        <td><input type="number" name="detail[${index}][harga_satuan]" class="harga-baru" readonly></td>

        <td><input type="number" name="detail[${index}][sub_total]" class="subtotal-baru" readonly></td>

        <td><button type="button" class="hapus-row">X</button></td>
    </tr>`;

    document.getElementById('tambahBody').insertAdjacentHTML('beforeend', row);

    index++;
});


document.addEventListener('change', function (e) {

    if (e.target.classList.contains('barang-select')) {
        let row = e.target.closest('tr');
        let harga = e.target.selectedOptions[0].dataset.harga;

        row.querySelector('.harga').value = harga;

        let qty = row.querySelector('.qty').value;
        row.querySelector('.subtotal').value = qty * harga;

        hitungTotal();
    }
});

document.addEventListener('input', function (e) {

    if (e.target.classList.contains('qty')) {
        let row = e.target.closest('tr');
        let harga = row.querySelector('.harga').value;

        row.querySelector('.subtotal').value = e.target.value * harga;

        hitungTotal();
    }
});


document.addEventListener('change', function (e) {

    if (e.target.classList.contains('barang-select-baru')) {
        let row = e.target.closest('tr');
        let harga = e.target.selectedOptions[0].dataset.harga;

        row.querySelector('.harga-baru').value = harga;

        let qty = row.querySelector('.qty-baru').value;
        row.querySelector('.subtotal-baru').value = qty * harga;

        hitungTotal();
    }
});

document.addEventListener('input', function (e) {

    if (e.target.classList.contains('qty-baru')) {
        let row = e.target.closest('tr');
        let harga = row.querySelector('.harga-baru').value;

        row.querySelector('.subtotal-baru').value = e.target.value * harga;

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
    let subtotal = 0;

    document.querySelectorAll('.subtotal').forEach(s => subtotal += Number(s.value));
    document.querySelectorAll('.subtotal-baru').forEach(s => subtotal += Number(s.value));

    document.getElementById('subtotal').value = subtotal;

    let ppn = Math.round(subtotal * 0.11);
    document.getElementById('ppn').value = ppn;

    document.getElementById('total').value = subtotal + ppn;
}

</script>

</body>
</html>