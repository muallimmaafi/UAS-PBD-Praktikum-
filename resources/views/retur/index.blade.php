<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Retur</title>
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
                    <li><a href="{{ route('user.index') }}"><i class="bi bi-person"></i>Data User</a></li>                    
                    <li><a href="{{ route('pengadaan.index') }}"><i class="bi bi-basket"></i>Pengadaan</a></li>
                    <li><a href="{{ route('penerimaan.index') }}"><i class="bi bi-box-seam"></i>Penerimaan</a></li>
                    <li><a href="{{ route('penjualan.index') }}"><i class="bi bi-cash-coin"></i>Penjualan</a></li>
                    <li><a href="{{ route('retur.index') }}" class="active"><i class="bi bi-arrow-return-left"></i>Retur</a></li>
                    <li><a href="{{ route('kartu_stok.index') }}"><i class="bi bi-clipboard-data"></i>Kartu Stok</a></li>
                </ul>
            </nav>
        </aside>

        <main>
            <div class="container">
                <h2>Data Retur Barang</h2>
                <div class="action-bar">
                    <a href="{{ route('retur.create') }}" class="btn-tambah">Tambah Retur</a>
                </div>

                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>ID Retur</th>
                            <th>Tanggal</th>
                            <th>ID Penerimaan</th>
                            <th>User Input</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($retur as $r)
                        <tr>
                            <td>{{ $r->idretur }}</td>
                            <td>{{ $r->created_at }}</td>
                            <td>{{ $r->idpenerimaan }}</td>
                            <td>{{ $r->username }}</td>
                            <td>
                                <a href="{{ route('detail_retur.index', $r->idretur) }}" class="btn-edit">Detail</a>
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