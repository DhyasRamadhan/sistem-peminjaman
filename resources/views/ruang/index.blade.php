@extends('layouts.app')

@section('content')
    <h3>Data Ruang</h3>

    <a href="{{ route('ruang.create') }}" class="btn btn-primary mb-3">
        Tambah Ruang
    </a>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>Nama Ruang</th>
                <th>Kapasitas</th>
                <th>Gedung</th>
                <th>Lantai</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($data as $item)
                <tr>
                    <td>{{ $item->nama_ruang }}</td>
                    <td>{{ $item->kapasitas }}</td>
                    <td>{{ $item->gedung }}</td>
                    <td>{{ $item->lantai }}</td>
                    <td>{{ $item->status }}</td>
                    <td>

                        <a href="{{ route('ruang.show', $item->id) }}" class="btn btn-info btn-sm">
                            Detail
                        </a>

                        <a href="{{ route('ruang.edit', $item->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('ruang.destroy', $item->id) }}" method="POST" class="d-inline">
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
