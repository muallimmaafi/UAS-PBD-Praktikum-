<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Retur;
use App\Models\DetailRetur;

class DetailReturViewController extends Controller
{
    public function index($idretur)
    {
        $retur = DB::table('returr')
            ->join('penerimaan', 'returr.idpenerimaan', '=', 'penerimaan.idpenerimaan')
            ->select(
                'returr.idretur',
                'returr.idpenerimaan',
                'returr.created_at',
                'penerimaan.created_at as tgl_penerimaan'
            )
            ->where('returr.idretur', $idretur)
            ->first();

        if (!$retur) {
            return redirect()->route('retur.index')->with('error', 'Data retur tidak ditemukan.');
        }

        $detail = DB::table('detail_retur as dr')
            ->join('detail_penerimaan as dp', 'dr.iddetail_penerimaan', '=', 'dp.iddetail_penerimaan')
            ->join('barang as b', 'dp.idbarang', '=', 'b.idbarang')
            ->select(
                'b.nama as nama_barang',
                'dp.jumlah_terima',
                'dr.jumlah as jumlah_retur',
                'dr.alasan'
            )
            ->where('dr.idretur', $idretur)
            ->get();

        return view('detail_retur.index', compact('retur', 'detail'));
    }

    public function show($id)
    {
        // Ambil header retur (gabung ke penerimaan supaya ada tanggal referensi)
        $retur = DB::table('returr')
            ->join('penerimaan', 'returr.idpenerimaan', '=', 'penerimaan.idpenerimaan')
            ->select(
                'returr.idretur',
                'returr.idpenerimaan',
                'returr.created_at as created_at',
                'penerimaan.created_at as tgl_penerimaan'
            )
            ->where('returr.idretur', $id)
            ->first();

        if (!$retur) {
            return redirect()->route('retur.index')->with('error', 'Data retur tidak ditemukan.');
        }

        // Ambil detail retur (gabung ke detail_penerimaan dan barang untuk nama barang & qty terima)
        $detail = DB::table('detail_retur as dr')
            ->join('detail_penerimaan as dp', 'dr.iddetail_penerimaan', '=', 'dp.iddetail_penerimaan')
            ->join('barang as b', 'dp.idbarang', '=', 'b.idbarang')
            ->select(
                'dr.iddetail_retur',
                'dr.jumlah as jumlah_retur',
                'dr.alasan',
                'dp.iddetail_penerimaan',
                'dp.jumlah_terima',
                'b.idbarang',
                'b.nama as nama_barang'
            )
            ->where('dr.idretur', $id)
            ->get();

        return view('retur.detail', compact('retur', 'detail'));
    }
}
