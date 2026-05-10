@extends('layouts.app')

@section('content')
    <h3>Edit Peminjaman</h3>

    <form action="{{ route('peminjaman.update', $data->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Tanggal Pakai</label>
            <input type="datetime-local" name="tanggal_pakai" class="form-control" value="{{ \Carbon\Carbon::parse($data->tanggal_pakai)->format('Y-m-d\TH:i') }}">
        </div>

        <div class="mb-3">
            <label>Durasi</label>
            <input type="number" name="durasi" class="form-control" value="{{ $data->durasi }}">
        </div>

        <div class="mb-3">
            <label>Status</label>

            <select name="status" class="form-control">
                <option value="menunggu" {{ $data->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="disetujui" {{ $data->status == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="ditolak" {{ $data->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                <option value="selesai" {{ $data->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Waktu Pengembalian</label>
            <input type="datetime-local" name="waktu_pengembalian" class="form-control">
        </div>

        <div class="mb-3">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control">{{ $data->keterangan }}</textarea>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>
@endsection
