<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penjualan</title>
    <link rel="stylesheet" href="{{ asset('css/penjualan/create.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        table { width:100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border:1px solid #ddd; padding: 8px; text-align:center; }
        th { background-color: #f0f0f0; }
        .btn { padding: 6px 12px; cursor:pointer; margin-top: 10px; }
        .btn-add { background-color: #2F6BFF; color: #fff; border:none; }
        .btn-remove { background-color: #FF4D4F; color:#fff; border:none; }
    </style>
</head>
<body>
<div class="container">
    <h2>Tambah Penjualan</h2>

    <form action="{{ route('penjualan.store') }}" method="POST" id="formPenjualan">
        @csrf

        <label>User:</label>
        <select name="iduser" required>
            @foreach($user as $u)
                <option value="{{ $u->iduser }}">{{ $u->username }}</option>
            @endforeach
        </select>

        <label>Margin Penjualan (%):</label>
        <select name="idmargin_penjualan" required>
            @foreach($margin as $m)
                <option value="{{ $m->idmargin_penjualan }}">{{ $m->persen }}%</option>
            @endforeach
        </select>

        <hr>

        <h3>Detail Barang</h3>
        <table id="tableDetail">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Qty</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tbodyDetail">
                <tr>
                    <td>
                        <select name="detail[0][idbarang]" class="select-barang" required>
                            @foreach($barang as $b)
                                <option value="{{ $b->idbarang }}" data-harga="{{ $b->harga }}">{{ $b->nama }} (Rp{{ number_format($b->harga,0,',','.') }})</option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="number" name="detail[0][jumlah]" class="jumlah" value="1" min="1" required></td>
                    <td><input type="number" name="detail[0][harga_satuan]" class="harga_satuan" readonly></td>
                    <td><input type="number" name="detail[0][subtotal]" class="subtotal" readonly></td>
                    <td><button type="button" class="btn btn-remove" onclick="removeRow(this)">Hapus</button></td>
                </tr>
            </tbody>
        </table>
        <button type="button" class="btn btn-add" onclick="addRow()">Tambah Barang</button>

        <div style="margin-top:10px;">
            <label>Grand Total: </label>
            <input type="number" id="grandTotal" readonly>
        </div>

        <button type="submit" class="btn btn-add">Simpan Penjualan</button>
    </form>
</div>

<script>
function formatCurrency(num) {
    return num.toLocaleString('id-ID');
}

function updateRow(row){
    const select = row.querySelector('.select-barang');
    const qty = Number(row.querySelector('.jumlah').value) || 0;
    const harga = Number(select.selectedOptions[0].dataset.harga) || 0;
    row.querySelector('.harga_satuan').value = harga;
    row.querySelector('.subtotal').value = qty * harga;
    updateGrandTotal();
}

function updateGrandTotal(){
    let total = 0;
    document.querySelectorAll('.subtotal').forEach(inp => {
        total += Number(inp.value) || 0;
    });
    document.getElementById('grandTotal').value = total;
}

document.addEventListener('input', function(e){
    if(e.target.classList.contains('jumlah') || e.target.classList.contains('select-barang')){
        const row = e.target.closest('tr');
        updateRow(row);
    }
});

function addRow(){
    const tbody = document.getElementById('tbodyDetail');
    const index = tbody.rows.length;
    const row = tbody.rows[0].cloneNode(true);

    row.querySelector('.jumlah').value = 1;
    row.querySelector('.subtotal').value = 0;
    row.querySelector('.harga_satuan').value = 0;
    row.querySelector('.select-barang').selectedIndex = 0;

    row.querySelectorAll('select, input').forEach(el=>{
        const name = el.getAttribute('name');
        el.setAttribute('name', name.replace(/\d+/, index));
    });

    tbody.appendChild(row);
    updateRow(row);
}

function removeRow(btn){
    const tbody = document.getElementById('tbodyDetail');
    if(tbody.rows.length > 1){
        btn.closest('tr').remove();
        updateGrandTotal();
    } else {
        alert('Minimal 1 barang harus diinput');
    }
}

document.querySelectorAll('#tbodyDetail tr').forEach(updateRow);
</script>
</body>
</html>
