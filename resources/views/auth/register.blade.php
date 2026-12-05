@extends('layouts.auth')

@section('title', 'Daftar')
@section('body-class', 'register-page')

@section('left-panel')
    <div class="branding auth-brand-panel">
        <div class="brand-mark" aria-hidden="true">K</div>
        <h1>Mulai konsultasi dengan lebih terarah.</h1>
        <p>Buat akun siswa untuk mengajukan konsultasi, memilih guru, dan mengikuti perkembangan bimbingan Anda.</p>
        <ul class="auth-features">
            <li>Pilih guru sesuai mata pelajaran.</li>
            <li>Kirim pertanyaan atau jadwalkan pertemuan.</li>
            <li>Simpan riwayat konsultasi dan materi.</li>
        </ul>
        <div class="auth-meta">KonsultasiSekolah</div>
    </div>

@endsection

@section('right-panel')
    <div class="login-card auth-card">
        <h2>Daftar Akun Siswa</h2>
        <p class="auth-subtitle">Lengkapi data di bawah untuk membuat akun.</p>

        @if ($errors->any())
            <div class="auth-message auth-message--error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/register') }}" novalidate>
            @csrf

            <div class="field">
                <label for="name">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required>
                @error('name')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@sekolah.sch.id" required>
                @error('email')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label for="kelas">Kelas</label>
                <select id="kelas" name="kelas" required>
                    <option value="">Pilih kelas</option>
                    <option value="X" @selected(old('kelas') === 'X')>X</option>
                    <option value="XI" @selected(old('kelas') === 'XI')>XI</option>
                    <option value="XII" @selected(old('kelas') === 'XII')>XII</option>
                </select>
                @error('kelas')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="register-password-grid">
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" placeholder="Minimal 8 karakter" required>
                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password" required>
                </div>
            </div>

            <div style="height: 20px"></div>

            <button type="submit" class="btn-login">Buat Akun</button>
        </form>

        <p class="auth-footer">
            Sudah punya akun? <a class="auth-link" href="{{ route('login') }}">Masuk</a>
        </p>
    </div>
@endsection


