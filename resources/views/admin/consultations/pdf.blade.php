<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Konsultasi</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #555; padding: 6px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h2>Laporan Konsultasi</h2>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Siswa</th>
                <th>Guru</th>
                <th>Mata Pelajaran</th>
                <th>Topik</th>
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
                    <td>{{ $consultation->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>