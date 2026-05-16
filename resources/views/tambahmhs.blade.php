<!DOCTYPE html>
<html lang="en">

<head>
    <title>Tambah Data Mahasiswa</title>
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
            width: 250px;
        }

        button {
            background: #228822;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }

        .btn-back {
            background: #B22222;
            padding: 10px 20px;
            display: inline-block;
            margin-top: 10px;
        }

        a {
            color: white;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <h2>Tambah Data Mahasiswa</h2>

    <form action="/biodatamhs/storemhs" method="post">
        @csrf
        <table>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" required></td>
            </tr>
            <tr>
                <td>NIM</td>
                <td><input type="text" name="nim" required></td>
            </tr>
            <tr>
                <td>Jurusan</td>
                <td><input type="text" name="jurusan" required></td>
            </tr>
            <tr>
                <td>Prodi</td>
                <td><input type="text" name="prodi" required></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat" required></td>
            </tr>
            <tr>
                <td colspan="2"><button type="submit">Simpan</button></td>
            </tr>
        </table>
    </form>

    <br>
    <div class="btn-back">
        <a href="/biodatamhs">Kembali</a>
    </div>

</body>

</html>