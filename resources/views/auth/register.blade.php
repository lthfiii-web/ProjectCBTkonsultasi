@extends('layouts.auth')

@section('title', 'Daftar')
@section('body-class', 'register-page')

@section('left-panel')
    <div class="logo">
        <div class="logo-box">K</div>
        <div class="logo-text">KonsultasiSekolah</div>
    </div>

    <h1>Daftar sebagai siswa dalam hitungan detik.</h1>
    <p class="description">
        Buat akun untuk mulai mengajukan konsultasi belajar dengan guru.
    </p>
    <ul class="features">
        <li>Isi data diri dan kelas kamu dengan benar.</li>
        <li>Setelah daftar, kamu bisa langsung login.</li>
    </ul>
    <div class="circle"></div>
@endsection

@section('right-panel')
    <div class="login-box">
        <h2>Buat akun baru</h2>
        <p class="subtitle">Isi data di bawah untuk membuat akun.</p>
        @if ($errors->any())
            <div class="auth-message auth-message--error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/register') }}">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Dewi Lestari" autocomplete="name" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
            </div>

            <div class="form-group">
                <label for="kelas">Kelas</label>
                <select id="kelas" name="kelas" required>
                    <option value="">Pilih kelas</option>
                    @foreach (['X', 'XI', 'XII'] as $class)
                        <option value="{{ $class }}" @selected(old('kelas') === $class)>Kelas {{ $class }}</option>
                    @endforeach
                </select>
            </div>

            <div class="register-password-grid">
                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi password" autocomplete="new-password" required>
                </div>
            </div>

            <button type="submit" class="btn-login">Daftar</button>
        </form>

        <p class="register-text">Sudah punya akun? <a href="{{ url('/login') }}">Masuk di sini</a></p>
    </div>
@endsection
