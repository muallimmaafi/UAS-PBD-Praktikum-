<?php

namespace App\Http\Controllers;

use App\Models\KartuStokView;
use Illuminate\Support\Facades\DB;

class KartuStokViewController extends Controller
{
    public function index()
    {
        $kartu_stok = DB::select ('SELECT * FROM KARTU_STOK_VU');
        return view('kartu_stok.index', compact('kartu_stok'));
    }
}
