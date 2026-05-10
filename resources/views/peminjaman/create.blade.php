@extends('layouts.app')

@section('content')
    <h3>Tambah Peminjaman</h3>

    <form action="{{ route('peminjaman.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Peminjam</label>

            <select name="peminjam_id" class="form-control">

                @foreach ($peminjam as $item)
                    <option value="{{ $item->id }}">
                        {{ $item->nama }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="mb-3">
            <label>Ruang</label>

            <select name="ruang_id" class="form-control">

                @foreach ($ruang as $item)
                    <option value="{{ $item->id }}">
                        {{ $item->nama_ruang }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Pengajuan</label>
            <input type="date" name="tanggal_pengajuan" class="form-control">
        </div>

        <div class="mb-3">
            <label>Tanggal Pakai</label>
            <input type="datetime-local" name="tanggal_pakai" class="form-control">
        </div>

        <div class="mb-3">
            <label>Durasi</label>
            <input type="number" name="durasi" class="form-control">
        </div>

        <div class="mb-3">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control"></textarea>
        </div>

        <hr>

        <h5>Peralatan</h5>

        @foreach ($peralatan as $alat)
            <div class="row mb-2">

                <div class="col-md-6">
                    <label>{{ $alat->nama_peralatan }}</label>
                </div>

                <div class="col-md-2">
                    <input type="hidden" name="peralatan[{{ $loop->index }}][id]" value="{{ $alat->id }}">

                    <input type="number" name="peralatan[{{ $loop->index }}][jumlah]" class="form-control"
                        placeholder="Jumlah">
                </div>

            </div>
        @endforeach

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>
@endsection
