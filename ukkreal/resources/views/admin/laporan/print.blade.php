<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengaduan - {{ date('d/m/Y') }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #000;
            padding-bottom: 15px;
        }

        .header h1 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .header h2 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 12px;
            color: #666;
        }

        .info {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th,
        table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        .status {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
        }

        .status-dilaporkan {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-diproses {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .status-selesai {
            background-color: #d1fae5;
            color: #065f46;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
        }

        @media print {
            body {
                padding: 0;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <button onclick="window.print()" class="no-print"
        style="position: fixed; top: 10px; right: 10px; padding: 10px 20px; background: #2563eb; color: white; border: none; border-radius: 5px; cursor: pointer;">
        <i class="fas fa-print"></i> Cetak
    </button>

    <div class="header">
        <h1>SARPRAS UKK</h1>
        <h2>LAPORAN PENGADUAN</h2>
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
    </div>

    <div class="info">
        <p><strong>Total Pengaduan:</strong> {{ $pengaduans->count() }}</p>
        @if (request('tanggal_mulai') || request('tanggal_selesai'))
            <p>
                <strong>Periode:</strong>
                {{ request('tanggal_mulai') ? \Carbon\Carbon::parse(request('tanggal_mulai'))->format('d/m/Y') : '-' }}
                s/d
                {{ request('tanggal_selesai') ? \Carbon\Carbon::parse(request('tanggal_selesai'))->format('d/m/Y') : '-' }}
            </p>
        @endif
        @if (request('status'))
            <p><strong>Filter Status:</strong> {{ request('status') }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 15%;">Pelapor</th>
                <th style="width: 30%;">Deskripsi</th>
                <th style="width: 13%;">Lokasi</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 15%;">Petugas</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pengaduans as $index => $pengaduan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $pengaduan->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $pengaduan->user->name ?? '-' }}</td>
                    <td>{{ $pengaduan->deskripsi }}</td>
                    <td>{{ $pengaduan->lokasi ?? '-' }}</td>
                    <td>
                        @if ($pengaduan->status == 'Diajukan')
                            <span class="status status-dilaporkan">{{ $pengaduan->status }}</span>
                        @elseif($pengaduan->status == 'Diproses')
                            <span class="status status-diproses">{{ $pengaduan->status }}</span>
                        @elseif($pengaduan->status == 'Selesai')
                            <span class="status status-selesai">{{ $pengaduan->status }}</span>
                        @else
                            <span class="status status-dilaporkan">{{ $pengaduan->status }}</span>
                        @endif
                    </td>
                    <td>{{ $pengaduan->petugas->name ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>{{ date('d F Y') }}</p>
        <br><br><br>
        <p><strong>{{ Auth::user()->name }}</strong></p>
        <p>{{ ucfirst(Auth::user()->role) }}</p>
    </div>
</body>

</html>
