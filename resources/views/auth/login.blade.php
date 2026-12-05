@extends('layouts.auth')

@section('title', 'Masuk')
@section('body-class', 'login-premium')

@section('left-panel')
    <div class="branding auth-brand-panel">
        <div class="brand-mark" aria-hidden="true">K</div>
        <h1>Ruang konsultasi yang tertata.</h1>
        <p>KonsultasiSekolah menghubungkan siswa dan guru dalam satu alur yang jelas — dari pengajuan, percakapan, sampai tindak lanjut.</p>
        <ul class="auth-features">
            <li>Ajukan konsultasi dengan guru yang sesuai mata pelajaran.</li>
            <li>Pantau status, catatan, dan materi dalam satu tempat.</li>
            <li>Komunikasi terarah antara siswa, guru, dan admin.</li>
        </ul>
        <div class="auth-meta">KonsultasiSekolah</div>
    </div>


@endsection

@section('right-panel')
    <div class="login-card auth-card">
        <h2>Masuk</h2>
        <p class="auth-subtitle">Gunakan akun sekolah Anda untuk melanjutkan.</p>

        @if (session('status'))
            <div class="auth-message auth-message--success" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="auth-message auth-message--error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}" novalidate>
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@sekolah.sch.id" autocomplete="email" required>
            </div>

            <div class="field field--password">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
                <button
                    type="button"
                    class="field-action"
                    data-toggle-password="password"
                    aria-label="Tampilkan password"
                    aria-pressed="false"
                >
                    <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/>
                        <circle cx="12" cy="12" r="2.5"/>
                    </svg>
                    <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 3l18 18"/>
                        <path d="M10.58 10.58a2.5 2.5 0 0 0 3.54 3.54"/>
                        <path d="M9.88 5.09A10.94 10.94 0 0 1 12 4c6.5 0 10 8 10 8a15.83 15.83 0 0 1-4.12 4.88M6.61 6.61C4.62 7.92 3 10 3 10a15.83 15.83 0 0 0 4.12 4.88A10.94 10.94 0 0 0 12 16c.73 0 1.44-.07 2.12-.21"/>
                    </svg>
                </button>
            </div>

            <div class="form-options">
                <label class="remember-me" for="remember">
                    <input id="remember" type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="btn-login">Masuk</button>
        </form>

        <p class="auth-footer">
            Belum punya akun? <a class="auth-link" href="{{ route('register') }}">Daftar sebagai siswa</a>
        </p>
    </div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = document.getElementById(button.dataset.togglePassword);
            if (!input) return;
            var showPassword = input.type === 'password';
            input.type = showPassword ? 'text' : 'password';
            button.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
            button.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
        });
    });


</script>
@endpush
