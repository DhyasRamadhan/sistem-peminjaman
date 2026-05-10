<!DOCTYPE html>
<html>

<head>
    <title>Sistem Peminjaman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Sistem Peminjaman</a>

            <div>
                <a href="{{ route('peminjam.index') }}" class="btn btn-sm btn-light">Peminjam</a>
                <a href="{{ route('ruang.index') }}" class="btn btn-sm btn-light">Ruang</a>
                <a href="{{ route('peralatan.index') }}" class="btn btn-sm btn-light">Peralatan</a>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-light">Peminjaman</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </div>

</body>

</html>
