<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Penerimaan</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/penerimaan/create.css') }}">
</head>
<body>
<div class="container">
    <h2>Tambah Penerimaan</h2>

    <form action="{{ route('penerimaan.store') }}" method="POST" id="formPenerimaan">
        @csrf

        <label>Pilih Pengadaan (ID):</label>
        <select id="selectPengadaan" name="idpengadaan" required>
            <option value="">-- Pilih Pengadaan --</option>
            @foreach($pengadaan as $pg)
                <option value="{{ $pg->idpengadaan }}">
                    {{ $pg->idpengadaan }} — Tgl: {{ $pg->created_at }}
                </option>
            @endforeach
        </select>

        <label>User Input:</label>
        <select name="iduser" required>
            @foreach($user as $u)
                <option value="{{ $u->iduser }}">{{ $u->username }}</option>
            @endforeach
        </select>

        <h3>Detail Barang (otomatis dari Pengadaan)</h3>
        <table class="table" id="tableDetail">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Qty Pesan</th>
                    <th>Qty Diterima</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody id="tbodyDetail">
                <tr><td colspan="5">Pilih pengadaan untuk load barang...</td></tr>
            </tbody>
        </table>

        <div id="statusContainer" style="text-align:right; margin-top:10px;">
            Status: <span id="statusLabel" style="font-weight:bold; color:red;">Belum Aktif</span>
        </div>

        <div style="text-align:right; margin-top:10px;">
            <label>Grand Total: </label>
            <input type="number" id="grandTotal" readonly>
        </div>

        <button type="submit" class="btn-submit">Simpan Penerimaan</button>
        <a href="{{ route('penerimaan.index') }}" class="btn-cancel">Batal</a>
    </form>
</div>

<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

function rupiahFormat(x){
    return Number(x).toLocaleString('id-ID');
}

document.getElementById('selectPengadaan').addEventListener('change', async function(){
    const id = this.value;
    const tbody = document.getElementById('tbodyDetail');
    tbody.innerHTML = '<tr><td colspan="5">Loading...</td></tr>';
    document.getElementById('grandTotal').value = '';

    if (!id) {
        tbody.innerHTML = '<tr><td colspan="5">Pilih pengadaan untuk load barang...</td></tr>';
        return;
    }

    try {
        const res = await fetch(`/api/pengadaan/${id}/details`);
        if (!res.ok) throw new Error('Gagal load data');
        const data = await res.json();

        if (!data.length) {
            tbody.innerHTML = '<tr><td colspan="5">Tidak ada detail untuk pengadaan ini.</td></tr>';
            return;
        }

        tbody.innerHTML = '';
        data.forEach((row, idx) => {
            const tr = document.createElement('tr');
            const tdNama = document.createElement('td');
            tdNama.textContent = row.nama_barang;

            const hiddenIdBarang = `<input type="hidden" name="detail[${idx}][idbarang]" value="${row.idbarang}">`;
            const hiddenIdDetail = `<input type="hidden" name="detail[${idx}][iddetail_pengadaan]" value="${row.iddetail_pengadaan}">`;
            tdNama.innerHTML += hiddenIdBarang + hiddenIdDetail;

            const tdPesan = document.createElement('td');
            tdPesan.textContent = row.jumlah_pesan;

            const tdTerima = document.createElement('td');
            tdTerima.innerHTML = `<input type="number" name="detail[${idx}][jumlah_terima]" class="jumlah_terima" value="${row.jumlah_pesan}" min="0">`;

            const tdHarga = document.createElement('td');
            tdHarga.innerHTML = `<input type="number" name="detail[${idx}][harga_satuan_terima]" class="harga_satuan" value="${row.harga_satuan}" readonly>`;

            const sub = Number(row.jumlah_pesan) * Number(row.harga_satuan);
            const tdSub = document.createElement('td');
            tdSub.innerHTML = `<input type="number" name="detail[${idx}][sub_total_terima]" class="sub_total" value="${sub}" readonly>`;

            tr.appendChild(tdNama);
            tr.appendChild(tdPesan);
            tr.appendChild(tdTerima);
            tr.appendChild(tdHarga);
            tr.appendChild(tdSub);

            tbody.appendChild(tr);
        });

        hitungGrandTotal();
    } catch (err) {
        tbody.innerHTML = `<tr><td colspan="5">Error load barang: ${err.message}</td></tr>`;
        console.error(err);
    }
});

document.addEventListener('input', function(e){
    if (e.target.classList.contains('jumlah_terima')) {
        const row = e.target.closest('tr');
        const qty = Number(e.target.value) || 0;
        const harga = Number(row.querySelector('.harga_satuan').value) || 0;
        row.querySelector('.sub_total').value = qty * harga;
        hitungGrandTotal();
    }
});

function hitungGrandTotal(){
    let total = 0;
    document.querySelectorAll('.sub_total').forEach(inp => {
        total += Number(inp.value) || 0;
    });
    document.getElementById('grandTotal').value = total;
}

function hitungGrandTotal(){
    let total = 0;
    let allMatch = true;

    document.querySelectorAll('#tbodyDetail tr').forEach(row => {
        const qtyTerima = Number(row.querySelector('.jumlah_terima')?.value || 0);
        const qtyPesan = Number(row.cells[1].textContent || 0);
        const harga = Number(row.querySelector('.harga_satuan')?.value || 0);
        row.querySelector('.sub_total').value = qtyTerima * harga;
        total += qtyTerima * harga;

        if (qtyTerima !== qtyPesan) {
            allMatch = false;
        }
    });

    document.getElementById('grandTotal').value = total;

    const statusLabel = document.getElementById('statusLabel');
    if (allMatch) {
        statusLabel.textContent = 'Aktif';
        statusLabel.style.color = 'green';
    } else {
        statusLabel.textContent = 'Belum Aktif';
        statusLabel.style.color = 'red';
    }
}
</script>

</body>
</html>
