<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailPengadaanViewController extends Controller
{
    public function byPengadaan($idpengadaan)
    {
        $pengadaan = DB::table('pengadaan as p')
            ->join('vendor as v', 'v.idvendor', '=', 'p.vendor_idvendor')
            ->join('user as u', 'u.iduser', '=', 'p.user_iduser')
            ->select(
                'p.*',
                'v.nama_vendor',
                'u.username as nama_user'
            )
            ->where('p.idpengadaan', $idpengadaan)
            ->first();

        $detail = DB::table('detail_pengadaan as d')
            ->join('barang as b', 'b.idbarang', '=', 'd.idbarang')
            ->select(
                'b.nama as nama_barang',
                'd.jumlah as qty',
                'd.harga_satuan as harga',
                'd.sub_total as subtotal'
            )
            ->where('d.idpengadaan', $idpengadaan)
            ->get();

        return view('detail_pengadaan.index', compact('pengadaan', 'detail'));
    }

    public function store(Request $request)
    {
        foreach ($request->detail as $item) {

            DB::table('detail_pengadaan')->insert([
                'idpengadaan' => $request->idpengadaan,
                'idbarang'    => $item['idbarang'],
                'jumlah'      => $item['jumlah'],
                'harga_satuan'=> $item['harga_satuan'],
                'sub_total'   => $item['sub_total']
            ]);
        }

        return redirect()->back()->with('success', 'Barang baru berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $subtotal = $request->jumlah * $request->harga_satuan;

        DB::table('detail_pengadaan')
            ->where('iddetail_pengadaan', $id)
            ->update([
                'idbarang' => $request->idbarang,
                'jumlah' => $request->jumlah,
                'harga_satuan' => $request->harga_satuan,
                'sub_total' => $subtotal
            ]);

        return back()->with('success', 'Detail berhasil diperbarui');
    }

    public function destroy($id)
    {
        DB::table('detail_pengadaan')
            ->where('iddetail_pengadaan', $id)
            ->delete();

        return back()->with('success', 'Barang berhasil dihapus');
    }
}
