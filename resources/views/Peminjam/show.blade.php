@extends('layouts.app')

@section('content')
    <h3>Detail Peminjam</h3>

    <div class="card">

        <div class="card-body">

            <p>
                <b>Nama :</b>
                {{ $data->nama }}
            </p>

            <p>
                <b>NIM / NIK :</b>
                {{ $data->nim_nik }}
            </p>

            <p>
                <b>No HP :</b>
                {{ $data->no_hp }}
            </p>

            <p>
                <b>Jenis Akun :</b>
                {{ $data->jenis_akun }}
            </p>

        </div>

        <a href="{{ route('peminjam.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </div>
@endsection
