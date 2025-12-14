<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Retur</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/retur/create.css') }}">
</head>
<body>

<div class="container">
    <h2>Tambah Retur Penerimaan</h2>

    <form action="{{ route('retur.store') }}" method="POST" id="formRetur">
        @csrf

        <label>Pilih Penerimaan:</label>
        <select id="selectPenerimaan" name="idpenerimaan" required>
            <option value="">-- Pilih Penerimaan --</option>
            @foreach($penerimaan as $p)
                <option value="{{ $p->idpenerimaan }}">
                    {{ $p->idpenerimaan }} — {{ $p->created_at }}
                </option>
            @endforeach
        </select>

        <h3>Detail Barang</h3>

        <table class="table">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Qty Diterima</th>
                    <th>Qty Retur</th>
                    <th>Alasan</th>
                </tr>
            </thead>
            <tbody id="tbodyDetail">
                <tr>
                    <td colspan="4">Pilih penerimaan terlebih dahulu...</td>
                </tr>
            </tbody>
        </table>

        <div style="text-align:right; margin-top:10px;">
            <label>Total Retur:</label>
            <input type="number" id="totalRetur" readonly>
        </div>

        <button type="submit" class="btn-submit">Simpan Retur</button>
        <a href="{{ route('retur.index') }}" class="btn-cancel">Batal</a>
    </form>
</div>

<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

document.getElementById('selectPenerimaan').addEventListener('change', async function () {
    const id = this.value;
    const tbody = document.getElementById('tbodyDetail');
    tbody.innerHTML = "<tr><td colspan='4'>Loading...</td></tr>";

    if (!id) {
        tbody.innerHTML = "<tr><td colspan='4'>Pilih penerimaan dulu...</td></tr>";
        return;
    }

    try {
        const res = await fetch(`/api/penerimaan/${id}/details`);
        if (!res.ok) throw new Error("Gagal load data!");

        const data = await res.json();
        tbody.innerHTML = "";

        if (!data.length) {
            tbody.innerHTML = "<tr><td colspan='4'>Tidak ada detail penerimaan.</td></tr>";
            return;
        }

        data.forEach((row, i) => {
            const tr = document.createElement("tr");

            tr.innerHTML = `
                <td>
                    ${row.nama_barang}
                    <input type="hidden" name="detail[${i}][iddetail_penerimaan]"
                           value="${row.iddetail_penerimaan}">
                </td>

                <td>${row.jumlah_terima}</td>

                <td>
                    <input type="number"
                        class="jumlah_retur"
                        name="detail[${i}][jumlah]"
                        min="0"
                        max="${row.jumlah_terima}"
                        value="0">
                </td>

                <td>
                    <input type="text"
                        name="detail[${i}][alasan]"
                        placeholder="Alasan retur (opsional)">
                </td>
            `;

            tbody.appendChild(tr);
        });

        hitungTotal();

    } catch (err) {
        tbody.innerHTML = `<tr><td colspan="4">Error: ${err.message}</td></tr>`;
    }
});

document.addEventListener("input", (e) => {
    if (e.target.classList.contains("jumlah_retur")) {
        hitungTotal();
    }
});

function hitungTotal() {
    let total = 0;
    document.querySelectorAll(".jumlah_retur").forEach(input => {
        total += Number(input.value) || 0;
    });
    document.getElementById("totalRetur").value = total;
}
</script>

</body>
</html>
