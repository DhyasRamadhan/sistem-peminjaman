@extends('layouts.app')

@section('content')
    <h3>Detail Peralatan</h3>

    <div class="card">
        <div class="card-body">

            <p><b>Kode :</b> {{ $data->kode_peralatan }}</p>
            <p><b>Nama :</b> {{ $data->nama_peralatan }}</p>
            <p><b>Stok :</b> {{ $data->stok }}</p>
            <p><b>Kategori :</b> {{ $data->kategori }}</p>

        </div>

        <a href="{{ route('peralatan.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>
@endsection
