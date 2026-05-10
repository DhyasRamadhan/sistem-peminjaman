@extends('layouts.app')

@section('content')
    <h3>Edit Peminjam</h3>

    <form action="{{ route('peminjam.update', $data->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $data->nama }}">
        </div>

        <div class="mb-3">
            <label>NIM / NIK</label>
            <input type="text" name="nim_nik" class="form-control" value="{{ $data->nim_nik }}">
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control" value="{{ $data->no_hp }}">
        </div>

        <div class="mb-3">
            <label>Jenis Akun</label>

            <select name="jenis_akun" class="form-control">
                <option value="mahasiswa" {{ $data->jenis_akun == 'mahasiswa' ? 'selected' : '' }}>
                    Mahasiswa
                </option>

                <option value="dosen" {{ $data->jenis_akun == 'dosen' ? 'selected' : '' }}>
                    Dosen
                </option>
            </select>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('peminjam.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>
@endsection
