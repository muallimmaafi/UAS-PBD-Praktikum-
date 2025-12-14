<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Penerimaan</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/penerimaan/edit.css') }}">
</head>
<body>
<div class="container">
    <h2>Edit Penerimaan {{ $penerimaan->idpenerimaan }}</h2>

    <form action="{{ route('penerimaan.update', $penerimaan->idpenerimaan) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Pengadaan (ref):</label>
        <select name="idpengadaan" required>
            @foreach($pengadaan as $pg)
                <option value="{{ $pg->idpengadaan }}" {{ $pg->idpengadaan == $penerimaan->idpengadaan ? 'selected':'' }}>
                    {{ $pg->idpengadaan }} — {{ $pg->created_at }}
                </option>
            @endforeach
        </select>

        <label>User:</label>
        <select name="iduser" required>
            @foreach($user as $u)
                <option value="{{ $u->iduser }}" {{ $penerimaan->iduser == $u->iduser ? 'selected':'' }}>
                    {{ $u->username }}
                </option>
            @endforeach
        </select>

        <label>Status:</label>
        <select name="status" required>
            <option value="1" {{ $penerimaan->status == 1 ? 'selected':'' }}>Aktif</option>
            <option value="0" {{ $penerimaan->status == 0 ? 'selected':'' }}>Tidak Aktif</option>
        </select>

        <h3>Detail Penerimaan</h3>
        <table class="table" id="tableEdit">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Qty Pesan</th>
                    <th>Qty Diterima</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody id="tbodyEdit">
                @foreach($detail as $i => $d)
                <tr>
                    <td>
                        {{ $d->nama_barang }}
                        <input type="hidden" name="detail[{{ $i }}][iddetail_penerimaan]" value="{{ $d->iddetail_penerimaan }}">
                        <input type="hidden" name="detail[{{ $i }}][idbarang]" value="{{ $d->idbarang }}">
                    </td>
                    <td>
                        {{ $d->jumlah_pesan ?? '-' }}
                        <input type="hidden" name="detail[{{ $i }}][jumlah_pesan]" value="{{ $d->jumlah_pesan }}">
                    </td>
                    <td><input type="number" name="detail[{{ $i }}][jumlah_terima]" class="jumlah_terima" value="{{ $d->jumlah_terima }}"></td>
                    <td><input type="number" name="detail[{{ $i }}][harga_satuan_terima]" class="harga_satuan" value="{{ $d->harga_satuan_terima }}" readonly></td>
                    <td><input type="number" name="detail[{{ $i }}][sub_total_terima]" class="sub_total" value="{{ $d->sub_total_terima }}" readonly></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div id="statusContainer" style="text-align:right; margin-top:10px;">
            Status: <span id="statusLabel">
                {{ $penerimaan->status == 1 ? 'Aktif' : 'Belum Aktif' }}
            </span>
        </div>

        <div style="text-align:right; margin-top:10px;">
            <label>Grand Total: </label>
            <input type="number" id="grandTotal" readonly>
        </div>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('penerimaan.index') }}">Kembali</a>
    </form>
</div>

<script>
function hitungGrand(){
    let t = 0;
    document.querySelectorAll('.sub_total').forEach(s => t += Number(s.value) || 0);
    document.getElementById('grandTotal').value = t;
}
document.addEventListener('input', function(e){
    if (e.target.classList.contains('jumlah_terima')) {
        const row = e.target.closest('tr');
        const harga = Number(row.querySelector('.harga_satuan').value) || 0;
        row.querySelector('.sub_total').value = Number(e.target.value) * harga;
        hitungGrand();
    }
});
window.addEventListener('load', hitungGrand);

function hitungGrand(){
    let t = 0;
    let allMatch = true;

    document.querySelectorAll('#tbodyEdit tr').forEach(row => {
        const qtyTerima = Number(row.querySelector('.jumlah_terima').value) || 0;
        const qtyPesan = Number(row.cells[1].textContent) || 0;
        const harga = Number(row.querySelector('.harga_satuan').value) || 0;

        row.querySelector('.sub_total').value = qtyTerima * harga;
        t += qtyTerima * harga;

        if(qtyTerima !== qtyPesan){
            allMatch = false;
        }
    });

    document.getElementById('grandTotal').value = t;

    const statusLabel = document.getElementById('statusLabel');
    if(allMatch){
        statusLabel.textContent = 'Aktif';
        statusLabel.style.color = 'green';
    } else {
        statusLabel.textContent = 'Belum Aktif';
        statusLabel.style.color = 'red';
    }
}

document.addEventListener('input', function(e){
    if (e.target.classList.contains('jumlah_terima')) {
        hitungGrand();
    }
});

window.addEventListener('load', hitungGrand);

</script>
</body>
</html>
