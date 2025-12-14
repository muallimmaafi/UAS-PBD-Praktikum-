<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Vendor</title>
    <link rel="stylesheet" href="{{ asset('css/create.css') }}">
</head>
<body>
    <div class="container">
        <h2>Edit Vendor</h2>

        <form action="{{ route('vendor.update', $vendor->idvendor) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Nama Vendor:</label>
            <input type="text" name="nama_vendor" value="{{ $vendor->nama_vendor }}" required>

            <label>Status:</label>
            <select name="status" required>
                <option value="1" {{ $vendor->status == 1 ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ $vendor->status == 0 ? 'selected' : '' }}>Tidak Aktif</option>
            </select>

            <button type="submit">Perbarui</button>
        </form>
    </div>
</body>
</html>
