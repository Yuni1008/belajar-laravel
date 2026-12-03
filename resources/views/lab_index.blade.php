
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul_halaman }}</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        h1 {
            color: #2c3e50;
            border-bottom: 3px solid #3498db;
            padding-bottom: 12px;
        }

        .info-box {
            background: #eaf4ff;
            padding: 18px;
            border-left: 5px solid #3498db;
            margin: 20px 0;
            border-radius: 5px;
        }

        .menu {
            margin: 20px 0;
        }

        .menu a {
            display: inline-block;
            padding: 10px 15px;
            margin: 5px;
            background: #2c3e50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .menu a:hover {
            background: #3498db;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #2c3e50;
            color: white;
        }

        tr:nth-child(even) {
            background: #f8f9fa;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 15px;
            color: white;
            font-size: 12px;
        }

        .tersedia {
            background: #27ae60;
        }

        .maintenance {
            background: #e74c3c;
        }

        .btn-detail {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 7px 12px;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn-detail:hover {
            background: #217dbb;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>{{ $judul_halaman }}</h1>

    <p>
        Sistem Informasi Direktori dan Inventaris
        Laboratorium Komputer Kampus
    </p>

    <div class="info-box">
        <h3>Informasi Laboratorium</h3>
        Total Laboratorium:
        <b>{{ count($daftar_lab) }} Ruangan</b>
        <br><br>

        Total Kapasitas Komputer:
        <b>{{ $total_pc }} Unit PC</b>
    </div>

    <h3>Filter Laboratorium</h3>

    <div class="menu">
        <a href="{{ url('/laboratorium') }}">
            Semua Lab
        </a>

        <a href="{{ url('/laboratorium/status/Tersedia') }}">
            Tersedia
        </a>

        <a href="{{ url('/laboratorium/status/' . rawurlencode('Sedang Maintenance')) }}">
            Maintenance
        </a>
    </div>

    <h3>Daftar Laboratorium</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Lab</th>
                <th>Nama Laboratorium</th>
                <th>Kapasitas PC</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @if (count($daftar_lab) > 0)

                @foreach ($daftar_lab as $lab)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $lab['kode_lab'] }}</td>

                        <td>{{ $lab['nama_lab'] }}</td>

                        <td>{{ $lab['kapasitas_pc'] }} Unit</td>

                        <td>
                            @if ($lab['status'] === 'Tersedia')
                                <span class="badge tersedia">
                                    Tersedia
                                </span>
                            @else
                                <span class="badge maintenance">
                                    Sedang Maintenance
                                </span>
                            @endif
                        </td>

                        <td>
                            <a
                                href="{{ url('/laboratorium/detail/' . $lab['kode_lab']) }}"
                                class="btn-detail">
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                @endforeach

            @else

                <tr>
                    <td colspan="6" style="text-align:center;">
                        Tidak ada laboratorium dengan status tersebut.
                    </td>
                </tr>

            @endif

        </tbody>
    </table>

</div>

</body>
</html>
