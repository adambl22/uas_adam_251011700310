<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Peralatan Lab</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }
        h2 {
            margin-bottom: 4px;
        }
        .subtitle {
            color: #555;
            margin-bottom: 18px;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #e5e7eb;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>

<h2>Laporan Data Peralatan Laboratorium</h2>
<div class="subtitle">
    <strong>LabMart</strong> — Toko Peralatan Laboratorium<br>
    Adam Burhanudin Lubis — NIM 251011700310<br>
    Dicetak: {{ date('d-m-Y H:i:s') }}
</div>

<table>
    <thead>
        <tr>
            <th class="text-center" style="width:30px">No</th>
            <th>ID Alat</th>
            <th>Nama Alat</th>
            <th>Jenis</th>
            <th>Kondisi</th>
            <th class="text-right">Harga (Rp)</th>
            <th class="text-center">Stok</th>
            <th>Lokasi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($alats as $alat)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $alat->id_alat }}</td>
                <td>{{ $alat->nama_alat }}</td>
                <td>{{ $alat->jenis }}</td>
                <td>{{ $alat->kondisi }}</td>
                <td class="text-right">
                    @if($alat->harga)
                        {{ number_format($alat->harga, 0, ',', '.') }}
                    @else
                        -
                    @endif
                </td>
                <td class="text-center">{{ $alat->stok ?? 0 }}</td>
                <td>{{ $alat->lokasi }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center">Belum ada data.</td>
            </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>