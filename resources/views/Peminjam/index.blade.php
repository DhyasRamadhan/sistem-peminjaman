@extends('layouts.app')

@section('content')
    <h3>Data Peminjam</h3>

    <a href="{{ route('peminjam.create') }}" class="btn btn-primary mb-3">
        Tambah Peminjam
    </a>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>Nama</th>
                <th>NIM/NIK</th>
                <th width="200">Aksi</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($data as $item)
                <tr>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->nim_nik }}</td>
                    <td>

                        <a href="{{ route('peminjam.show', $item->id) }}" class="btn btn-info btn-sm">
                            Detail
                        </a>

                        <a href="{{ route('peminjam.edit', $item->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('peminjam.destroy', $item->id) }}" method="POST" class="d-inline">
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
