<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function home()
    {
        $totalBarang = DB::table('barang')->count();

        $totalVendor = DB::table('vendor')->count();

        return view('home', compact('totalBarang', 'totalVendor'));
    }
}
