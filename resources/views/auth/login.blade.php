<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - KonsultasiSekolah</title>

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>

<div class="login-page">

    <!-- BAGIAN KIRI -->
    <div class="login-left">

        <div class="logo">
            <div class="logo-box">
                KM
            </div>

            <div class="logo-text">
                KonsultasiSekolah
            </div>
        </div>

        <h1>
            Ruang Konsultasi
            belajar antara siswa
            dan guru.
        </h1>

        <p class="description">
            Ajukan pertanyaan tentang materi yang belum
            dipahami, lalu pantau prosesnya sampai selesai —
            semua dalam satu tempat.
        </p>

        <ul class="features">
            <li>Ajukan konsultasi kapan saja, pilih guru dan mata pelajaran.</li>
            <li>Pantau status: Menunggu, Diproses, hingga Selesai.</li>
            <li>Guru dapat memberi catatan balasan langsung.</li>
        </ul>

        <div class="circle"></div>

    </div>


    <!-- BAGIAN KANAN -->
    <div class="login-right">

        <div class="login-box">

            <h2>Masuk Ke Akun</h2>

            <p class="subtitle">
                Masukkan email dan password untuk melanjutkan
            </p>

            <form>

                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="nama@sekolah.sch.id"
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                    >
                </div>

                <button type="submit" class="btn-login">
                    Masuk
                </button>

            </form>

            <p class="register-text">
                Belum punya akun?
                <a href="/register">Daftar di sini</a>
            </p>

        </div>

    </div>

</div>

</body>
</html>