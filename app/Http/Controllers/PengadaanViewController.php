<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengadaanViewController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 1);

        $pengadaan = DB::table('pengadaan_vu')
            ->when($status != 2, function ($q) use ($status) {
                return $q->where('status', $status);
            })
            ->get();

        return view('pengadaan.index', compact('pengadaan', 'status'));
    }

        public function create()
    {
        $user   = DB::table('user')->get();
        $vendor = DB::table('vendor')->get();
        $barang = DB::table('barang')->get();

        return view('pengadaan.create', compact('user','vendor','barang'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $ppn = DB::select("SELECT hitung_ppn(?) AS ppn", [$request->subtotal_nilai])[0]->ppn;

            $total = $request->subtotal_nilai + $ppn;

            $idpengadaan = DB::table('pengadaan')->insertGetId([
                'user_iduser'     => $request->user_iduser,
                'vendor_idvendor' => $request->vendor_idvendor,
                'subtotal_nilai'  => $request->subtotal_nilai,
                'ppn'             => $ppn,
                'total_nilai'     => $total,
                'status'          => 1
            ]);

            foreach ($request->detail as $d) {
                DB::table('detail_pengadaan')->insert([
                    'idbarang'      => $d['idbarang'],
                    'jumlah'        => $d['jumlah'],
                    'harga_satuan'  => $d['harga_satuan'],
                    'sub_total'     => $d['sub_total'],
                    'idpengadaan'   => $idpengadaan
                ]);
            }

            DB::commit();

            return redirect()->route('pengadaan.index')->with('success', 'Pengadaan berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: '.$e->getMessage());
        }
    }

    public function edit($id)
    {
        $pengadaan = DB::table('pengadaan')->where('idpengadaan', $id)->first();

        $user = DB::table('user')->get();
        $vendor = DB::table('vendor')->get();
        $barang = DB::table('barang')->get();

        $detail = DB::table('detail_pengadaan')->where('idpengadaan', $id)->get();

        return view('pengadaan.edit', compact('pengadaan', 'user', 'vendor', 'barang', 'detail'));
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {

            DB::table('pengadaan')
                ->where('idpengadaan', $id)
                ->update([
                    'created_at'     => $request->created_at,
                    'user_iduser'    => $request->user_iduser,
                    'vendor_idvendor'=> $request->vendor_idvendor,
                    'status'         => $request->status
                ]);

            $subtotal = DB::table('detail_pengadaan')
                            ->where('idpengadaan', $id)
                            ->sum('sub_total');

            $ppn = DB::select("SELECT hitung_ppn(?) AS ppn", [$subtotal])[0]->ppn;
            $total = $subtotal + $ppn;

            DB::table('pengadaan')
                ->where('idpengadaan', $id)
                ->update([
                    'subtotal_nilai' => $subtotal,
                    'ppn'            => $ppn,
                    'total_nilai'    => $total
                ]);

            DB::commit();

            return redirect()->route('pengadaan.index')
                            ->with('success', 'Data pengadaan berhasil diperbarui!');

        } catch (\Exception $e) {

            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::table('pengadaan')->where('idpengadaan', $id)->delete();

        return redirect()->route('pengadaan.index')->with('success', 'Data pengadaan berhasil dihapus!');
    }

    public function byPengadaan($idpengadaan)
    {
        $detail = DB::table('detail_pengadaan_vu')
                    ->where('idpengadaan', $idpengadaan)
                    ->get();

        $pengadaan = DB::table('pengadaan_vu')
                        ->where('idpengadaan', $idpengadaan)
                        ->first();

        return view('detail_pengadaan.index', compact('detail', 'pengadaan'));
    }
}
