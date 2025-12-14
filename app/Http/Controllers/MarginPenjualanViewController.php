<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarginPenjualanViewController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 1);

        $margin_penjualan = DB::select ('CALL GetMarginPenjualanByStatus(?)',[$status]);

        return view('margin_penjualan.index', compact('margin_penjualan', 'status'));
    }

    public function create()
    {
        return view('margin_penjualan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'persen' => 'required|numeric',
            'status' => 'required',
            'iduser' => 'required',
        ]);

        DB::table('margin_penjualan')->insert([
            'persen' => $request->persen,
            'status' => $request->status,
            'iduser' => $request->iduser,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('margin_penjualan.index')->with('success', 'Margin berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $margin = DB::table('margin_penjualan')->where('idmargin_penjualan', $id)->first();

        if (!$margin) {
            return redirect()->route('margin_penjualan.index')->with('error', 'Data tidak ditemukan');
        }

        return view('margin_penjualan.edit', compact('margin'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'persen' => 'required',
            'status' => 'required',
            'iduser' => 'required',
        ]);

        DB::table('margin_penjualan')->where('idmargin_penjualan', $id)->update([
            'persen' => $request->persen,
            'status' => $request->status,
            'iduser' => $request->iduser,
            'updated_at' => now(),
        ]);

        return redirect()->route('margin_penjualan.index')->with('success', 'Margin Penjualan berhasil diupdate!');
    }
    
    public function destroy($id)
    {
        DB::table('margin_penjualan')->where('idmargin_penjualan', $id)->delete();

        return redirect()->route('margin_penjualan.index')->with('success', 'Margin penjualan berhasil dihapus!');
    }
}
