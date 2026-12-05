<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KonsultasiSekolah</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <style>
        .welcome-page { min-height: 100vh; display: grid; place-items: center; padding: 24px; position: relative; overflow: hidden; }
        .welcome-page::before { content: ''; position: absolute; right: -80px; top: -80px; width: 280px; height: 280px; border: 1px solid rgba(20,80,127,0.06); border-radius: 50%; pointer-events: none; }
        .welcome-card { width: 100%; max-width: 600px; background: #fff; border: 1px solid #dbe6ef; padding: 48px; border-radius: 20px; box-shadow: 0 4px 24px rgba(14,53,87,0.06), 0 1px 2px rgba(14,53,87,0.04); position: relative; animation: float-in 420ms ease both; }
        .welcome-badge { display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; background: #eef6fc; border: 1px solid #dceefb; font-size: 0.74rem; font-weight: 600; letter-spacing: 0.03em; color: #14507f; margin-bottom: 24px; border-radius: 999px; }
        .welcome-badge::before { content: ''; width: 7px; height: 7px; background: #ffb511; border-radius: 50%; }
        .welcome-mark { width: 54px; height: 54px; display: inline-grid; place-items: center; background: #eef6fc; color: #14507f; border: 1px solid #dceefb; font-family: 'Newsreader', Georgia, serif; font-size: 1.8rem; font-weight: 700; margin-bottom: 24px; border-radius: 14px; }
        .welcome-card h1 { margin: 0 0 16px; font-family: 'Newsreader', Georgia, serif; font-size: clamp(2.4rem, 5vw, 3.6rem); line-height: 1.1; font-weight: 700; letter-spacing: -0.02em; color: #0e3557; }
        .welcome-card p { margin: 0 0 28px; color: #4b6078; font-size: 1rem; line-height: 1.75; max-width: 46ch; }
        .welcome-actions { display: flex; gap: 12px; flex-wrap: wrap; }
        .welcome-actions a { display: inline-flex; align-items: center; justify-content: center; height: 48px; padding: 0 22px; font-size: 0.9rem; font-weight: 600; text-decoration: none; transition: all 200ms cubic-bezier(.2,.8,.2,1); border-radius: 10px; border: 1px solid transparent; }
        .welcome-primary { background: #14507f; color: #fff; border-color: #14507f; box-shadow: 0 1px 2px rgba(14,53,87,0.1), 0 4px 12px rgba(20,80,127,0.15); }
        .welcome-primary:hover { background: #123f66; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(20,80,127,0.25); }
        .welcome-secondary { background: #fff; color: #142033; border-color: #bfd0df; }
        .welcome-secondary:hover { background: #f8fbfe; border-color: #9fb5c9; color: #0e3557; }
        @media (max-width: 520px) { .welcome-card { padding: 32px 24px; } .welcome-actions a { width: 100%; } }
    </style>
</head>
<body>
    <main class="welcome-page">
        <div class="welcome-card">
            <div class="welcome-badge">Ruang Konsultasi Sekolah</div>
            <div class="welcome-mark" aria-hidden="true">K</div>
            <h1>Konsultasi Sekolah</h1>
            <p>Ruang konsultasi yang tertata untuk siswa dan guru. Ajukan pertanyaan, jadwalkan pertemuan, dan pantau tindak lanjut dalam satu tempat.</p>
            <div class="welcome-actions">
                <a href="{{ route('login') }}" class="welcome-primary">Masuk</a>
                <a href="{{ route('register') }}" class="welcome-secondary">Daftar Siswa</a>
            </div>
        </div>
    </main>
</body>
</html>