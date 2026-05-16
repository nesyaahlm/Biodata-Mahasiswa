<html>

<head>
    <style>
        table {
            border-collapse: collapse;
        }

            {
            width: 100%;
        }

        th {
            height: 50px;
        }

        b {
            background-color: #22BB22;
            border: none;
            color: white;
            padding: 15px 32px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
        }

        c {
            background-color: #FF8C00;
            border: none;
            color: white;
            padding: 15px 32px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
        }

        d {
            background-color: #B222222;
            border: none;
            color: white;
            padding: 15px 32px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
        }
    </style>
    <title>Biodata Sederhana Nesya</title>
</head>

<body align="center" width="40%">
    <table align="center" width="40%">
        <tr>
            <td>
                <h2>Data Mahasiswa Poloiteknik Negeri Cilacap</h2>
            </td>
        </tr>
        <tr>
            <td>Jl Dr. Soetomo Cilacap</td>
        </tr>
    </table>
    <br>
    <table border="1" align="center">
        <tr>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Prodi</th>
            <th>Alamat</th>
        </tr>
        @foreach ($biodatamhs as $p )
        <tr>
            <td align="left">{{ $p->nama }}</td>
            <td align="left">{{ $p->nim }}</td>
            <td align="center">{{ $p->jurusan }}</td>
            <td align="left">{{ $p->prodi }}</td>
            <td align="left">{{ $p->alamat }}</td>
        </tr>
        @endforeach
    </table>
    <p>Dicetak di Cilacap, <?php echo date('1, d-m-y H:i;s'); ?></p>

</body>

</html>