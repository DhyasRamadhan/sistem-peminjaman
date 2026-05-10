@extends('layouts.app')

@section('content')
    <h3>Data Peminjaman</h3>

    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary mb-3">
        Tambah Peminjaman
    </a>

    <a href="/laporan/pdf" class="btn btn-success mb-3">
        Export PDF
    </a>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>Peminjam</th>
                <th>Ruang</th>
                <th>Tanggal Pakai</th>
                <th>Durasi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($data as $item)
                <tr>
                    <td>{{ $item->peminjam->nama }}</td>
                    <td>{{ $item->ruang->nama_ruang }}</td>
                    <td>{{ $item->tanggal_pakai }}</td>
                    <td>{{ $item->durasi }} Jam</td>
                    <td>{{ $item->status }}</td>
                    <td>

                        <a href="{{ route('peminjaman.show', $item->id) }}" class="btn btn-info btn-sm">
                            Detail
                        </a>

                        <a href="{{ route('peminjaman.edit', $item->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('peminjaman.destroy', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>

                    </td>
                </tr>
            @endforeach

        </tbody>

    </table>
@endsection
