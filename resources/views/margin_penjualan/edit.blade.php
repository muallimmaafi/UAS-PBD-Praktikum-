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
        <form action="{{ route('margin_penjualan.update', $margin->idmargin_penjualan) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Persen Margin:</label>
            <input type="number" step="0.01" name="persen" value="{{ $margin->persen }}" required>

            <label>Status:</label>
            <select name="status" required>
                <option value="1" {{ $margin->status == 1 ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ $margin->status == 0 ? 'selected' : '' }}>Tidak Aktif</option>
            </select>

            <label>ID User:</label>
            <input type="number" name="iduser" value="{{ $margin->iduser }}" required>

            <button type="submit">Perbarui</button>
        </form>
    </div>
</body>
</html>