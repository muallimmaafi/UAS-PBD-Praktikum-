<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <link rel="stylesheet" href="{{ asset('css/create.css') }}">
</head>
<body>
    <div class="container">
        <h2>Edit Barang</h2>

        <form action="{{ route('barang.update', $barang->idbarang) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Nama Barang:</label>
            <input type="text" name="nama_barang" value="{{ $barang->nama }}">

            <label>Nama Satuan:</label>
            <select name="idsatuan">
                @foreach($satuan as $s)
                    <option value="{{ $s->idsatuan }}" {{ $s->idsatuan == $barang->idsatuan ? 'selected' : '' }}>
                        {{ $s->nama_satuan }}
                    </option>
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
            <input type="number" name="harga" value="{{ $barang->harga }}">

            <label>Status:</label>
            <select name="status">
                <option value="1" {{ $barang->status == 1 ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ $barang->status == 0 ? 'selected' : '' }}>Tidak Aktif</option>
            </select>

            <button type="submit">Perbarui</button>
        </form>
    </div>
</body>
</html>
