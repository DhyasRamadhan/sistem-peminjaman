@extends('layouts.app')

@section('content')
    <h3>Edit Peralatan</h3>

    <form action="{{ route('peralatan.update', $data->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Kode Peralatan</label>
            <input type="text" name="kode_peralatan" class="form-control" value="{{ $data->kode_peralatan }}">
        </div>

        <div class="mb-3">
            <label>Nama Peralatan</label>
            <input type="text" name="nama_peralatan" class="form-control" value="{{ $data->nama_peralatan }}">
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="{{ $data->stok }}">
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <input type="text" name="kategori" class="form-control" value="{{ $data->kategori }}">
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('peralatan.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>
@endsection
