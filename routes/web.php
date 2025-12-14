<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

use App\Http\Controllers\UserViewController;
use App\Http\Controllers\ReturViewController;
use App\Http\Controllers\Site\SiteController;
use App\Http\Controllers\BarangViewController;
use App\Http\Controllers\VendorViewController;
use App\Http\Controllers\KartuStokViewController;
use App\Http\Controllers\PengadaanViewController;
use App\Http\Controllers\PenjualanViewController;
use App\Http\Controllers\PenerimaanViewController;
use App\Http\Controllers\DetailPengadaanViewController;
use App\Http\Controllers\MarginPenjualanViewController;
use App\Http\Controllers\DetailPenerimaanViewController;
use App\Http\Controllers\DetailReturViewController;

Route::get('/', [HomeController::class, 'home'])->name('home');

Route::get('/site', [SiteController::class, 'index'])->name('site.home');
Route::get('/cek-koneksi', [SiteController::class, 'cekKoneksi'])->name('site.cek-koneksi');

Route::get('/barang', [BarangViewController::class, 'index'])->name('barang.index');
Route::get('/barang/create', [BarangViewController::class, 'create'])->name('barang.create');
Route::post('/barang/store', [BarangViewController::class, 'store'])->name('barang.store');
Route::get('/barang/{id}/edit', [BarangViewController::class, 'edit'])->name('barang.edit');
Route::put('/barang/{id}', [BarangViewController::class, 'update'])->name('barang.update');
Route::delete('/barang/{id}', [BarangViewController::class, 'destroy'])->name('barang.destroy');

Route::get('/vendor', [VendorViewController::class, 'index'])->name('vendor.index');
Route::get('/vendor/create', [VendorViewController::class, 'create'])->name('vendor.create');
Route::post('/vendor/store', [VendorViewController::class, 'store'])->name('vendor.store');
Route::get('/vendor/{id}/edit', [VendorViewController::class, 'edit'])->name('vendor.edit');
Route::put('/vendor/{id}', [VendorViewController::class, 'update'])->name('vendor.update');
Route::delete('/vendor/{id}', [VendorViewController::class, 'destroy'])->name('vendor.destroy');


Route::get('/pengadaan', [PengadaanViewController::class, 'index'])->name('pengadaan.index');
Route::get('/pengadaan/create', [PengadaanViewController::class, 'create'])->name('pengadaan.create');
Route::post('/pengadaan/store', [PengadaanViewController::class, 'store'])->name('pengadaan.store');
Route::get('/pengadaan/{idpengadaan}/edit', [PengadaanViewController::class, 'edit'])->name('pengadaan.edit');
Route::put('/pengadaan/{idpengadaan}', [PengadaanViewController::class, 'update'])->name('pengadaan.update');
Route::delete('/pengadaan/{idpengadaan}', [PengadaanViewController::class, 'destroy'])->name('pengadaan.destroy');

Route::get('/detail_pengadaan/pengadaan/{idpengadaan}', 
    [DetailPengadaanViewController::class, 'byPengadaan']
)->name('detail_pengadaan.byPengadaan');

Route::post('/detail-pengadaan', [DetailPengadaanViewController::class, 'store'])
    ->name('detail_pengadaan.store');

Route::put('/detail-pengadaan/{id}', [DetailPengadaanViewController::class, 'update'])
    ->name('detail_pengadaan.update');

Route::get('/detail-pengadaan/delete/{id}', [DetailPengadaanViewController::class, 'destroy'])
    ->name('detail_pengadaan.destroy');

Route::get('/api/pengadaan/{id}/details', [PenerimaanViewController::class, 'getPengadaanDetails']);


Route::get('/penerimaan', [PenerimaanViewController::class, 'index'])->name('penerimaan.index');
Route::get('/penerimaan/create', [PenerimaanViewController::class, 'create'])->name('penerimaan.create');
Route::post('/penerimaan/store', [PenerimaanViewController::class, 'store'])->name('penerimaan.store');

