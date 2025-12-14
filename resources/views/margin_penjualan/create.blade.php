<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Margin Penjualan</title>
    <link rel="stylesheet" href="{{ asset('css/create.css') }}">
</head>
<body>
    <div class="container">
        <h2>Tambah Margin Penjualan</h2>
        <form action="{{ route('margin_penjualan.store') }}" method="POST">
            @csrf

            <label>Persen Margin:</label>
            <input type="number" step="0.01" name="persen" required>

            <label>Status:</label>
            <select name="status" required>
                <option value="1">Aktif</option>
                <option value="0">Tidak Aktif</option>
            </select>

            <label>ID User:</label>
            <input type="number" name="iduser" required>

            <button type="submit">Simpan</button>
        </form>
    </div>
</body>
</html>
