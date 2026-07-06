<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangCollection = Barang::get();

        return view('barang.index', [
            'title' => 'Barang',
            'barangCollection' => $barangCollection,
        ]);
    }

    public function create()
    {
        return view('barang.create', [
            'title' => 'Barang',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|min:3|max:255',
            'merk' => 'required|min:3|max:255',
            'tipe' => 'required|min:3|max:255',
            'satuan' => 'required|min:3|max:255',
        ]);
        Barang::create($validated);

        return redirect()->route('barang.index')->with('success', 'Berhasil tambah data');
    }

    public function edit(Barang $barang)
    {
        return view('barang.edit', [
            'title' => 'Barang',
            'barang' => $barang,
        ]);
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|min:3|max:255',
            'merk' => 'required|min:3|max:255',
            'tipe' => 'required|min:3|max:255',
            'satuan' => 'required|min:3|max:255',
        ]);
        $barang->update($validated);

        return redirect()->route('barang.index')->with('success', 'Berhasil ubah data');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Berhasil hapus data');
    }
}
