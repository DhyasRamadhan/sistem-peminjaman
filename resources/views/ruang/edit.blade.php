@extends('layouts.app')

@section('content')
    <h3>Edit Ruang</h3>

    <form action="{{ route('ruang.update', $data->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Ruang</label>
            <input type="text" name="nama_ruang" class="form-control" value="{{ $data->nama_ruang }}">
        </div>

        <div class="mb-3">
            <label>Kapasitas</label>
            <input type="number" name="kapasitas" class="form-control" value="{{ $data->kapasitas }}">
        </div>

        <div class="mb-3">
            <label>Gedung</label>
            <input type="text" name="gedung" class="form-control" value="{{ $data->gedung }}">
        </div>

        <div class="mb-3">
            <label>Lantai</label>
            <input type="number" name="lantai" class="form-control" value="{{ $data->lantai }}">
        </div>

        <div class="mb-3">
            <label>Status</label>

            <select name="status" class="form-control">
                <option value="tersedia" {{ $data->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="maintenance" {{ $data->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
            </select>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('ruang.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>
@endsection
