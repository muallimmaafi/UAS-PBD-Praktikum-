<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangViewController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 1);

        $barang = collect(DB::select('CALL GetBarangByStatus(?)', [$status]))
                ->map(function($item) {
                    $item->status_text = $item->status == 1 ? 'Aktif' : 'Nonaktif';
                    return $item;
                });

        return view('barang.index', compact('barang', 'status'));
    }

    public function create()
    {
        $satuan = DB::table('satuan')->where('status', 1)->get();
        return view('barang.create', compact('satuan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'idsatuan' => 'required|numeric',
            'jenis' => 'required',
            'harga' => 'required|numeric',
            'status' => 'required',
        ]);


        DB::table('barang')->insert([
            'nama' => $request->nama_barang,
            'idsatuan' => $request->idsatuan,
            'jenis' => $request->jenis,
            'harga' => $request->harga,
            'status' => $request->status,
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $barang = DB::table('barang')->where('idbarang', $id)->first();

        if (!$barang) {
            return redirect()->route('barang.index')->with('error', 'Data tidak ditemukan');
        }

        $satuan = DB::table('satuan')->get();

        return view('barang.edit', compact('barang', 'satuan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required',
            'idsatuan' => 'required|integer',
            'jenis' => 'required',
            'harga' => 'required|numeric',
            'status' => 'required'
        ]);

        DB::table('barang')->where('idbarang', $id)->update([
            'nama' => $request->nama_barang,
            'idsatuan' => $request->idsatuan,
            'jenis' => $request->jenis,
            'harga' => $request->harga,
            'status' => $request->status
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('barang')->where('idbarang', $id)->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
    }
}
