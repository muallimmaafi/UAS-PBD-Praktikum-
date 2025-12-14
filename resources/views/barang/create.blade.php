<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="{{ asset('css/create.css') }}">
</head>
<body>
    <div class="container">
        <h2>Tambah Barang</h2>
        <form action="{{ route('barang.store') }}" method="POST">
            @csrf
            <label>Nama Barang:</label>
            <input type="text" name="nama_barang">

            <label>Nama Satuan:</label>
            <select name="idsatuan" required>
                @foreach($satuan as $s)
                    <option value="{{ $s->idsatuan }}">{{ $s->nama_satuan }}</option>
                @endforeach
            </select>

            <label>Jenis Barang:</label>
            <select name="jenis" required>
                <option value="F">Food / Makanan ringan</option>
                <option value="D">Drink / Minuman</option>
                <option value="H">Household / Kebutuhan rumah</option>
                <option value="B">Body Care / Perawatan tubuh</option>
                <option value="C">Cleaning / Kebersihan</option>
                <option value="M">Medicine / Obat & vitamin</option>
                <option value="G">Grocery / Sembako</option>
                <option value="S">Stationery / Alat tulis</option>
                <option value="T">Tobacco / Rokok</option>
                <option value="K">Kitchen / Peralatan dapur</option>
                <option value="P">Baby Product / Popok & susu bayi</option>
                <option value="L">Laundry / Deterjen & softener</option>
                <option value="R">Ready-to-eat / Roti & makanan siap saji</option>
                <option value="O">Others / Lain-lain</option>
            </select>

            <label>Harga:</label>
            <input type="number" name="harga">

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
