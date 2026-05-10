@extends('layouts.app')

@section('content')
    <h3>Tambah Peminjam</h3>

    <form action="{{ route('peminjam.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control">
        </div>

        <div class="mb-3">
            <label>NIM / NIK</label>
            <input type="text" name="nim_nik" class="form-control">
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control">
        </div>

        <div class="mb-3">
            <label>Jenis Akun</label>

            <select name="jenis_akun" class="form-control">
                <option value="">-- Pilih --</option>
                <option value="mahasiswa">Mahasiswa</option>
                <option value="dosen">Dosen</option>
            </select>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('peminjam.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>
@endsection
