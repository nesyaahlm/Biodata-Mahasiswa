<!DOCTYPE html>
<html lang="en">

<head>
    <title>Data Mahasiswa Nesya</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: auto;
        }

        th,
        td {
            padding: 10px;
            text-align: center;
        }

        th {
            background: #eee;
        }

        .btn {
            padding: 8px 15px;
            color: white;
            text-decoration: none;
        }

        .tambah {
            background: #228822;
        }

        .edit {
            background: #FF8C00;
        }

        .hapus {
            background: #B22222;
        }
    </style>
</head>

<body align="center">

    <h2>DATA MAHASISWA POLITEKNIK NEGERI CILACAP</h2>

    <a href="/biodatamhs/tambahmhs" class="btn tambah">+ Tambah Data </a><br><br><a href="/laporanmhs" target="_blank"><b
                align="center">Cetak Laporan</b></a>
        </b></a>

    <br><br>

    <table border="1">
        <tr>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Prodi</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>

        @foreach ($biodatamhs as $p)
            <tr>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->nim }}</td>
                <td>{{ $p->jurusan }}</td>
                <td>{{ $p->prodi }}</td>
                <td>{{ $p->alamat }}</td>
                <td>
                    <a href="/biodatamhs/editmhs/{{ $p->mahasiswa_id }}" class="btn edit">Edit</a>
                    <a href="/biodatamhs/hapusmhs/{{ $p->mahasiswa_id }}" class="btn hapus">Hapus</a>
                </td>
            </tr>
        @endforeach
    </table>

</body>

</html>