<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Pengadaan dan Penjualan Barang</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>
    <div class="container">
        <aside>
            <h1>Sistem Manajemen Pengadaan dan Penjualan Barang GoMart</h1>
            <nav>
                <ul>
                    <li><a href="{{ route('home') }}" class="active"><i class="bi bi-house-door"></i>Home</a></li>
                    <li><a href="{{ route('barang.index') }}"><i class="bi bi-box"></i>Barang</a></li>
                    <li><a href="{{ route('vendor.index') }}"><i class="bi bi-truck"></i>Vendor</a></li>
                    <li><a href="{{ route('margin_penjualan.index') }}"><i class="bi bi-graph-up-arrow"></i>Margin Penjualan</a></li>
                    <li><a href="{{ route('user.index') }}"><i class="bi bi-person"></i>Data User</a></li>                    
                    <li><a href="{{ route('pengadaan.index') }}"><i class="bi bi-basket"></i>Pengadaan</a></li>
                    <li><a href="{{ route('penerimaan.index') }}"><i class="bi bi-box-seam"></i>Penerimaan</a></li>
                    <li><a href="{{ route('retur.index') }}"><i class="bi bi-arrow-return-left"></i>Retur</a></li>
                    <li><a href="{{ route('penjualan.index') }}"><i class="bi bi-cash-coin"></i>Penjualan</a></li>
                    <li><a href="{{ route('kartu_stok.index') }}"><i class="bi bi-clipboard-data"></i>Kartu Stok</a></li>
                </ul>
            </nav>
        </aside>

        <main>
            <header>
                <h2>Halo, Super Admin</h2>
                <p>Selamat Datang di Sistem Manajamen Pengadaan dan Penjualan Barang</p>
            </header>

            <section class="dashboard">
                <div class="card">
                    <i class="bi bi-box"></i>
                    <h3>Total Barang</h3>
                    <p>{{ $totalBarang }}</p>
                </div>
                <div class="card">
                    <i class="bi bi-truck"></i>
                    <h3>Total Vendor</h3>
                    <p>{{ $totalVendor }}</p>
                </div>
                <div class="card">
                    <i class="bi bi-cash-coin"></i>
                    <h3>Transaksi Hari Ini</h3>
                    <p>-</p>
                </div>
                <div class="card">
                    <i class="bi bi-graph-up-arrow"></i>
                    <h3>Margin Rata-rata</h3>
                    <p>-</p>
                </div>
            </section>

            <section class="chart">
                <h3>Statistik Penjualan Bulanan</h3>
                <canvas id="chartPenjualan"></canvas>
            </section>

            <section class="recent">
                <h3>Transaksi Terbaru</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Barang</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                        <tr>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <section class="notifikasi">
                <h3>Pengingat</h3>
                <ul>
                    <li>-</li>
                    <li>-</li>
                    <li>-</li>
                </ul>
            </section>

            <div class="profile-box">
                <img src="{{ asset('pictures/admin.jpg') }}" alt="Admin">
                <div>
                    <h4>Super Admin</h4>
                    <p>superadmin@gomart.com</p>
                </div>
            </div>

            <footer>
                <p>&copy; 2025 GoMart - Sistem Manajemen Pengadaan dan Penjualan Barang</p>
            </footer>
        </main>
    </div>
</body>
</html>