<?php

namespace App\Http\Controllers;

use App\Models\Ruang;
use Illuminate\Http\Request;

class RuangController extends Controller
{
    public function index()
    {
        $ruang = Ruang::all();

        return view('ruang.index', [
            'title' => 'Ruang',
            'ruang' => $ruang,
        ]);
    }

    public function create()
    {
        return view('ruang.create', ['title' => 'Ruang']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_ruang' => 'required|min:3|max:255|unique:ruang',
        ]);
        Ruang::create($request->only('nama_ruang'));

        return redirect()->route('ruang.index')->with('success', 'Berhasil Tambah Data');
    }

    public function edit(Ruang $ruang)
    {
        return view('ruang.edit', [
            'title' => 'Ruang',
            'ruang' => $ruang,
        ]);
    }

    public function update(Ruang $ruang, Request $request)
    {
        $request->validate([
            'nama_ruang' => 'required|min:3|max:255|unique:ruang,nama_ruang,'.$ruang->id,
        ]);
        $ruang->nama_ruang = $request->str('nama_ruang');
        $ruang->save();

        return redirect()->route('ruang.index')->with('success', 'Berhasil Ubah Data');
    }

    public function destroy(Ruang $ruang)
    {
        $ruang->delete();

        return redirect()->route('ruang.index')->with('success', 'Berhasil Hapus Data');
    }
}
