<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorViewController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 1);

        $vendor = DB::select ('CALL GetVendorByStatus(?)',[$status]);

        return view('vendor.index', compact('vendor', 'status'));
    }

    public function create()
    {
        return view('vendor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_vendor' => 'required',
            'status' => 'required',
        ]);

        DB::table('vendor')->insert([
            'nama_vendor' => $request->nama_vendor,
            'status' => $request->status
        ]);

        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $vendor = DB::table('vendor')->where('idvendor', $id)->first();
        return view('vendor.edit', compact('vendor'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_vendor' => 'required',
            'status' => 'required',
        ]);

        DB::table('vendor')->where('idvendor', $id)->update([
            'nama_vendor' => $request->nama_vendor,
            'status' => $request->status
        ]);

        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('vendor')->where('idvendor', $id)->delete();

        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil dihapus!');
    }
}
