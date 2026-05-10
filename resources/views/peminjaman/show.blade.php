@extends('layouts.app')

@section('content')
    <h3>Detail Peminjaman</h3>

    <div class="card">

        <div class="card-body">

            <p>
                <b>Peminjam :</b>
                {{ $data->peminjam->nama }}
            </p>

            <p>
                <b>Ruang :</b>
                {{ $data->ruang->nama_ruang }}
            </p>

            <p>
                <b>Dipakai :</b>
                {{ $data->tanggal_pakai }}
            </p>

            <p>
                <b>Durasi :</b>
                {{ $data->durasi }}
            </p>

            <p>
                <b>Status :</b>
                {{ $data->status }}
            </p>

            @if ($data->status == 'selesai')
                <p>
                    <b>Waktu Pengembalian :</b>
                    {{ $data->waktu_pengembalian }}
                </p>
            @elseif($data->status == 'disetujui')
                <p>
                    <b>Status Pengembalian :</b>
                    Belum Dikembalikan
                </p>
            @endif

            <p>
                <b>Keterangan :</b>
                {{ $data->keterangan }}
            </p>

            <hr>

            <h5>Peralatan Dipinjam</h5>

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>Nama Peralatan</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($data->detailPeminjaman as $detail)
                        <tr>
                            <td>{{ $detail->peralatan->nama_peralatan }}</td>
                            <td>{{ $detail->jumlah }}</td>
                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </div>
@endsection
