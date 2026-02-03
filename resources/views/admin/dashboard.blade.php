<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <style>
        body {
            background: linear-gradient(to bottom right, #69b7ff, #a8dcff);
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .header {
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h2 { margin: 0; color: #0066aa; }

        a.logout {
            background: #ff4b4b;
            padding: 8px 12px;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
        }

        table {
            width: 100%;
            margin-top: 15px;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #d1e6ff;
        }

        th { background: #e8f4ff; }

        .btn {
            padding: 6px 10px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
        }

        .btn-finish {
            background: #28a745;
        }

        .btn-finish:hover { background: #1e7c32; }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <h2>Dashboard Admin</h2>
        <a href="/logout" class="logout">Logout</a>
    </div>

    <table>
        <tr>
            <th>Nama Siswa</th>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        @foreach($data as $d)
        <tr>
            <td>{{ $d->siswa->nama }}</td>
            <td>{{ $d->judul_pengaduan }}</td>
            <td>{{ $d->deskripsi }}</td>
            <td>{{ $d->tanggal_pengaduan }}</td>
            <td>
                <b style="color:
                    {{ $d->status == 'Selesai' ? 'green' : 'orange' }};
                ">
                    {{ $d->status }}
                </b>
            </td>
            <td>
                @if($d->status != 'Selesai')
                    <a href="/admin/pengaduan/{{ $d->id_pengaduan }}"
                       class="btn btn-finish">
                        Tandai Selesai
                    </a>
                @else
                    ✔ Sudah selesai
                @endif
            </td>
        </tr>
        @endforeach

    </table>

</div>

</body>
</html>
