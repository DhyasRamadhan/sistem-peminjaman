<!DOCTYPE html>
<html>

<head>
    <title>Laporan</title>

    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
        }
    </style>
</head>

<body>

    <h3>Laporan Peminjaman</h3>

    <table width="100%" border="1" cellspacing="0" cellpadding="8">

        <thead>
            <tr>
                <th>Peminjam</th>
                <th>Ruang</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($data as $item)
                <tr>
                    <td>{{ $item->peminjam->nama }}</td>
                    <td>{{ $item->ruang->nama_ruang }}</td>
                    <td>{{ $item->tanggal_pakai }}</td>
                    <td>{{ $item->status }}</td>
                </tr>
            @endforeach

        </tbody>

    </table>

</body>

</html>
