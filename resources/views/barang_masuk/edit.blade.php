@extends('template.default')

@section('content')
    <div class="row">
        <div class="col-md-6">
            <h3>Ubah Data Barang Masuk</h3>
        </div>
        <div class="col-md-6">
            <a href="{{ route('barang-masuk.index') }}" class="btn btn-primary btn-sm float-end">
                <i class="fa fa-arrow-circle-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card px-3 py-3">
        <form action="{{ route('barang-masuk.update', $barangMasuk) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="tanggal">Nama Barang Masuk</label>
                <input type="date" class="form-control @error('tanggal') is-invalid @enderror" name="tanggal" id="tanggal"
                    value="{{ old('tanggal') ?? $barangMasuk->tanggal }}" required>
                @error('tanggal')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-3">
                <label for="sumber_dana">Sumber Dana</label>
                <select type="text" class="form-control @error('sumber_dana') is-invalid @enderror" name="sumber_dana"
                    id="sumber_dana" required>
                    <option value="">Pilih Sumber Dana</option>
                    <option value="Hibah" @selected(old('sumber_dana') == 'Hibah' ?: $barangMasuk->sumber_dana == 'Hibah')>Hibah
                    </option>
                    <option value="Penganggaran" @selected(old('sumber_dana') == 'Penganggaran' ?: $barangMasuk->sumber_dana == 'Penganggaran')>Penganggaran</option>
                </select>
                @error('sumber_dana')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-3">
                <label for="pemasok_id">Pemasok</label>
                <select type="text" class="form-control @error('pemasok_id') is-invalid @enderror" name="pemasok_id"
                    id="pemasok_id" value="{{ old('pemasok_id') }}" required>
                    <option value="">Pilih Pemasok</option>
                    @foreach ($pemasokCollection as $pemasok)
                        <option value="{{ $pemasok->id }}" @selected(old('pemasok_id') == $pemasok->id ?: $barangMasuk->pemasok_id == $pemasok->id)>
                            {{ $pemasok->nama_pemasok }}
                        </option>
                    @endforeach
                </select>
                @error('pemasok_id')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-3">
                <label for="karyawan_id">Karyawan</label>
                <select type="text" class="form-control @error('karyawan_id') is-invalid @enderror" name="karyawan_id"
                    id="karyawan_id" value="{{ old('karyawan_id') }}" required>
                    <option value="">Pilih Karyawan</option>
                    @foreach ($karyawanCollection as $karyawan)
                        <option value="{{ $karyawan->id }}" @selected(old('karyawan_id') == $karyawan->id ?: $barangMasuk->karyawan_id == $karyawan->id)>
                            {{ $karyawan->nama_karyawan }}
                        </option>
                    @endforeach
                </select>
                @error('karyawan_id')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
            <div class="col mb-3">
                <button class="btn btn-success" type="submit">
                    <i class="fas fa-save"></i>
                    Simpan
                </button>
            </div>
        </form>
</div @endsection