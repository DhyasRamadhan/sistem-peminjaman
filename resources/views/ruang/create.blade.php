@extends('layouts.app')

@section('content')
    <h3>Tambah Ruang</h3>

    <form action="{{ route('ruang.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Nama Ruang</label>
            <input type="text" name="nama_ruang" class="form-control">
        </div>

        <div class="mb-3">
            <label>Kapasitas</label>
            <input type="number" name="kapasitas" class="form-control">
        </div>

        <div class="mb-3">
            <label>Gedung</label>
            <input type="text" name="gedung" class="form-control">
        </div>

        <div class="mb-3">
            <label>Lantai</label>
            <input type="number" name="lantai" class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>

            <select name="status" class="form-control">
                <option value="tersedia">Tersedia</option>
                <option value="maintenance">Maintenance</option>
            </select>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('ruang.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>
@endsection
