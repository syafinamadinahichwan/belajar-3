<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Akun;

class AkunController extends Controller
{
    public function index()
    {
        $akun = Akun::all();

        return view('akun.akun', ['akun' => $akun]);
    }

    public function create()
    {
        return view('akun.input');
    }

    public function store(Request $request)
    {
        $save_akun = new Akun;

        $save_akun->kdakun = $request->get('kode');
        $save_akun->nmakun = $request->get('nama');
        $save_akun->klasifikasi = $request->get('klasifikasi');
        $save_akun->subklasifikasi = $request->get('subklas');

        $save_akun->save();

        return redirect()->route('akun.index');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $akun_edit = Akun::findOrFail($id);

        return view('akun.edit', ['akun' => $akun_edit]);
    }

    public function update(Request $request, string $id)
    {
        $akun = Akun::findOrFail($id);

        $akun->kdakun = $request->get('kode');
        $akun->nmakun = $request->get('nama');
        $akun->klasifikasi = $request->get('klasifikasi');
        $akun->subklasifikasi = $request->get('subklas');

        $akun->save();

        return redirect()->route('akun.index');
    }

    public function destroy(string $id)
    {
        $akun = Akun::findOrFail($id);

        $akun->delete();

        return redirect()->route('akun.index');
    }
}
