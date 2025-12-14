<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Penjualan</title>
<link rel="stylesheet" href="{{ asset('css/penjualan/edit.css') }}">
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
<h2>Edit Penjualan {{ $penjualan->idpenjualan }}</h2>

<form action="{{ route('penjualan.update', $penjualan->idpenjualan) }}" method="POST">
    @csrf
    @method('PUT')

    <label>User:</label>
    <select name="iduser" required>
        @foreach($user as $u)
            <option value="{{ $u->iduser }}" {{ $penjualan->iduser == $u->iduser ? 'selected':'' }}>{{ $u->username }}</option>
        @endforeach
    </select>

    <label>Margin Penjualan (%):</label>
    <select name="idmargin_penjualan" required>
        @foreach($margin as $m)
            <option value="{{ $m->idmargin_penjualan }}" {{ $penjualan->idmargin_penjualan == $m->idmargin_penjualan ? 'selected':'' }}>
                {{ $m->persen }}%
            </option>
        @endforeach
    </select>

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
            @foreach($detail as $i => $d)
            <tr>
                <td>
                    <select name="detail[{{ $i }}][idbarang]" class="select-barang" required>
                        @foreach($barang as $b)
                            <option value="{{ $b->idbarang }}" data-harga="{{ $b->harga }}" {{ $b->idbarang==$d->idbarang?'selected':'' }}>
                                {{ $b->nama }} (Rp{{ number_format($b->harga,0,',','.') }})
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="detail[{{ $i }}][iddetail_penjualan]" value="{{ $d->iddetail_penjualan }}">
                </td>
                <td><input type="number" name="detail[{{ $i }}][jumlah]" class="jumlah" value="{{ $d->jumlah }}" min="1" required></td>
                <td><input type="number" name="detail[{{ $i }}][harga_satuan]" class="harga_satuan" value="{{ $d->harga_satuan }}" readonly></td>
                <td><input type="number" name="detail[{{ $i }}][subtotal]" class="subtotal" value="{{ $d->subtotal }}" readonly></td>
                <td><button type="button" class="btn btn-remove" onclick="removeRow(this)">Hapus</button></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <button type="button" class="btn btn-add" onclick="addRow()">Tambah Barang</button>

    <div style="margin-top:10px;">
        <label>Grand Total: </label>
        <input type="number" id="grandTotal" readonly>
    </div>

    <button type="submit" class="btn btn-add">Simpan Perubahan</button>
</form>
</div>

<script>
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
    document.querySelectorAll('.subtotal').forEach(inp => total += Number(inp.value) || 0);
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
    row.querySelector('input[type=hidden]').value = '';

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
