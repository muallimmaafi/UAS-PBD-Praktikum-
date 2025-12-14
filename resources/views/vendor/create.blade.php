<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Vendor</title>
    <link rel="stylesheet" href="{{ asset('css/create.css') }}">
</head>
<body>
    <div class="container">
        <h2>Tambah Vendor</h2>
        <form action="{{ route('vendor.store') }}" method="POST">
            @csrf
            <label>Nama Vendor:</label>
            <input type="text" name="nama_vendor">

            <label>Status:</label>
            <select name="status" required>
                <option value="1">Aktif</option>
                <option value="0">Tidak Aktif</option>
            </select>

            <button type="submit">Simpan</button>
        </form>
    </div>
</body>
</html>
