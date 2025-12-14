<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanViewController extends Controller
{
    public function index()
    {
        $penjualan = DB::select('SELECT * FROM PENJUALAN_VU');
        return view('penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        $barang = DB::table('barang as b')
            ->join(DB::raw('(SELECT idbarang, SUM(masuk - keluar) as stok_terakhir 
                            FROM kartu_stok 
                            GROUP BY idbarang) ks'), 'b.idbarang', '=', 'ks.idbarang')
            ->where('b.status', 1)
            ->where('ks.stok_terakhir', '>', 0)
            ->select('b.idbarang', 'b.nama', 'b.harga')
            ->get();
            
        $user = DB::table('user')->get();
        $margin = DB::table('margin_penjualan')->get();
        return view('penjualan.create', compact('barang', 'user', 'margin'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'iduser' => 'required|integer|exists:user,iduser',
            'idmargin_penjualan' => 'required|integer|exists:margin_penjualan,idmargin_penjualan',
            'detail' => 'required|array|min:1',
        ]);

        // Hitung subtotal
        $subtotal = 0;
        foreach ($request->detail as $d) {
            $subtotal += $d['jumlah'] * $d['harga_satuan'];
        }

        // Hitung PPN 11% dari subtotal
        $ppn = round($subtotal * 0.11);

        // Total sebelum margin
        $totalSebelumMargin = $subtotal + $ppn;

        // Ambil margin persen
        $marginPersen = DB::table('margin_penjualan')->where('idmargin_penjualan', $request->idmargin_penjualan)->value('persen');

        // Hitung margin dari subtotal + PPN
        $margin = round($totalSebelumMargin * $marginPersen / 100);

        // Total akhir
        $total = $totalSebelumMargin + $margin;

        // Simpan penjualan
        $idpenjualan = DB::table('penjualan')->insertGetId([
            'created_at' => now(),
            'subtotal_nilai' => $subtotal,
            'ppn' => $ppn,
            'total_nilai' => $total,
            'iduser' => $request->iduser,
            'idmargin_penjualan' => $request->idmargin_penjualan,
        ]);

        foreach ($request->detail as $d) {
            DB::table('detail_penjualan')->insert([
                'idpenjualan' => $idpenjualan,
                'idbarang' => $d['idbarang'],
                'jumlah' => $d['jumlah'],
                'harga_satuan' => $d['harga_satuan'],
                'subtotal' => $d['jumlah'] * $d['harga_satuan'],
            ]);
        }

        return redirect()->route('penjualan.index')->with('success', 'Penjualan tersimpan.');
    }

    public function edit($id)
    {
        $penjualan = DB::table('penjualan')->where('idpenjualan', $id)->first();
        if(!$penjualan) abort(404);

        $detail = DB::table('detail_penjualan as dp')
            ->join('barang as b', 'dp.idbarang', '=', 'b.idbarang')
            ->select('dp.*', 'b.nama as nama_barang')
            ->where('dp.idpenjualan', $id)
            ->get();

        $barang = DB::table('barang')->where('status', 1)->get();
        $user = DB::table('user')->get();
        $margin = DB::table('margin_penjualan')->get();

        return view('penjualan.edit', compact('penjualan','detail','barang','user','margin'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'iduser' => 'required|integer|exists:user,iduser',
            'idmargin_penjualan' => 'required|integer|exists:margin_penjualan,idmargin_penjualan',
            'detail' => 'required|array|min:1',
        ]);

        // Hitung subtotal
        $subtotal = 0;
        foreach ($request->detail as $d) {
            $subtotal += $d['jumlah'] * $d['harga_satuan'];
        }

        // Hitung PPN 11% dari subtotal
        $ppn = round($subtotal * 0.11);

        // Total sebelum margin
        $totalSebelumMargin = $subtotal + $ppn;

        // Ambil margin persen
        $marginPersen = DB::table('margin_penjualan')->where('idmargin_penjualan', $request->idmargin_penjualan)->value('persen');

        // Hitung margin dari subtotal + PPN
        $margin = round($totalSebelumMargin * $marginPersen / 100);

        // Total akhir
        $total = $totalSebelumMargin + $margin;

        // Update penjualan
        DB::table('penjualan')->where('idpenjualan', $id)->update([
            'iduser' => $request->iduser,
            'idmargin_penjualan' => $request->idmargin_penjualan,
            'subtotal_nilai' => $subtotal,
            'ppn' => $ppn,
            'total_nilai' => $total,
            'created_at' => $request->created_at ?? now(),
        ]);

        $existingIds = DB::table('detail_penjualan')->where('idpenjualan', $id)->pluck('iddetail_penjualan')->toArray();
        $keepIds = [];

        foreach($request->detail as $item){
            if(!empty($item['iddetail_penjualan'])){
                $idd = $item['iddetail_penjualan'];
                $keepIds[] = $idd;
                DB::table('detail_penjualan')->where('iddetail_penjualan', $idd)->update([
                    'idbarang' => $item['idbarang'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['jumlah'] * $item['harga_satuan']
                ]);
            } else {
                DB::table('detail_penjualan')->insert([
                    'idpenjualan' => $id,
                    'idbarang' => $item['idbarang'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['jumlah'] * $item['harga_satuan']
                ]);
            }
        }

        $toDelete = array_diff($existingIds, $keepIds);
        if(!empty($toDelete)){
            DB::table('detail_penjualan')->whereIn('iddetail_penjualan', $toDelete)->delete();
        }

        return redirect()->route('penjualan.index')->with('success','Penjualan berhasil diupdate.');
    }
}
