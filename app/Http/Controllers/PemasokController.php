<?php

namespace App\Http\Controllers;

use App\Models\Pemasok;
use Illuminate\Http\Request;

class PemasokController extends Controller
{
    public function index()
    {
        $pemasokCollection = Pemasok::get();

        return view('pemasok.index', [
            'title' => 'Pemasok',
            'pemasokCollection' => $pemasokCollection,
        ]);
    }

    public function create()
    {
        return view('pemasok.create', [
            'title' => 'Pemasok',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pemasok' => 'required|min:3|max:255',
            'nama_kontak' => 'required|min:3|max:255',
            'nomor_hp' => 'required|min:11|max:255|unique:pemasok',
            'alamat' => 'required|min:3|max:255',
        ]);
        Pemasok::create($validated);

        return redirect()->route('pemasok.index')->with('success', 'Berhasil tambah data');
    }

    public function edit(Pemasok $pemasok)
    {
        return view('pemasok.edit', [
            'title' => 'Pemasok',
            'pemasok' => $pemasok,
        ]);
    }

    public function update(Request $request, Pemasok $pemasok)
    {
        $validated = $request->validate([
            'nama_pemasok' => 'required|min:3|max:255',
            'nomor_hp' => 'required|min:11|max:255|unique:pemasok,nomor_hp,'.$pemasok->id,
            'alamat' => 'required|min:3|max:255',
        ]);
        $pemasok->update($validated);

        return redirect()->route('pemasok.index')->with('success', 'Berhasil ubah data');
    }

    public function destroy(Pemasok $pemasok)
    {
        $pemasok->delete();

        return redirect()->route('pemasok.index')->with('success', 'Berhasil hapus data');
    }
}
