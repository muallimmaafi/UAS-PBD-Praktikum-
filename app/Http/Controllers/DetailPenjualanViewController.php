<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailPenjualanViewController extends Controller
{
    public function index($id)
    {
        $penjualan = DB::table('penjualan')->where('idpenjualan', $id)->first();

        $detail = DB::table('detail_penjualan as dp')
            ->join('barang as b', 'b.idbarang', '=', 'dp.idbarang')
            ->where('dp.idpenjualan', $id)
            ->select('dp.*', 'b.nama', 'b.harga')
            ->get();

        $barang = DB::table('barang')->where('status', 1)->get();

        return view('detail_penjualan.index', compact('penjualan', 'detail', 'barang'));
    }

    public function store(Request $request)
    {
        foreach ($request->barang as $item) {
            DB::table('detail_penjualan')->insert([
                'idpenjualan' => $request->idpenjualan,
                'idbarang' => $item['idbarang'],
                'jumlah' => $item['jumlah'],
                'subtotal' => $item['subtotal']
            ]);
        }

        return redirect()->route('detailpenjualan.index', $request->idpenjualan)
            ->with('success', 'Detail penjualan berhasil ditambahkan!');
    }
}
