<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PenerimaanViewController extends Controller
{
    public function index()
    {
        $status = request()->get('status', 1);

        $penerimaan = DB::table('PENERIMAAN_VU')
            ->when($status != 2, function($q) use ($status) {
                $q->where('status', $status);
            })
            ->get();

        return view('penerimaan.index', compact('penerimaan', 'status'));
    }

    public function create()
    {
        $pengadaan = DB::table('pengadaan')->where('status', 1)->get();
        $user = DB::table('user')->get();
        return view('penerimaan.create', compact('pengadaan', 'user'));
    }

    public function getPengadaanDetails($id)
    {
        $rows = DB::table('detail_pengadaan as d')
            ->join('barang as b', 'd.idbarang', '=', 'b.idbarang')
            ->select(
                'd.iddetail_pengadaan',
                'd.idpengadaan',
                'd.idbarang',
                'b.nama as nama_barang',
                'd.jumlah as jumlah_pesan',
                'd.harga_satuan as harga_satuan',
                'd.sub_total as sub_total'
            )
            ->where('d.idpengadaan', $id)
            ->get();

        return response()->json($rows);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'idpengadaan' => 'required|integer|exists:pengadaan,idpengadaan',
            'iduser' => 'required|integer|exists:user,iduser',
            'detail' => 'required|array|min:1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $totalBarangPengadaan = DB::table('detail_pengadaan')
            ->where('idpengadaan', $request->idpengadaan)
            ->sum('jumlah');

        $totalBarangDiterima = collect($request->detail)->sum('jumlah_terima');
        $status = ($totalBarangDiterima >= $totalBarangPengadaan) ? 1 : 0;

        $idpenerimaan = DB::table('penerimaan')->insertGetId([
            'created_at' => now(),
            'status' => $status,
            'idpengadaan' => $request->idpengadaan,
            'iduser' => $request->iduser,
        ]);

        // 2️⃣ Insert semua detail
        $subtotal = 0;
        foreach ($request->detail as $d) {
            $qty = (int)($d['jumlah_terima'] ?? 0);
            if ($qty <= 0) continue;

            $harga = (float)($d['harga_satuan_terima'] ?? 0);
            $sub = $qty * $harga;
            $subtotal += $sub;

            DB::table('detail_penerimaan')->insert([
                'idpenerimaan' => $idpenerimaan,
                'idbarang' => $d['idbarang'],
                'jumlah_terima' => $qty,
                'harga_satuan_terima' => $harga,
                'sub_total_terima' => $sub,
            ]);
        }

        return redirect()->route('penerimaan.index')->with('success', 'Penerimaan tersimpan');
    }

    public function edit($id)
    {
        $penerimaan = DB::table('penerimaan')->where('idpenerimaan', $id)->first();
        if (!$penerimaan) abort(404);

        $detail = DB::table('detail_penerimaan as dp')
            ->join('barang as b', 'dp.idbarang', '=', 'b.idbarang')
            ->join('detail_pengadaan as dpg', function($join) use ($penerimaan) {
                $join->on('dp.idbarang', '=', 'dpg.idbarang')
                     ->where('dpg.idpengadaan', $penerimaan->idpengadaan);
            })
            ->select('dp.*', 'b.nama as nama_barang', 'dpg.jumlah as jumlah_pesan')
            ->where('dp.idpenerimaan', $id)
            ->get();

        $pengadaan = DB::table('pengadaan')->get();
        $user = DB::table('user')->get();

        return view('penerimaan.edit', compact('penerimaan', 'detail', 'pengadaan', 'user'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'idpengadaan' => 'required|integer|exists:pengadaan,idpengadaan',
            'iduser' => 'required|integer|exists:user,iduser',
            'detail' => 'required|array|min:1',
        ]);

        if ($validator->fails()) return redirect()->back()->withErrors($validator)->withInput();

        $incoming = $request->detail;

        // Hitung status
        $status = 1;
        foreach ($incoming as $d) {
            if ((int)($d['jumlah_terima'] ?? 0) !== ((int)$d['jumlah_pesan'] ?? 0)) {
                $status = 0;
                break;
            }
        }

        // Update penerimaan dasar
        DB::table('penerimaan')->where('idpenerimaan', $id)->update([
            'status' => $status,
            'idpengadaan' => $request->idpengadaan,
            'iduser' => $request->iduser,
        ]);

        // Update detail
        foreach ($incoming as $item) {
            $qty = (int)($item['jumlah_terima'] ?? 0);
            $harga = (float)($item['harga_satuan_terima'] ?? 0);
            $sub = $qty * $harga;

            if (!empty($item['iddetail_penerimaan'])) {
                DB::table('detail_penerimaan')->where('iddetail_penerimaan', $item['iddetail_penerimaan'])->update([
                    'jumlah_terima' => $qty,
                    'harga_satuan_terima' => $harga,
                    'sub_total_terima' => $sub,
                ]);
            } else {
                DB::table('detail_penerimaan')->insert([
                    'idpenerimaan' => $id,
                    'idbarang' => $item['idbarang'],
                    'jumlah_terima' => $qty,
                    'harga_satuan_terima' => $harga,
                    'sub_total_terima' => $sub,
                ]);
            }
        }

        return redirect()->route('penerimaan.index')->with('success', 'Penerimaan berhasil diupdate');
    }

    public function destroy($id)
    {
        DB::table('detail_penerimaan')->where('idpenerimaan', $id)->delete();
        DB::table('penerimaan')->where('idpenerimaan', $id)->delete();

        return redirect()->route('penerimaan.index')->with('success', 'Data penerimaan dihapus');
    }
}
