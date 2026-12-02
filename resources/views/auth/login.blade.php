@extends('layouts.auth')

@section('title', 'Masuk')
@section('body-class', 'login-premium')

@section('left-panel')
    <span class="blob blob--deep" aria-hidden="true"></span>
    <span class="blob blob--soft" aria-hidden="true"></span>

    <div class="logo">
        <div class="logo-box">K</div>
        <div class="logo-text">KonsultasiSekolah</div>
    </div>

    <p class="brand-eyebrow">Selamat datang</p>

    <h1>Ruang konsultasi belajar antara siswa dan guru.</h1>

    <p class="description">
        Ajukan pertanyaan tentang materi yang belum dipahami, lalu pantau prosesnya sampai selesai dalam satu tempat.
    </p>

    <div class="left-features">
        <div class="left-feature-item">
            <span class="left-feature-icon">01</span>
            <div>
                <strong>Ajukan Konsultasi</strong>
                <p>Kirim pertanyaan ke guru dengan mudah.</p>
            </div>
        </div>
        <div class="left-feature-item">
            <span class="left-feature-icon">02</span>
            <div>
                <strong>Pantau Status</strong>
                <p>Lihat perkembangan dari menunggu sampai selesai.</p>
            </div>
        </div>
        <div class="left-feature-item">
            <span class="left-feature-icon">03</span>
            <div>
                <strong>Catatan Guru</strong>
                <p>Dapatkan balasan dan arahan langsung dari guru.</p>
            </div>
        </div>
    </div>
@endsection

@section('right-panel')
    <span class="blob blob--edge" aria-hidden="true"></span>
    <span class="blob blob--corner" aria-hidden="true"></span>

    <div class="login-box">
        <h2>Masuk</h2>
        <p class="subtitle">Masukkan email dan password untuk melanjutkan.</p>

        @if (session('status'))
            <div class="auth-message auth-message--success" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="auth-message auth-message--error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}" class="login-form">
            @csrf

            <div class="field">
                <label class="sr-only" for="email">Email</label>
                <span class="field-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 6h16v12H4z"></path>
                        <path d="m4 7 8 6 8-6"></path>
                    </svg>
                </span>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Email"
                    autocomplete="email"
                    spellcheck="false"
                    required
                    autofocus
                >
            </div>

            <div class="field field--password">
                <label class="sr-only" for="password">Password</label>
                <span class="field-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="10" width="16" height="10.5" rx="2"></rect>
                        <path d="M8 10V7.5a4 4 0 0 1 8 0V10"></path>
                    </svg>
                </span>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Password"
                    autocomplete="current-password"
                    required
                >
                <button
                    type="button"
                    class="field-action"
                    data-toggle-password="password"
                    aria-controls="password"
                    aria-pressed="false"
                    aria-label="Tampilkan password"
                >
                    <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6z"></path>
                        <circle cx="12" cy="12" r="2.5"></circle>
                    </svg>
                    <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 3l18 18"></path>
                        <path d="M10.6 10.7a2.5 2.5 0 0 0 3.4 3.4"></path>
                        <path d="M9.5 5.1A11.4 11.4 0 0 1 12 4.8c6.5 0 10 7.2 10 7.2a17 17 0 0 1-4.1 4.8M6.2 6.3C3.3 8.2 2 12 2 12s3.5 7.2 10 7.2a11 11 0 0 0 5.4-1.3"></path>
                    </svg>
                </button>
            </div>

            <div class="form-options">
                <label class="check">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="btn-login">Masuk</button>
        </form>

        <div class="divider">
            <span>atau</span>
        </div>

        <a class="btn-outline" href="{{ url('/register') }}">Buat akun baru</a>

        <p class="auth-note">Login untuk siswa, guru, dan admin sekolah.</p>
    </div>
@endsection

@push('scripts')
<script>
    // Tombol untuk menampilkan atau menyembunyikan password.
    var tombolPassword = document.querySelectorAll('[data-toggle-password]');

    for (var i = 0; i < tombolPassword.length; i++) {
        tombolPassword[i].addEventListener('click', function () {
            var input = document.getElementById(this.getAttribute('data-toggle-password'));
            var tampilkanPassword = input.type === 'password';

            if (tampilkanPassword) {
                input.type = 'text';
                this.setAttribute('aria-label', 'Sembunyikan password');
            } else {
                input.type = 'password';
                this.setAttribute('aria-label', 'Tampilkan password');
            }

            this.setAttribute('aria-pressed', String(tampilkanPassword));
        });
    }
</script>
@endpush
