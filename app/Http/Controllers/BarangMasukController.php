<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\Karyawan;
use App\Models\Pemasok;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function index()
    {
        $barangMasukCollection = BarangMasuk::with(['karyawan', 'pemasok'])->get();

        return view('barang_masuk.index', [
            'title' => 'BarangMasuk',
            'barangMasukCollection' => $barangMasukCollection,
        ]);
    }

    public function create()
    {
        $karyawanCollection = Karyawan::get();
        $pemasokCollection = Pemasok::get();

        return view('barang_masuk.create', [
            'title' => 'BarangMasuk',
            'karyawanCollection' => $karyawanCollection,
            'pemasokCollection' => $pemasokCollection,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'sumber_dana' => 'required',
            'pemasok_id' => 'required',
            'karyawan_id' => 'required',
        ]);
        BarangMasuk::create($validated);

        return redirect()->route('barang-masuk.index')->with('success', 'Berhasil tambah data');
    }

    public function edit(BarangMasuk $barangMasuk)
    {
        $karyawanCollection = Karyawan::get();
        $pemasokCollection = Pemasok::get();

        return view('barang_masuk.edit', [
            'title' => 'BarangMasuk',
            'barangMasuk' => $barangMasuk,
            'karyawanCollection' => $karyawanCollection,
            'pemasokCollection' => $pemasokCollection,
        ]);
    }

    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'sumber_dana' => 'required',
            'pemasok_id' => 'required',
            'karyawan_id' => 'required',
        ]);
        $barangMasuk->update($validated);

        return redirect()->route('barang-masuk.index')->with('success', 'Berhasil ubah data');
    }

    public function destroy(BarangMasuk $barangMasuk)
    {
        $barangMasuk->delete();

        return redirect()->route('barang-masuk.index')->with('success', 'Berhasil hapus data');
    }
}
