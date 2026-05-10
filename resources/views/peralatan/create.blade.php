@extends('layouts.app')

@section('content')
    <h3>Tambah Peralatan</h3>

    <form action="{{ route('peralatan.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Kode Peralatan</label>
            <input type="text" name="kode_peralatan" class="form-control">
        </div>

        <div class="mb-3">
            <label>Nama Peralatan</label>
            <input type="text" name="nama_peralatan" class="form-control">
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control">
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <input type="text" name="kategori" class="form-control">
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('peralatan.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>
@endsection
