@extends('layouts.app')

@section('content')
    <h3>Detail Ruang</h3>

    <div class="card">
        <div class="card-body">

            <p><b>Nama Ruang :</b> {{ $data->nama_ruang }}</p>
            <p><b>Kapasitas :</b> {{ $data->kapasitas }}</p>
            <p><b>Gedung :</b> {{ $data->gedung }}</p>
            <p><b>Lantai :</b> {{ $data->lantai }}</p>
            <p><b>Status :</b> {{ $data->status }}</p>

        </div>

        <a href="{{ route('ruang.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>
@endsection
