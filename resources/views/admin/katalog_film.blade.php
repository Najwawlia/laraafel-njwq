<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Film</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th {
            background-color: #2c3e50;
            color: white;
            padding: 10px;
            text-align: left;
        }
        td {
            padding: 10px;
        }
        tr:nth-child(even) {
            background-color: #f4f4f4;
        }
        tr:hover {
            background-color: #e2e2e2;
        }
        h1 {
            color: #2c3e50;
        }
    </style>
</head>
<body>
    <h1>Katalog Film</h1>

    <table>
        <thead>
            <tr>
                <th>Judul Film</th>
                <th>Tahun Rilis</th>
                <th>Durasi Film</th>
                <th>Sinopsis</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($films as $f)
                <tr>
                    <td>{{ $f->judul }}</td>
                    <td>{{ $f->tahun_rilis }}</td>
                    <td>{{ $f->durasi_film }}</td>
                    <td>{{ $f->sinopsis }}</td>
                    <td>{{ $f->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" align="center">Tidak ada data film</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
