<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penerimaan</title>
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
                <li><a href="{{ route('penerimaan.index') }}" class="active"><i class="bi bi-box-seam"></i>Penerimaan</a></li>
                <li><a href="{{ route('penjualan.index') }}"><i class="bi bi-cash-coin"></i>Penjualan</a></li>
                <li><a href="{{ route('retur.index') }}"><i class="bi bi-arrow-return-left"></i>Retur</a></li>
                <li><a href="{{ route('kartu_stok.index') }}"><i class="bi bi-clipboard-data"></i>Kartu Stok</a></li>
            </ul>
        </nav>
    </aside>

    <main>
        <div class="container">
            <h2>Data Penerimaan Barang</h2>

            <div class="action-bar">
                <div>
                    <a href="{{ route('penerimaan.create') }}" class="btn-tambah">Tambah Penerimaan</a>
                </div>

                <div class="filter-container">
                    <form method="GET" action="{{ route('penerimaan.index') }}">
                        <label for="status">Filter Status:</label>
                        <select name="status" id="status" onchange="this.form.submit()">
                            <option value="2" {{ $status == 2 ? 'selected' : '' }}>Semua</option>
                            <option value="1" {{ $status == 1 ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ $status == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </form>
                </div>
            </div>

            @php $totalPenerimaan = 0; @endphp

            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>ID Penerimaan</th>
                        <th>Tanggal</th>
                        <th>ID Pengadaan</th>
                        <th>User Input</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($penerimaan as $p)
                        @php
                            $detail = DB::table('detail_penerimaan')
                                ->where('idpenerimaan', $p->idpenerimaan)
                                ->get();
                            $total = $detail->sum('sub_total_terima');
                            $totalPenerimaan += $total;
                        @endphp

                        <tr>
                            <td>{{ $p->idpenerimaan }}</td>
                            <td>{{ $p->created_at }}</td>
                            <td>{{ $p->idpengadaan }}</td>
                            <td>{{ $p->username ?? '-' }}</td>

                            <td>
                                @if($p->status == 1)
                                    <span style="color:green;font-weight:bold;">Aktif</span>
                                @else
                                    <span style="color:red;font-weight:bold;">Tidak Aktif</span>
                                @endif
                            </td>

                            <td>Rp {{ number_format($p->total_nilai,0,',','.') }}</td>

                            <td>
                                <a href="{{ route('detail_penerimaan.byPenerimaan', $p->idpenerimaan) }}" class="btn-edit">Detail</a>
                                <a href="{{ route('penerimaan.edit', $p->idpenerimaan) }}" class="btn-edit">Edit</a>

                                <form action="{{ route('penerimaan.destroy', $p->idpenerimaan) }}"
                                    method="POST"
                                    style="display:inline;"
                                    onsubmit="return confirm('Yakin hapus penerimaan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-hapus">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div style="text-align:right; margin-top:10px;">
                <strong>Total Penerimaan: Rp{{ number_format($totalPenerimaan, 0, ',', '.') }}</strong>
            </div>
        </div>
                
        <footer>
            <p>&copy; 2025 GoMart - Sistem Manajemen Pengadaan dan Penjualan Barang</p>
        </footer>
    </main>
</div>
</body>
</html>
