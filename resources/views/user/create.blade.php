<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah User</title>
    <link rel="stylesheet" href="{{ asset('css/create.css') }}">
</head>
<body>
    <div class="container">
        <h2>Tambah User</h2>

        <form action="{{ route('user.store') }}" method="POST">
            @csrf
            <label>Username:</label>
            <input type="text" name="username" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <label>Role:</label>
            <select name="idrole" required>
                @foreach($role as $r)
                    <option value="{{ $r->idrole }}">{{ $r->nama_role }}</option>
                @endforeach
            </select>

            <button type="submit">Simpan</button>
        </form>
    </div>
</body>
</html>
