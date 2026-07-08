<?php

namespace App\Http\Controllers;

use App\Models\Satuan;
use Illuminate\Http\Request;

class SatuanController extends Controller
{
    public function index()
    {
        $satuanCollection = Satuan::get();

        return view('satuan.index', [
            'title' => 'Satuan',
            'satuanCollection' => $satuanCollection,
        ]);
    }

    public function create()
    {
        return view('satuan.create', [
            'title' => 'Satuan',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_satuan' => 'required|min:3|max:255|unique:satuan'
        ]);
        Satuan::create($validated);

        return redirect()->route('satuan.index')->with('success', 'Berhasil tambah data');
    }

    public function edit(Satuan $satuan)
    {
        return view('satuan.edit', [
            'title' => 'Satuan',
            'satuan' => $satuan,
        ]);
    }

    public function update(Request $request, Satuan $satuan)
    {
        $validated = $request->validate([
            'nama_satuan' => 'required|min:3|max:255|unique:satuan,nama_satuan,' . $satuan->id,
        ]);
        $satuan->update($validated);

        return redirect()->route('satuan.index')->with('success', 'Berhasil ubah data');
    }

    public function destroy(Satuan $satuan)
    {
        $satuan->delete();

        return redirect()->route('satuan.index')->with('success', 'Berhasil hapus data');
    }
}
