<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengadaan</title>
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
                    <li><a href="{{ route('pengadaan.index') }}" class="active"><i class="bi bi-basket"></i>Pengadaan</a></li>
                    <li><a href="{{ route('penerimaan.index') }}"><i class="bi bi-box-seam"></i>Penerimaan</a></li>
                    <li><a href="{{ route('penjualan.index') }}"><i class="bi bi-cash-coin"></i>Penjualan</a></li>
                    <li><a href="{{ route('retur.index') }}"><i class="bi bi-arrow-return-left"></i>Retur</a></li>
                    <li><a href="{{ route('kartu_stok.index') }}"><i class="bi bi-clipboard-data"></i>Kartu Stok</a></li>
                </ul>
            </nav>
        </aside>

        <main>
            <div class="container">
                <h2>Data Pengadaan Barang</h2>
                <div class="action-bar">
                    <div>
                        <a href="{{ route ('pengadaan.create') }}" class="btn-tambah">Tambah Pengadaan</a>
                    </div>

                    <div class="filter-container">
                        <form method="GET" action="{{ route('pengadaan.index') }}">
                            <label for="status">Filter Status:</label>
                            <select name="status" id="status" onchange="this.form.submit()">
                                <option value="2" {{ $status == 2 ? 'selected' : '' }}>Semua</option>
                                <option value="1" {{ $status == 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ $status == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                        </form>
                    </div>
                </div>

                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>User</th>
                            <th>Vendor</th>
                            <th>Subtotal</th>
                            <th>PPN (11%)</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($pengadaan as $p)
                        <tr>
                            <td>{{ $p->idpengadaan }}</td>
                            <td>{{ $p->created_at }}</td>
                            <td>{{ $p->iduser }}</td>
                            <td>{{ $p->nama_vendor }}</td>

                            <td>Rp{{ number_format($p->subtotal_nilai, 0, ',', '.') }}</td>
                            <td>Rp{{ number_format($p->ppn, 0, ',', '.') }}</td>
                            <td>Rp{{ number_format($p->total_nilai, 0, ',', '.') }}</td>

                            <td>
                                @if ($p->status == 1)
                                    <span style="color:green;">Aktif</span>
                                @else
                                    <span style="color:red;">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('detail_pengadaan.byPengadaan', $p->idpengadaan) }}" class="btn-edit">Detail</a>
                                <a href="{{ route('pengadaan.edit', $p->idpengadaan) }}" class="btn-edit">Edit</a>
                                <form action="{{ route('pengadaan.destroy', $p->idpengadaan) }}" method="POST" style="display: inline;">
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

                <div style="text-align:right; margin-top:10px;">
                    <strong>Total Pengadaan: Rp{{ number_format(collect($pengadaan)->sum('total_nilai'), 0, ',', '.') }}</strong>
                </div>
            </div>
            <footer>
                <p>&copy; 2025 GoMart - Sistem Manajemen Pengadaan dan Penjualan Barang</p>
            </footer>
        </main>
    </div>
</body>
</html>
