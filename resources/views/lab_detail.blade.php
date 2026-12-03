
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laboratorium</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        h1 {
            color: #2c3e50;
            border-bottom: 3px solid #3498db;
            padding-bottom: 12px;
        }

        .detail-box {
            margin-top: 25px;
        }

        .detail-item {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }

        .label {
            font-weight: bold;
            color: #2c3e50;
            display: block;
            margin-bottom: 7px;
        }

        .badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 15px;
            color: white;
            font-size: 13px;
        }

        .tersedia {
            background: #27ae60;
        }

        .maintenance {
            background: #e74c3c;
        }

        .btn-kembali {
            display: inline-block;
            margin-top: 25px;
            padding: 11px 18px;
            background: #2c3e50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn-kembali:hover {
            background: #3498db;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Detail Laboratorium</h1>

    <p>Informasi lengkap laboratorium komputer kampus.</p>

    <div class="detail-box">

        <div class="detail-item">
            <span class="label">Kode Laboratorium</span>
            {{ $lab['kode_lab'] }}
        </div>

        <div class="detail-item">
            <span class="label">Nama Laboratorium</span>
            {{ $lab['nama_lab'] }}
        </div>

        <div class="detail-item">
            <span class="label">Penanggung Jawab</span>
            {{ $lab['penanggung_jawab'] }}
        </div>

        <div class="detail-item">
            <span class="label">Kapasitas Komputer</span>
            {{ $lab['kapasitas_pc'] }} Unit PC
        </div>

        <div class="detail-item">
            <span class="label">Status Laboratorium</span>

            @if ($lab['status'] === 'Tersedia')
                <span class="badge tersedia">Tersedia</span>
            @else
                <span class="badge maintenance">
                    Sedang Maintenance
                </span>
            @endif
        </div>

        <div class="detail-item">
            <span class="label">Fasilitas</span>
            {{ $lab['fasilitas'] }}
        </div>

    </div>

    <a href="{{ url('/laboratorium') }}" class="btn-kembali">
        Kembali ke Daftar Laboratorium
    </a>

</div>

</body>
</html>
