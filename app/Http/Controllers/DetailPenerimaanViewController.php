<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailPenerimaanViewController extends Controller
{
    public function byPenerimaan($idpenerimaan)
    {
        $penerimaan = DB::table('penerimaan as p')
            ->join('user as u', 'u.iduser', '=', 'p.iduser')
            ->join('pengadaan as pg', 'pg.idpengadaan', '=', 'p.idpengadaan')
            ->select(
                'p.*',
                'u.username as nama_user',
                'pg.idpengadaan',
                'pg.created_at as tgl_pengadaan'
            )
            ->where('p.idpenerimaan', $idpenerimaan)
            ->first();

        $detail = DB::table('detail_penerimaan as dp')
            ->join('barang as b', 'b.idbarang', '=', 'dp.idbarang')
            ->select(
                'b.nama as nama_barang',
                'dp.jumlah_terima',
                'dp.harga_satuan_terima',
                'dp.sub_total_terima'
            )
            ->where('dp.idpenerimaan', $idpenerimaan)
            ->get();

        return view('detail_penerimaan.index', compact('penerimaan', 'detail'));
    }

    public function store(Request $request)
    {
        $subtotal = $request->jumlah_terima * $request->harga_satuan_terima;

        DB::table('detail_penerimaan')->insert([
            'idpenerimaan' => $request->idpenerimaan,
            'idbarang' => $request->idbarang,
            'jumlah_terima' => $request->jumlah_terima,
            'harga_satuan_terima' => $request->harga_satuan_terima,
            'sub_total_terima' => $subtotal
        ]);

        return back()->with('success', 'Barang berhasil ditambah');
    }

    public function update(Request $request, $id)
    {
        $subtotal = $request->jumlah_terima * $request->harga_satuan_terima;

        DB::table('detail_penerimaan')
            ->where('iddetail_penerimaan', $id)
            ->update([
                'idbarang' => $request->idbarang,
                'jumlah_terima' => $request->jumlah_terima,
                'harga_satuan_terima' => $request->harga_satuan_terima,
                'sub_total_terima' => $subtotal
            ]);

        return back()->with('success', 'Detail berhasil diperbarui');
    }

    public function destroy($id)
    {
        DB::table('detail_penerimaan')
            ->where('iddetail_penerimaan', $id)
            ->delete();

        return back()->with('success', 'Barang berhasil dihapus');
    }
}
