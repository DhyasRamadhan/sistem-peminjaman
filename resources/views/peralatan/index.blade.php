@extends('layouts.app')

@section('content')
    <h3>Data Peralatan</h3>

    <a href="{{ route('peralatan.create') }}" class="btn btn-primary mb-3">
        Tambah Peralatan
    </a>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Stok</th>
                <th>Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($data as $item)
                <tr>
                    <td>{{ $item->kode_peralatan }}</td>
                    <td>{{ $item->nama_peralatan }}</td>
                    <td>{{ $item->stok }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>

                        <a href="{{ route('peralatan.show', $item->id) }}" class="btn btn-info btn-sm">
                            Detail
                        </a>

                        <a href="{{ route('peralatan.edit', $item->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('peralatan.destroy', $item->id) }}" method="POST" class="d-inline">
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
