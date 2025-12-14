<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User</title>
    <link rel="stylesheet" href="{{ asset('css/view.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>
    <div>
        <aside>
            <h1>Sistem Manajemen Pengadaan dan Penjualan Barang GoMart</h1>
            <nav>
                <ul>
                    <li><a href="{{ route('home') }}"><i class="bi bi-house-door"></i>Home</a></li>
                    <li><a href="{{ route('barang.index') }}"><i class="bi bi-box"></i>Barang</a></li>
                    <li><a href="{{ route('vendor.index') }}"><i class="bi bi-truck"></i>Vendor</a></li>
                    <li><a href="{{ route('margin_penjualan.index') }}"><i class="bi bi-graph-up-arrow"></i>Margin Penjualan</a></li>
                    <li><a href="{{ route('user.index') }}" class="active"><i class="bi bi-person"></i>Data User</a></li>                    
                    <li><a href="{{ route('pengadaan.index') }}"><i class="bi bi-basket"></i>Pengadaan</a></li>
                    <li><a href="{{ route('penerimaan.index') }}"><i class="bi bi-box-seam"></i>Penerimaan</a></li>
                    <li><a href="{{ route('penjualan.index') }}"><i class="bi bi-cash-coin"></i>Penjualan</a></li>
                    <li><a href="{{ route('retur.index') }}"><i class="bi bi-arrow-return-left"></i>Retur</a></li>
                    <li><a href="{{ route('kartu_stok.index') }}"><i class="bi bi-clipboard-data"></i>Kartu Stok</a></li>
                </ul>
            </nav>
        </aside>
        
        <main>
            <div class="container mt-4">
                <h2>Data User</h2>
                <div class="action-bar">
                    <a href="{{ route ('user.create') }}" class="btn-tambah">Tambah User</a>
                </div>
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>ID User</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($user as $u)
                        <tr>
                            <td>{{ $u->iduser }}</td>
                            <td>{{ $u->username }}</td>
                            <td>{{ $u->role }}</td>
                            <td>
                                <a href="{{ route('user.edit', $u->iduser) }}" class="btn-edit">Edit</a>
                                <form action="{{ route('user.destroy', $u->iduser) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-hapus" onclick="return confirm('Yakin mau hapus data ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <footer>
                <p>&copy; 2025 GoMart - Sistem Manajemen Pengadaan dan Penjualan Barang</p>
            </footer>
        </main>
    </div>
</body>