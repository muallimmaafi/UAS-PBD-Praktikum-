<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserViewController extends Controller
{
    public function index()
    {
        $user = DB::select('SELECT * FROM USER_VU');
        return view('user.index', compact('user'));
    }

    public function create()
    {
        $role = DB::table('role')->get();
        return view('user.create', compact('role'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'idrole' => 'required|integer',
        ]);

        DB::table('user')->insert([
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'idrole'   => $request->idrole,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $user = DB::table('user')->where('iduser', $id)->first();
        $role = DB::table('role')->get();

        return view('user.edit', compact('user', 'role'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'idrole' => 'required',
        ]);

        DB::table('user')->where('iduser', $id)->update([
            'username' => $request->username,
            'password' => $request->password,
            'idrole' => $request->idrole,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('user')->where('iduser', $id)->delete();
        return redirect()->route('user.index')->with('success', 'User berhasil dihapus!');
    }
}
