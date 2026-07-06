<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawanCollection = Karyawan::get();

        return view('karyawan.index', [
            'title' => 'Karyawan',
            'karyawanCollection' => $karyawanCollection,
        ]);
    }

    public function create()
    {
        return view('karyawan.create', [
            'title' => 'Karyawan',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_karyawan' => 'required|min:3|max:255',
            'nomor_hp' => 'required|min:11|max:255|unique:karyawan',
            'alamat' => 'required|min:3|max:255',
        ]);
        Karyawan::create($validated);

        return redirect()->route('karyawan.index')->with('success', 'Berhasil tambah data');
    }

    public function edit(Karyawan $karyawan)
    {
        return view('karyawan.edit', [
            'title' => 'Karyawan',
            'karyawan' => $karyawan,
        ]);
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $validated = $request->validate([
            'nama_karyawan' => 'required|min:3|max:255',
            'nomor_hp' => 'required|min:11|max:255|unique:karyawan,nomor_hp,'.$karyawan->id,
            'alamat' => 'required|min:3|max:255',
        ]);
        $karyawan->update($validated);

        return redirect()->route('karyawan.index')->with('success', 'Berhasil ubah data');
    }

    public function destroy(Karyawan $karyawan)
    {
        $karyawan->delete();

        return redirect()->route('karyawan.index')->with('success', 'Berhasil hapus data');
    }
}
