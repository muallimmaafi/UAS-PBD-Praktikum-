<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Margin Penjualan</title>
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
                    <li><a href="{{ route('margin_penjualan.index') }}" class="active"><i class="bi bi-graph-up-arrow"></i>Margin Penjualan</a></li>
                    <li><a href="{{ route('user.index') }}"><i class="bi bi-person"></i>Data User</a></li>                    
                    <li><a href="{{ route('pengadaan.index') }}"><i class="bi bi-basket"></i>Pengadaan</a></li>
                    <li><a href="{{ route('penerimaan.index') }}"><i class="bi bi-box-seam"></i>Penerimaan</a></li>
                    <li><a href="{{ route('penjualan.index') }}"><i class="bi bi-cash-coin"></i>Penjualan</a></li>
                    <li><a href="{{ route('retur.index') }}"><i class="bi bi-arrow-return-left"></i>Retur</a></li>
                    <li><a href="{{ route('kartu_stok.index') }}"><i class="bi bi-clipboard-data"></i>Kartu Stok</a></li>
                </ul>
            </nav>
        </aside>

        <main>
            <div class="container">
                <h2>Margin Penjualan</h2>
                <div class="action-bar">
                    <a href="{{ route ('margin_penjualan.create') }}" class="btn-tambah">Tambah Margin Penjualan</a>

                    <div class="filter-container">
                        <form method="GET" action="{{ route('margin_penjualan.index') }}">
                            <label for="status">Filter Status:</label>
                            <select name="status" id="status" onchange="this.form.submit()">
                                <option value="1" {{ $status == 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ $status == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                                <option value="2" {{ $status == 2 ? 'selected' : '' }}>Semua</option>
                            </select>
                        </form>
                    </div>
                </div>
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>ID Margin Penjualan</th>
                            <th>Persen</th>
                            <th>Created at</th>
                            <th>Updated at</th>
                            <th>Nama User</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($margin_penjualan as $m)
                        <tr>
                            <td>{{ $m->idmargin_penjualan }}</td>
                            <td>{{ $m->persen }}</td>
                            <td>{{ $m->created_at }}</td>
                            <td>{{ $m->updated_at }}</td>
                            <td>{{ $m->nama_user }}</td>
                            <td>{{ $m->status == 1 ? 'Aktif' : 'Nonaktif' }}</td>
                            <td>
                                <a href="{{ route('margin_penjualan.edit', $m->idmargin_penjualan) }}" class="btn-edit">Edit</a>
                                <form action="{{ route('margin_penjualan.destroy', $m->idmargin_penjualan) }}" method="POST" style="display: inline;">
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