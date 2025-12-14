<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link rel="stylesheet" href="{{ asset('css/create.css') }}">
</head>
<body>
    <div class="container">
        <h2>Edit User</h2>

        <form action="{{ route('user.update', $user->iduser) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Username:</label>
            <input type="text" name="username" value="{{ $user->username }}" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <label>Role:</label>
            <select name="idrole" required>
                @foreach($role as $r)
                    <option value="{{ $r->idrole }}" 
                        {{ $user->idrole == $r->idrole ? 'selected' : '' }}>
                        {{ $r->nama_role }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Perbarui</button>
        </form>
    </div>
</body>
</html>