Route::get('/penerimaan/{id}/edit', [PenerimaanViewController::class, 'edit'])->name('penerimaan.edit');
Route::put('/penerimaan/{id}', [PenerimaanViewController::class, 'update'])->name('penerimaan.update');
Route::delete('/penerimaan/{id}', [PenerimaanViewController::class, 'destroy'])->name('penerimaan.destroy');

Route::get('/detail_penerimaan/penerimaan/{idpenerimaan}', 
    [DetailPenerimaanViewController::class, 'byPenerimaan']
)->name('detail_penerimaan.byPenerimaan');

Route::post('/detail-penerimaan', [DetailPenerimaanViewController::class, 'store'])
    ->name('detail_penerimaan.store');
Route::put('/detail-penerimaan/{id}', [DetailPenerimaanViewController::class, 'update'])
    ->name('detail_penerimaan.update');
Route::get('/detail-penerimaan/delete/{id}', [DetailPenerimaanViewController::class, 'destroy'])
    ->name('detail_penerimaan.destroy');

Route::get('/penjualan', [PenjualanViewController::class, 'index'])->name('penjualan.index');
Route::get('/penjualan/create', [PenjualanViewController::class, 'create'])->name('penjualan.create');
Route::post('/penjualan/store', [PenjualanViewController::class, 'store'])->name('penjualan.store');
Route::get('/penjualan/{id}/edit', [PenjualanViewController::class, 'edit'])->name('penjualan.edit');
Route::put('/penjualan/{id}', [PenjualanViewController::class, 'update'])->name('penjualan.update');
Route::delete('/penjualan/{id}', [PenjualanViewController::class, 'destroy'])->name('penjualan.destroy');

use App\Http\Controllers\DetailPenjualanViewController;

Route::get('/api/penjualan/{id}/details', [DetailPenjualanViewController::class, 'getDetail'])
    ->name('penjualan.details');

Route::resource('penjualan', PenjualanViewController::class);

Route::get('/penjualan/{id}/detail', [DetailPenjualanViewController::class, 'index'])->name('detailpenjualan.index');
Route::post('/penjualan/detail/store', [DetailPenjualanViewController::class, 'store'])->name('detailpenjualan.store');


Route::get('/retur', [ReturViewController::class, 'index'])->name('retur.index');

Route::get('/retur/create', [ReturViewController::class, 'create'])->name('retur.create');
Route::post('/retur', [ReturViewController::class, 'store'])->name('retur.store');
Route::get('/api/penerimaan/{id}/details', [ReturViewController::class, 'getPenerimaanDetails']);

Route::get('/detail_retur/{idretur}', [DetailReturViewController::class, 'index'])
    ->name('detail_retur.index');

Route::get('/retur/{id}/detail', [DetailReturViewController::class, 'show'])
    ->name('retur.detail');

    
Route::get('/kartu-stok', [KartuStokViewController::class, 'index'])->name('kartu_stok.index');


Route::get('/margin_penjualan', [MarginPenjualanViewController::class, 'index'])->name('margin_penjualan.index');
Route::get('/margin_penjualan/create', [MarginPenjualanViewController::class, 'create'])->name('margin_penjualan.create');
Route::post('/margin_penjualan/store', [MarginPenjualanViewController::class, 'store'])->name('margin_penjualan.store');
Route::get('/margin_penjualan/{id}/edit', [MarginPenjualanViewController::class, 'edit'])->name('margin_penjualan.edit');
Route::put('/margin_penjualan/{id}', [MarginPenjualanViewController::class, 'update'])->name('margin_penjualan.update');
Route::delete('/margin_penjualan/{id}', [MarginPenjualanViewController::class, 'destroy'])->name('margin_penjualan.destroy');

Route::get('/user', [UserViewController::class, 'index'])->name('user.index');
Route::get('/user/create', [UserViewController::class, 'create'])->name('user.create');
Route::post('/user/store', [UserViewController::class, 'store'])->name('user.store');
Route::get('/user/{id}/edit', [UserViewController::class, 'edit'])->name('user.edit');
Route::put('/user/{id}', [UserViewController::class, 'update'])->name('user.update');
Route::delete('/user/{id}', [UserViewController::class, 'destroy'])->name('user.destroy');

