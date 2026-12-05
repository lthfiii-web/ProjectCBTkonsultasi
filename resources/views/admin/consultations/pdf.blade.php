<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Konsultasi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1c1b19; margin: 24px; }
        h1 { font-size: 20px; margin: 0 0 4px; font-weight: 700; }
        .meta { color: #5c5852; margin-bottom: 20px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cfc8bc; padding: 7px 8px; text-align: left; vertical-align: top; }
        th { background: #f4f1eb; font-size: 9px; text-transform: uppercase; letter-spacing: 0.05em; color: #5c5852; }
        tr:nth-child(even) td { background: #fbfaf7; }
    </style>
</head>
<body>
    <h1>Laporan Konsultasi</h1>
    <div class="meta">KonsultasiSekolah &middot; Dicetak {{ now()->format('d M Y, H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Siswa</th>
                <th>Guru</th>
                <th>Mata Pelajaran</th>
                <th>Topik</th>
                <th>Jenis</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($consultations as $consultation)
                <tr>
                    <td>{{ $consultation->tanggal }}</td>
                    <td>{{ $consultation->student->name ?? '-' }}</td>
                    <td>{{ $consultation->teacher->name ?? '-' }}</td>
                    <td>{{ $consultation->subject }}</td>
                    <td>{{ $consultation->topic }}</td>
                    <td>{{ $consultation->tipe === 'materi' ? 'Materi' : 'Ketemu' }}</td>
                    <td>{{ $consultation->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
