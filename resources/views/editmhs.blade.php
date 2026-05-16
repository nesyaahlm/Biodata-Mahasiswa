<!DOCTYPE html>
<html lang="en">

<head>
    <title>Edit Data Mahasiswa</title>
    <style>
        body {
            text-align: center;
            font-family: Arial;
        }

        table {
            margin: auto;
        }

        input {
            padding: 8px;
            width: 200px;
        }

        button {
            background: #FF8C00;
            color: white;
            padding: 10px 20px;
            border: none;
        }

        .back {
            background: #B22222;
            padding: 10px 20px;
            color: white;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <h2>Edit Data Mahasiswa</h2>

    @foreach($biodatamhs as $p)
        <form action="/biodatamhs/updatemhs" method="post">
            @csrf
            <input type="hidden" name="id" value="{{ $p->mahasiswa_id }}">

            <table>
                <tr>
                    <td>Nama</td>
                    <td><input type="text" name="nama" value="{{ $p->nama }}"></td>
                </tr>
                <tr>
                    <td>NIM</td>
                    <td><input type="number" name="nim" value="{{ $p->nim }}"></td>
                </tr>
                <tr>
                    <td>Jurusan</td>
                    <td><input type="text" name="jurusan" value="{{ $p->jurusan }}"></td>
                </tr>
                <tr>
                    <td>Prodi</td>
                    <td><input type="text" name="prodi" value="{{ $p->prodi }}"></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>
                        <input type="text" name="alamat" value="{{ $p->alamat }}" required>
                    </td>
                <tr>
                    <td colspan="2"><button type="submit">Update</button></td>
                </tr>
            </table>
        </form>
    @endforeach

    <br>
    <a href="/biodatamhs" class="back">Kembali</a>

</body>

</html>