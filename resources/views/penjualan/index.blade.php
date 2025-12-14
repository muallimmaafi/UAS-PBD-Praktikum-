<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penjualan</title>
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
                <li><a href="{{ route('penjualan.index') }}" class="active"><i class="bi bi-cash-coin"></i>Penjualan</a></li>
                <li><a href="{{ route('retur.index') }}"><i class="bi bi-arrow-return-left"></i>Retur</a></li>
                <li><a href="{{ route('kartu_stok.index') }}"><i class="bi bi-clipboard-data"></i>Kartu Stok</a></li>
            </ul>
        </nav>
    </aside>

    <main>
        <div class="container">
            <h2>Data Penjualan Barang</h2>

            <div class="action-bar">
                <div>
                    <a href="{{ route('penjualan.create') }}" class="btn-tambah">Tambah Penjualan</a>
                </div>
            </div>

            @php $totalPenjualan = 0; @endphp

            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>ID Penjualan</th>
                        <th>Tanggal</th>
                        <th>Subtotal</th>
                        <th>PPN</th>
                        <th>Total Nilai</th>
                        <th>Username</th>
                        <th>Margin(%)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($penjualan as $p)
                        @php
                            $totalPenjualan += $p->total_nilai;
                        @endphp

                        <tr>
                            <td>{{ $p->idpenjualan }}</td>
                            <td>{{ $p->created_at }}</td>
                            <td>Rp {{ number_format($p->subtotal_nilai, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($p->ppn, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($p->total_nilai, 0, ',', '.') }}</td>
                            <td>{{ $p->username }}</td>
                            <td>{{ $p->margin_persen }}%</td>

                            <td>
                                <a href="{{ route('detailpenjualan.index', $p->idpenjualan) }}" class="btn-edit">Detail</a>
                                <a href="{{ route('penjualan.edit', $p->idpenjualan) }}" class="btn-edit">Edit</a>

                                <form action="{{ route('penjualan.destroy', $p->idpenjualan) }}"
                                    method="POST"
                                    style="display:inline;"
                                    onsubmit="return confirm('Yakin hapus penjualan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-hapus">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div style="text-align:right; margin-top:10px;">
                <strong>Total Penjualan: Rp{{ number_format($totalPenjualan, 0, ',', '.') }}</strong>
            </div>
        </div>

        <footer>
            <p>&copy; 2025 GoMart - Sistem Manajemen Pengadaan dan Penjualan Barang</p>
        </footer>
    </main>
</div>
</body>
</html>
