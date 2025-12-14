<?php

namespace App\Http\Controllers;

use App\Models\ReturView;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ReturViewController extends Controller
{
    public function index()
    {
        $retur = DB::table('returr as r')
            ->join('penerimaan as p', 'r.idpenerimaan', '=', 'p.idpenerimaan')
            ->join('user as u', 'r.iduser', '=', 'u.iduser')
            ->select(
                'r.idretur',
                'r.created_at',
                'r.idpenerimaan',
                'u.username'
            )
            ->orderBy('r.idretur')
            ->get();

        return view('retur.index', compact('retur'));
    }

    public function create()
    {
        $penerimaan = DB::table('penerimaan')->get();

        return view('retur.create', compact('penerimaan'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $idretur = DB::table('returr')->insertGetId([
                'idpenerimaan' => $request->idpenerimaan,
                'iduser' => 1, 
            ]);

            foreach ($request->detail as $d) {
                DB::table('detail_retur')->insert([
                    'jumlah' => $d['jumlah'],
                    'alasan' => $d['alasan'],
                    'idretur' => $idretur,
                    'iddetail_penerimaan' => $d['iddetail_penerimaan'],
                ]);
            }

            DB::commit();
            return redirect()->route('retur.index')->with('success', 'Retur berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function getPenerimaanDetails($id)
    {
        try {
            $detail = DB::table('detail_penerimaan as dp')
                ->join('barang as b', 'dp.idbarang', '=', 'b.idbarang')
                ->select(
                    'dp.iddetail_penerimaan',
                    'b.nama as nama_barang',
                    'dp.jumlah_terima',
                    'dp.harga_satuan_terima',
                    'dp.sub_total_terima'
                )
                ->where('dp.idpenerimaan', $id)
                ->get();

            return response()->json($detail);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

